<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'PERIODS.ITEM'],
    'filter' => [
        'ACTIVE' => 'Y'
    ],
])->fetchCollection();

foreach($tickers as $ticker) {

    $cacheList = [];

    $periods = $ticker->getPeriods()->getItemList();
    foreach ($periods as $period) {

        $periodCode = $period->getXmlId();
        $updateMinutes = match ($periodCode) {
            'M1' => 1,
            'M5' => 2,
            'M15' => 3,
            'M30' => 4,
            'M60' => 5,
            'M120' => 6,
            'M240' => 7,
            'D' => 8,
            'W' => 9,
            'M' => 10
        };


        $cacheList[] = [
            'period' => $periodCode,
            'limit' => 3000,
            'offset' => 0,
            'update_minutes' => $updateMinutes,
            'file' => '/data/moex/candles/candles.' . strtolower($ticker->getCode()) . '.' . strtolower($periodCode) . '.3000.0.json'
        ];
    }

    /*$ticker->setCacheListUpdates(serialize([
        'TYPE' => 'TEXT',
        'TEXT' => ''
    ]));*/

    $ticker->setCacheList(serialize([
        'TYPE' => 'TEXT',
        'TEXT' => empty($cacheList) ? '' : json_encode($cacheList, JSON_PRETTY_PRINT)
    ]));
    $ticker->save();

    echo $ticker->getName() . " (" . $ticker->getCode() . ") - Кэш-лист обновлен<br />";
}