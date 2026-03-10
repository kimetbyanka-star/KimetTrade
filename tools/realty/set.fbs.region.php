<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$arStatRegions = [];
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(12);
$statRegions = $entity::getList([
    "filter" => [
        "IBLOCK_ID" => 12
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();

foreach($statRegions as $region) {

    $arStatRegions[$region->getId()] = $region;
}

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(13);
$realtyRegions = $entity::getList([
    "select" => ["*", "UF_FBS_REGION"],
    "filter" => [
        "IBLOCK_ID" => 13,
        "DEPTH_LEVEL" => true
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();

foreach($realtyRegions as $region) {

    $statRegion = $arStatRegions[$region->getUfFbsRegion()];
    if($statRegion) echo $region->getName()." | ".$region->getUfFbsRegion()." | ".$statRegion->getName()."<br />";
}