<?php

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$citiesStatData = [];
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
$cities = $entity::getList([
    "select" => ["*", "UF_STATS", "UF_PREV_STATS"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "UF_IS_CITY" => true
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();
foreach ($cities as $city) $citiesStatData[$city->getId()] = $city;

$realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'AVG_PRICE', 'DATE_READY', 'ELEM_LIVING_CNT', 'AI_RATE_MIN'],
    'filter' => [
        'STATUS.VALUE' => 2056
    ]
])->fetchCollection();

foreach ($realtyObjects as $realtyObject) {

    $order = rand(0, 10000);
    if(empty($realtyObject->getAiRateMin()->getValue())) $order += 10000000;
    if(empty($realtyObject->getAvgPrice()->getValue())) $order += 10000000;
    if(empty($realtyObject->getElemLivingCnt()->getValue())) $order += 1000000;
    if(empty($realtyObject->getDateReady()->getValue())) $order += 100000;

    $realtyObject->setSort($order);
    $realtyObject->save();
}

echo "success";