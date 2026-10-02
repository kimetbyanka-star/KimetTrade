<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'CACHE_LIST'],
    'filter' => [
        "!CACHE_LIST.VALUE" => false,
        "!FIGI.VALUE" => false,
        "!PERIODS.VALUE" => false,
        [
            'LOGIC' => 'OR',
            'CACHE_NEED_UPDATE.VALUE' => false,
            '<CACHE_NEED_UPDATE.VALUE' => time()
        ]
    ],
    'order' => ['CACHE_NEED_UPDATE.VALUE' => 'ASC'],
])->fetchCollection();

foreach ($tickers as $ticker) {

    Application::addTask(
        \Kimet\Trade\Tasks\Candles\Cache\Custom\Moex::class,
        'process',
        'system',
        [
            'ticker' => $ticker->getCode()
        ]
    );

    echo $ticker->getCode()." - Добавлена в очередь<br />";
}