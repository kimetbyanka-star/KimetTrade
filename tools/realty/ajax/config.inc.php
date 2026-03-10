<?php

use Kimet\Trade\Application;

$step = intval($_REQUEST["step"]);
if($step <= 0) $step = 1;
$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

if($step == 1) {
    $tasks = [
        [
            'code' => 'regions',
            'name' => 'Загрузка регионов',
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/kn/places?offset=0&limit=999999&objClass=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportRegionsTask::class,
            'done' => false,
            'step' => 1,
            'params' => []
        ]
    ];
}

if($step == 2) {
    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $regions = $entity::getList([
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => false
        ]
    ])->fetchCollection();

    foreach ($regions as $region) {

        if ($region->getDepthLevel() != 1) continue;

        $tasks[] = [
            'code' => 'regions-' . $region->getId(),
            'name' => 'Загрузка городов: ' . $region->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/kn/places?offset=0&limit=999999&objClass=1&place=' . $region->getXmlId(),
            //'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/places?regionCd='.$region->getXmlId(),
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportCitiesTask::class,
            'done' => false,
            'step' => 2,
            'params' => [
                'sectionId' => $region->getId()
            ]
        ];
    }
}

if($step == 3) {

    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $cities = $entity::getList([
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => true
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($cities as $city) {

        $tasks[] = [
            'code' => 'objects-' . $city->getId(),
            'name' => 'Загрузка объектов: ' . $city->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/kn/object?offset=0&limit=4000&sortField=default&sortType=desc&objClass=1&place=' . $city->getXmlId(),
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectsTask::class,
            'done' => false,
            'step' => 3,
            'params' => [
                'sectionId' => $city->getId()
            ]
        ];
    }
}

if($step == 4) {

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
        'filter' => [
            //'STATUS.VALUE' => 2056
        ]
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $tasks[] = [
            'code' => 'sales-' . $realtyObject->getId(),
            'name' => 'Загрузка продаж: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/object/' . $realtyObject->getXmlId() . '/sales_agg',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectSalesTask::class,
            'done' => false,
            'step' => 4,
            'params' => [
                'objectId' => $realtyObject->getId()
            ]
        ];
    }
}