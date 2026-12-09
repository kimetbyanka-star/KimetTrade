<?php

use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$currentObjectAvgPrices = [];
$currentSectionAvgPrices = [];
$date = new \Bitrix\Main\Type\Date();
//$date = new \Bitrix\Main\Type\Date("13.11.2026", "d.m.Y");
$valueObjects = RealtyObjectsStatTable::getList([
    "filter" => [
        "UF_DATE" => $date,
        "UF_BLOCK" => "sales",
        "UF_PARAM" => "avgPrice"
    ]
])->fetchCollection();
foreach ($valueObjects as $valueObject) {

    if($valueObject->getUfObject() > 0) $currentObjectAvgPrices[$valueObject->getUfObject()] = $valueObject;
    if($valueObject->getUfSection() > 0) $currentSectionAvgPrices[$valueObject->getUfSection()] = $valueObject;
}

$realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'AVG_PRICE'],
    'filter' => [
        'STATUS.VALUE' => 2056
    ],
])->fetchCollection();

foreach ($realtyObjects as $realtyObject) {

    $avgPrice = $realtyObject->getAvgPrice()->getValue();
    $objectId = $realtyObject->getId();

    if(!array_key_exists($objectId, $currentObjectAvgPrices) && $avgPrice > 0) {

        echo $objectId." ";
        $valueObject = RealtyObjectsStatTable::createObject();
        $valueObject->setUfObject($objectId);
        $valueObject->setUfDate($date);
        $valueObject->setUfBlock("sales");
        $valueObject->setUfParam("avgPrice");
        $valueObject->setUfValue($avgPrice);
        $valueObject->save();

    }/* else {

        $valueObject = $currentObjectAvgPrices[$objectId];
        $valueObject->setUfValue($avgPrice);
        $valueObject->save();
    }*/
}

$iblockId = \Kimet\Trade\Application::getEnvConfigParam("realty.iblocks.objects");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

$cityObjects = $entity::getList([
    "select" => ["*", "UF_IS_CITY", "UF_STATS"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
    ],
])->fetchCollection();

foreach ($cityObjects as $cityObject) {

    $objectId = $cityObject->getId();
    $stats = json_decode($cityObject->getUfStats(), true);

    if(!array_key_exists($objectId, $currentSectionAvgPrices) && !empty($stats["avgPrice"])) {

        echo $objectId." ";

        foreach($stats as $param => $value) {

            if(!empty($value)) {

                $valueObject = RealtyObjectsStatTable::createObject();
                $valueObject->setUfSection($objectId);
                $valueObject->setUfDate($date);
                $valueObject->setUfBlock("sales");
                $valueObject->setUfParam($param);
                $valueObject->setUfValue($value);
                $valueObject->save();
            }
        }
    } else {

        //$valueObject = $currentSectionAvgPrices[$objectId];
        //$valueObject->setUfValue($stats["avgPrice"]);
        //$valueObject->save();
    }
}

echo "success";