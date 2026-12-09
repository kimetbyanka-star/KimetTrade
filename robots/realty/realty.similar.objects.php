<?php

// Скрипт на Битрикс, который генерирует в свойство SIMILAR_OBJECTS идентификаторы похожих объектов по цене и по сроку сдачи.

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
use Bitrix\Iblock\ORM\PropertyValue;

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
$cities = $entity::getList([
    "select" => ["ID", "NAME"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "UF_IS_CITY" => true
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();

$cnt = 1;
foreach ($cities as $city) {

    $realtySimilarObjects = [];
    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID', 'XML_ID', 'AVG_PRICE', 'DATE_READY'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            'IBLOCK_SECTION_ID' => $city->getId()
        ]
    ])->fetchCollection();

    $realtyObjects2 = clone $realtyObjects;

    foreach ($realtyObjects as $realtyObject) {

        $koffs = [];
        //if(empty($realtyObject->getAvgPrice()->getValue()) || empty($realtyObject->getDateReady()->getValue())) continue;

        foreach ($realtyObjects2 as $realtyObject2) {

            $koffPrice = 10;
            $koffDate = 10;

            if($realtyObject->getId() == $realtyObject2->getId()) continue;

            if(!empty($realtyObject->getAvgPrice()->getValue()) && !empty($realtyObject->getDateReady()->getValue())) {

                $priceDiff = abs($realtyObject->getAvgPrice()->getValue() - $realtyObject2->getAvgPrice()->getValue());
                $dateDiff = abs(strtotime($realtyObject->getDateReady()->getValue()) - strtotime($realtyObject2->getDateReady()->getValue()));

                $koffPrice = abs(1 - ($priceDiff / $realtyObject->getAvgPrice()->getValue()));
                $koffDate = abs(1 - ($dateDiff / (365 * 24 * 60 * 60)));
            }

            $koffs[$realtyObject2->getId()] = ($koffPrice + $koffDate) / 2;
        }

        asort($koffs);
        $koffs = array_slice($koffs, 0, 8, true);

        $realtyObject->removeAllSimilarObjects();
        foreach (array_keys($koffs) as $similarId) $realtyObject->addToSimilarObjects(new PropertyValue($similarId));
        $realtyObject->save();

        echo $cnt.". ".$realtyObject->getName()." - ".$realtyObject->getAvgPrice()->getValue()." - ".$realtyObject->getDateReady()->getValue()."<br />";;
        $cnt++;
    }
}
