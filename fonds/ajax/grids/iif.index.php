<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$response = [];

$periods = [
    //'M1' => "1 minutes",
    //'M5' => "5 minutes",
    'M15' => "M15",
    'M30' => "M30",
    'M60' => "H",
    'M120' => "2H",
    'M240' => "4H",
    'D' => "D",
    //'W' => "7 days",
    //'M' => "1 months"
];

function getRateType($rate)
{

    $rateTypes = [
        -10 => [
            'title' => 'Крайне нег.',
            'class' => 'badge p-2 bg-danger'
        ],
        -5 => [
            'title' => 'Негативный',
            'class' => 'badge p-2 bg-warning text-dark'
        ],
        -3 => [
            'title' => 'Умеренно нег.',
            'class' => 'badge p-2 bg-small-negative text-dark',
        ],
        0 => [
            'title' => 'Нейтральный',
            'class' => 'badge p-2 bg-secondary'
        ],
        2 => [
            'title' => 'Умеренно поз.',
            'class' => 'badge p-2 bg-small-positive text-dark'
        ],
        5 => [
            'title' => 'Позитивный',
            'class' => 'badge p-2 bg-positive'
        ],
        7 => [
            'title' => 'Крайне поз.',
            'class' => 'badge p-2 bg-success'
        ]
    ];

    $resultType = [];
    foreach ($rateTypes as $keyType => $rateType) {

        if ($rate >= $keyType) $resultType = $rateType;
        else break;
    }

    $resultType["value"] = $rate;

    return $resultType;
}

$ticketIds = [];
$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 4, 'VISIBLE.ITEM.XML_ID' => 'Y'],
    'order' => ['SORT' => 'ASC']
])->fetchCollection();

foreach ($tickers as $ticker) $ticketIds[] = $ticker->getId();

$indicatorVariants = [];

$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => ['=IBLOCK_SECTION_ID' => 3, 'TICKER.ELEMENT.ID' => $ticketIds],
        'select' => ['ID', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS']
    ]
);

foreach($collectionVariants->fetchCollection() as $variant) $indicatorVariants[$variant->getId()] = $variant;

$estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
    'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
    'filter' => [
        'UF_TICKER' => $ticketIds,
        'UF_INDICATOR_VARIANT' => array_keys($indicatorVariants)
    ]
])->fetchCollection();

$estimationByTicker = [];
foreach ($estimations as $estimation) {

    $estimationByTicker[$estimation->getUfTicker()] = $estimation;
}

$tickerEvents = [];
$tickerNowEvents = [];
foreach ($tickers as $ticker) $tickerEvents[$ticker->getId()] = 0;

if(count($tickerEvents)) {

    $eventObjectsStat = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
        "filter" => [
            "UF_TICKER_ID" => array_keys($tickerEvents),
            "UF_PROCESSED" => true
        ],
        "select" => [
            "UF_TICKER_ID",
            new \Bitrix\Main\Entity\ExpressionField(
                'CNT',
                'COUNT(*)'
            )
        ],
        "group" => ["UF_TICKER_ID"]
    ]);

    while ($row = $eventObjectsStat->fetch()) $tickerEvents[$row["UF_TICKER_ID"]] = $row["CNT"];

    $eventObjectsStat = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
        "filter" => [
            "UF_TICKER_ID" => array_keys($tickerEvents),
            "UF_PROCESSED" => true,
            "UF_DATE" => date("d.m.Y")
        ],
        "select" => [
            "UF_TICKER_ID",
            new \Bitrix\Main\Entity\ExpressionField(
                'CNT',
                'COUNT(*)'
            )
        ],
        "group" => ["UF_TICKER_ID"]
    ]);

    while ($row = $eventObjectsStat->fetch()) $tickerNowEvents[$row["UF_TICKER_ID"]] = $row["CNT"];
}

foreach ($tickers as $ticker) {

    //if (!array_key_exists($ticker->getId(), $estimationByTicker)) continue;

    $rate = $estimationByTicker[$ticker->getId()] ? $estimationByTicker[$ticker->getId()]->getUfRate() : 0;
    $rateRussia = round(($rate + 2 * $estimationByTicker[361]?->getUfRate()) / 3, 1);

    $rateType = getRateType($rate);
    $rateRussiaType = getRateType($rateRussia);

    $indicators = [];
    foreach($periods as $code => $period) {

        $isEstimation = false;
        $indicatorDirection = false;
        $indicatorDirection = \Kimet\Trade\Indicators\CoreIndicator::getInstance("moex_direction");
        $indicatorDirection->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);

        $indicatorDirectionRate = round($indicatorDirection->getActualRate(), 3);

        $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("moex_maximum_value");
        $indicator->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);

        if($indicator->initializedIndicatorVariant()) {

            $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                'filter' => [
                    'UF_TICKER' => $ticker->getId(),
                    'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId()
                ]
            ])->fetchObject();

            if($estimation?->getUfRate() > 0) {

                $indicators[] = [
                    "name" => "Max",
                    "class" => "bg-success",
                    "period" => $periods[$code],
                    "rate" => sprintf("%0.2f", $estimation?->getUfRate()),
                    "direction" => $indicatorDirectionRate
                ];

                $isEstimation = true;
            }
        }

        $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("moex_minimum_value");
        $indicator->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);

        if($indicator->initializedIndicatorVariant()) {

            $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                'filter' => [
                    'UF_TICKER' => $ticker->getId(),
                    'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId()
                ]
            ])->fetchObject();

            if($estimation?->getUfRate() > 0) {

                $indicators[] = [
                    "name" => "Min",
                    "class" => "bg-danger",
                    "period" => $periods[$code],
                    "rate" => sprintf("%0.2f", $estimation?->getUfRate()),
                    "direction" => $indicatorDirectionRate
                ];

                $isEstimation = true;
            }
        }

        if(!$isEstimation) {

            $indicators[] = [
                "name" => "",
                "class" => "bg-secondary",
                "period" => $periods[$code],
                "rate" => "0.00",
                "direction" => $indicatorDirectionRate
            ];
        }
    }

    $itemTickerData = [
        "code" => $ticker->getCode(),
        "name" => $ticker->getName(),
        "updatedDatetime" => array_key_exists($ticker->getId(), $estimationByTicker) ? $estimationByTicker[$ticker->getId()]?->getUfDatetime()->format("d.m.Y") : "",
        "iif" => $rateType,
        "iifPlusRussia" => $rateRussiaType,
        "indicators" => $indicators,
        "events" => $tickerEvents[$ticker->getId()] ?? 0,
        "nowEvents" => $tickerNowEvents[$ticker->getId()] ?? 0
    ];

    $response[] = $itemTickerData;
}

header('Content-Type: application/json');
echo json_encode($response);
