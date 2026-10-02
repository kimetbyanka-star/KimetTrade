<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$code = trim($_REQUEST['code']);
$periodCode = !empty($_REQUEST['period'])?$_REQUEST['period']:'M15';

$step = match($periodCode) {
    'M1' => "1 minutes",
    'M5' => "5 minutes",
    'M15' => "15 minutes",
    'M30' => "30 minutes",
    'M60' => "1 hours",
    'M120' => "2 hours",
    'M240' => "4 hours",
    'D' => "1 days",
    'W' => "7 days",
    'M' => "1 months"
};

$ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 4, 'VISIBLE.ITEM.XML_ID' => 'Y'],
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT', 'PERIODS.ITEM', 'CURRENT_CANDLE'],
        'order' => ["SORT" => "ASC"]
    ]
)->fetchObject();
?>
<?php
$lastDatetime = null;
$pathToFile = $_SERVER["DOCUMENT_ROOT"].'/data/moex/candles/candles.'.strtolower($ticker->getCode()).'.'.strtolower($periodCode).'.3000.0.json';
$history = \Kimet\Trade\Data\Moex\CandlesChart::fromFile($pathToFile);

$currentCandle = json_decode($ticker->getCurrentCandle()->getDescription(), true);
if($currentCandle) $history->add(\Kimet\Trade\Data\Moex\Candle::fromArray($currentCandle));

$history->recalcExtremums(15);

$cnt = count($history) - 500;

$data = [];
$actualIndicators = [];
$actions = [];
foreach($history as $candle) {

    if($cnt != 0) {
        $cnt--;
        continue;
    }

    if(!$lastDatetime) $lastDatetime = \Bitrix\Main\Type\DateTime::createFromTimestamp($candle->getTimestamp());

    $point = [
        'x' => ($candle->getTimestamp() * 1000),
        'y' => $candle->getValue(),
    ];

    if($candle->getExtremum() !== 0) {

        $point['marker'] = [
            'enabled' => true,
            'fillColor' => ($candle->getExtremum() === -1 ? 'red' : ($candle->getExtremum() === 1 ? 'green' : 'blue')),
            'symbol' => 'triangle' . ($candle->getExtremum() === 1 ? '-down' : ''),
            'radius' => 4
        ];
    }

    $data[0][] = $point;
}

/* iif */

$indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("iif");
$indicator->initIndicatorVariantByParams($code, ['LIFE_DAYS' => 90, 'HALF_LIFE_DAYS' => 7]);
if($indicator->initializedIndicatorVariant()) {

    $name = $indicator->getIndicatorVariant()->getButtonTitle()->getValue() ? $indicator->getIndicatorVariant()->getButtonTitle()->getValue() : $indicator->getIndicatorVariant()->getName();
    $currentRate = $indicator->getActualRate();

    $actualIndicators[] = [
        'code' => $indicator->getIndicator()->getCode(),
        'name' => $name,
        'description' => $indicator->getIndicator()->getPreviewText(),
        'value' => $currentRate
    ];

    $actions["subscription"][] = [
        'type' => "indicator",
        'variants' => [$indicator->getIndicatorVariant()->getId()]
    ];

    $dateStart = clone $lastDatetime;
    $dateFinish = new \Bitrix\Main\Type\DateTime();
    $dateStart->add("-1 month");

    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
        'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
        'filter' => [
            'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId(),
            '>=UF_DATETIME' => $dateStart
        ],
        'order' => ['UF_DATETIME' => 'ASC']
    ])->fetchCollection()->getAll();

    $currentEstimation = $nextEstimation = current($estimations);
    $lastDatetimeFlag = false;
    while (($dateFinish->getTimestamp() - $dateStart->getTimestamp()) >= 0) {

        if (!$nextEstimation) break;

        while ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) {
            $currentEstimation = $nextEstimation;
            $tmpEstimation = next($estimations);
            if ($tmpEstimation) $nextEstimation = $tmpEstimation;
            else break;
        }

        if (($currentEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) &&
                ($currentEstimation->getUfDatetime()->getTimestamp() > $lastDatetime->getTimestamp() ||
                $lastDatetime->getTimestamp() <= $dateStart->getTimestamp()))
                $data[1][] = [($dateStart->getTimestamp() * 1000), $currentEstimation->getUfRate()];
        //else $data[1][] = [($dateStart->getTimestamp() * 1000), 0];

        $dateStart->add($step);
    }

    $data[1][] = [time() * 1000, $currentRate];
}

/* minimum */

$indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("moex_minimum_value");
$indicator->initIndicatorVariantByParams($code, ['PERIOD' => $periodCode, 'CANDLES' => 15]);
if($indicator->initializedIndicatorVariant()) {

    $name = $indicator->getIndicatorVariant()->getButtonTitle()->getValue() ? $indicator->getIndicatorVariant()->getButtonTitle()->getValue() : $indicator->getIndicatorVariant()->getName();
    $currentRate = $indicator->getActualRate();

    $actualIndicators[] = [
        'code' => $indicator->getIndicator()->getCode(),
        'name' => $name,
        'description' => $indicator->getIndicator()->getPreviewText(),
        'value' => $currentRate
    ];

    $actions["subscription"][] = [
        'type' => "indicator",
        'variants' => [$indicator->getIndicatorVariant()->getId()]
    ];

    $dateStart = clone $lastDatetime;
    $dateFinish = new \Bitrix\Main\Type\DateTime();

    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
        'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
        'filter' => [
            'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId(),
            '>UF_DATETIME' => $dateStart
        ],
        'order' => ['UF_DATETIME' => 'ASC']
    ])->fetchCollection()->getAll();

    $currentEstimation = $nextEstimation = current($estimations);

    while (($dateFinish->getTimestamp() - $dateStart->getTimestamp()) >= 0) {

        if (!$nextEstimation) break;

        while ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) {
            $currentEstimation = $nextEstimation;
            $tmpEstimation = next($estimations);
            if ($tmpEstimation) $nextEstimation = $tmpEstimation;
            else break;
        }

        if (($currentEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) &&
            ($currentEstimation->getUfDatetime()->getTimestamp() > $lastDatetime->getTimestamp() ||
                $lastDatetime->getTimestamp() <= $dateStart->getTimestamp()))
            $data[2][] = [($dateStart->getTimestamp() * 1000), $currentEstimation->getUfRate()];
        //else $data[1][] = [($dateStart->getTimestamp() * 1000), 0];

        $dateStart->add($step);
    }

    $data[2][] = [time() * 1000, $currentRate];
}

/* maximum */

$indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("moex_maximum_value");
$indicator->initIndicatorVariantByParams($code, ['PERIOD' => $periodCode, 'CANDLES' => 15]);

if($indicator->initializedIndicatorVariant()) {

    $name = $indicator->getIndicatorVariant()->getButtonTitle()->getValue() ? $indicator->getIndicatorVariant()->getButtonTitle()->getValue() : $indicator->getIndicatorVariant()->getName();
    $currentRate = $indicator->getActualRate();

    $actualIndicators[] = [
        'code' => $indicator->getIndicator()->getCode(),
        'name' => $name,
        'description' => $indicator->getIndicator()->getPreviewText(),
        'value' => $currentRate
    ];

    $actions["subscription"][] = [
        'type' => "indicator",
        'variants' => [$indicator->getIndicatorVariant()->getId()]
    ];

    $dateStart = clone $lastDatetime;
    $dateFinish = new \Bitrix\Main\Type\DateTime();

    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
        'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
        'filter' => [
            'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId(),
            '>UF_DATETIME' => $dateStart
        ],
        'order' => ['UF_DATETIME' => 'ASC']
    ])->fetchCollection()->getAll();

    $currentEstimation = $nextEstimation = current($estimations);

    while (($dateFinish->getTimestamp() - $dateStart->getTimestamp()) >= 0) {

        if (!$nextEstimation) break;

        while ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) {
            $currentEstimation = $nextEstimation;
            $tmpEstimation = next($estimations);
            if ($tmpEstimation) $nextEstimation = $tmpEstimation;
            else break;
        }

        if (($currentEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) &&
            ($currentEstimation->getUfDatetime()->getTimestamp() > $lastDatetime->getTimestamp() ||
                $lastDatetime->getTimestamp() <= $dateStart->getTimestamp()))
            $data[3][] = [($dateStart->getTimestamp() * 1000), $currentEstimation->getUfRate()];
        //else $data[2][] = [($dateStart->getTimestamp() * 1000), 0];

        $dateStart->add($step);
    }

    $data[3][] = [time() * 1000, $currentRate];
}

$return = [
    'series' => $data,
    'acrtualIndicators' => $actualIndicators,
    'actionsRequest' => base64_encode(json_encode($actions))
];

?>
<?=json_encode($return)?>
