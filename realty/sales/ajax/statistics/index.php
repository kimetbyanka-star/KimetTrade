<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

$id = trim($_REQUEST["id"]);
$type = trim($_REQUEST["type"]);

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

class ScriptHelper
{
    public static function getChartCityCntObjectsData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "cntObjects"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartCitySquareLivingData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "squareLiving"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartCityAvgPricesData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "avgPrice"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartObjectRealisedData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_OBJECT" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "apartmentsAggRealised"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartObjectAvgPricesData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_OBJECT" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "avgPrice"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartCityAggPercData($id)
    {
        $result = [];
        $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "apartmentsAggPerc"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        foreach ($statObjects as $statObject) $result[] = [($statObject->getUfDate()->getTimestamp() * 1000), intval($statObject->getUfValue())];

        return $result;
    }

    public static function getChartCityYearsData($id)
    {
        $result = [];
        $statApartmentsAggTotalObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "apartmentsAggTotal"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();

        $statApartmentsAggRealisedObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE", "UF_VALUE"],
            "filter" => [
                "UF_SECTION" => $id,
                "UF_BLOCK" => "sales",
                "UF_PARAM" => "apartmentsAggRealised"
            ],
            "order" => ["UF_DATE" => "ASC"]
        ])->fetchCollection();


        $compiledStats = [];
        foreach ($statApartmentsAggTotalObjects as $statObject) $compiledStats["apartmentsAggTotal"][$statObject->getUfDate()->getTimestamp()] = intval($statObject->getUfValue());
        foreach ($statApartmentsAggRealisedObjects as $statObject) $compiledStats["apartmentsAggRealised"][$statObject->getUfDate()->getTimestamp()] = intval($statObject->getUfValue());

        foreach ($compiledStats["apartmentsAggTotal"] as $timestamp => $total) {
            $realised = $compiledStats["apartmentsAggRealised"][$timestamp] ?? 0;
            $years = ($total > 0) ? round(($total - $realised) / 12, 1) : 0;
            $result[] = [($timestamp * 1000), $years];
        }

        return $result;
    }
}

$types = [
    'city-sales' => [
        'title' => 'Статистика: Домов в продаже',
        'yAxis' => [
            [
                'title' => 'Домов в продаже, шт.',
            ],
            [
                'title' => 'Кв. м. в продаже',
            ]
        ],
        'series' => [
            [
                'title' => 'Домов в продаже, шт.',
                'yAxis' => 0,
                'function' => 'getChartCityCntObjectsData'
            ],
            [
                'title' => 'Кв. м. в продаже',
                'yAxis' => 1,
                'function' => 'getChartCitySquareLivingData'
            ]
        ]
    ],
    'city-avg-prices' => [
        'title' => 'Статистика: Средняя цена за кв. м.',
        'yAxis' => [
            [
                'title' => 'Средняя цена, руб.',
            ]
        ],
        'series' => [
            [
                'title' => 'Средняя цена, руб.',
                'yAxis' => 0,
                'function' => 'getChartCityAvgPricesData'
            ]
        ]
    ],
    'city-agg-perc' => [
        'title' => 'Статистика: Процент проданных числа от общего числа квартир в продаже',
        'yAxis' => [
            [
                'title' => 'Проданных квартир, %',
            ],
            /*[
                'title' => 'Навес непроданных квартир, лет',
            ]*/
        ],
        'series' => [
            [
                'title' => 'Проданных квартир, %',
                'yAxis' => 0,
                'function' => 'getChartCityAggPercData'
            ],
            /*[
                'title' => 'Навес непроданных квартир, лет',
                'yAxis' => 1,
                'function' => 'getChartCityYearsData'
            ],*/
        ],
    ],
    'object-avg-prices' => [
        'title' => 'Статистика: Средняя цена за кв. м.',
        'yAxis' => [
            [
                'title' => 'Средняя цена, руб.',
            ]
        ],
        'series' => [
            [
                'title' => 'Средняя цена, руб.',
                'yAxis' => 0,
                'function' => 'getChartObjectAvgPricesData'
            ]
        ]
    ],
    'object-realised' => [
        'title' => 'Статистика: Реализовано квартир',
        'yAxis' => [
            [
                'title' => 'Реализовано квартир, шт.',
            ]
        ],
        'series' => [
            [
                'title' => 'Реализовано квартир, шт.',
                'yAxis' => 0,
                'function' => 'getChartObjectRealisedData'
            ]
        ]
    ],
];

$responseData = [];

foreach ($types as $typeId => $data) {

    if ($type == $typeId) {

        $response->setParam("title", $data["title"] ?? "");

        $responseData["yAxis"] = $data["yAxis"];
        $responseData["series"] = [];

        foreach ($data["series"] as $series) {

            if (isset($series["function"])) {
                $functionName = $series["function"];
                if (method_exists('ScriptHelper', $functionName)) {
                    $seriesData = ScriptHelper::$functionName($id);
                    $responseData["series"][] = [
                        'title' => $series['title'],
                        'yAxis' => $series['yAxis'],
                        'data' => $seriesData
                    ];
                }
            } else {
                $responseData["series"][] = [
                    'title' => $series['title'],
                    'yAxis' => $series['yAxis'],
                    'data' => []
                ];
            }
        }
    }
}

$response->setParam("data", $responseData);
$response->setSuccess(true);
$response->output();
