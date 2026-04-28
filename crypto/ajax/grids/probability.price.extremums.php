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

$pathGrids = $_SERVER["DOCUMENT_ROOT"].'/data/exmo/grids/';
$fileGrids = $pathGrids . 'index.M15.json';

$grid = \Kimet\Trade\Data\Exmo\CandlesGrid::fromFile($fileGrids);

$ticketIds = [];
$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y'],
    'order' => ['SORT' => 'ASC']
])->fetchCollection();

foreach ($tickers as $ticker) $ticketIds[] = $ticker->getId();

$indicatorVariants = [];
$indicatorTreeVariants = [];
$collectionVariants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(
    [
        'filter' => [
            'ROOT.ID' => [10, 11, 3144],
            '==LINK.ADDITIONAL_PROPERTY_ID' => null,
            'TICKER.ELEMENT.ID' => $ticketIds,
            'ACTIVE' => 'Y'
        ],
        'select' => ['ID', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS'],
        'runtime' => [
            'LINK' => [
                'data_type' => \Bitrix\Iblock\SectionElementTable::class,
                'reference' => [
                    '=this.ID' => 'ref.IBLOCK_ELEMENT_ID',
                ],
                'join_type' => 'inner',
            ],
            'PARENT' => [
                'data_type' => \Bitrix\Iblock\SectionTable::class,
                'reference' => [
                    '=this.LINK.IBLOCK_SECTION_ID' => 'ref.ID',
                ],
                'join_type' => 'inner',
            ],
            'ROOT' => [
                'data_type' => \Bitrix\Iblock\SectionTable::class,
                'reference' => [
                    '=this.PARENT.IBLOCK_ID' => 'ref.IBLOCK_ID',
                    '<=ref.LEFT_MARGIN' => 'this.PARENT.LEFT_MARGIN',
                    '>=ref.RIGHT_MARGIN' => 'this.PARENT.RIGHT_MARGIN',
                ],
                'join_type' => 'inner',
            ]
        ]
    ]
);

foreach($collectionVariants->fetchCollection() as $variant) {

    $indicatorVariants[$variant->getId()] = &$variant;
    $indicatorTreeVariants[$variant->getTicker()->getElement()->getCode()][$variant->getParam("PERIOD")][$variant->getIndicator()->getElement()->getCode()] = $variant->getId();
}

$estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
    'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER', 'UF_INDICATOR_VARIANT'],
    'filter' => [
        'UF_TICKER' => $ticketIds,
        'UF_INDICATOR_VARIANT' => array_keys($indicatorVariants)
    ]
])->fetchCollection();

$i = 1;
$estimationByTicker = [];
foreach ($estimations as $estimation) {

    $estimationByTicker[$estimation->getUfTicker()][$estimation->getUfIndicatorVariant()] = $estimation;
}

//if($_REQUEST["DEV"] == "Y") {
    //var_dump($estimationByTicker);
    //exit;
//}

foreach ($tickers as $ticker) {

    if (!array_key_exists($ticker->getId(), $estimationByTicker)) continue;

    $price = false;
    $delta = false;

    foreach($grid as $itemGrid) {

        if($itemGrid->getTickerCode() == $ticker->getCode()) {

            foreach ($itemGrid as $itemCandle) {

                if($delta == false) $delta = $itemCandle->getValue();
                else $price = $itemCandle->getValue();
            }
        }
    }

    $row = [
        "tid" => $ticker->getId(),
        "code" => $ticker->getCode(),
        "name" => $ticker->getShortname()->getValue(),
        "price" => $price,
        "delta" => $delta > 0 ? round(($price / $delta - 1) * 100, 1) : 0
    ];

    $estimations = $estimationByTicker[$ticker->getId()];
    foreach($periods as $code => $period) {

        $variantIds = $indicatorTreeVariants[$ticker->getCode()][$code];
        $row[$code] = [
            "name" => $period,
            "exmo_maximum_value" => "0.00",
            "exmo_minimum_value" => "0.00",
            "exmo_direction" => "0.00",
            "variantIds" => $variantIds
        ];

        foreach ($variantIds as $variantCode => $variantId) {

            $row[$code][$variantCode] = sprintf("%.2f", $estimations[$variantId]?->getUfRate() ?? 0);
        }
    }

    $response[] = $row;
}

header('Content-Type: application/json');
echo json_encode($response);
