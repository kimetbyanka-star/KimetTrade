<?php

use Kimet\Trade\Application;
use Bitrix\Main\ORM\Fields\ExpressionField;
use Bitrix\Iblock\SectionElementTable;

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
            "UF_IS_CITY" => true,
            "ACTIVE" => "Y"
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($cities as $city) {

        $rsCount = SectionElementTable::getList([
            'runtime' => [
                new ExpressionField('CNT', 'COUNT(*)')
            ],
            'filter' => [
                '=IBLOCK_SECTION_ID' => $city->getId(),
            ],
            'select' => ['CNT']
        ]);
        $count = ($row = $rsCount->fetch()) ? (int)$row['CNT'] : 0;
        $count = (int)($count * 1.2);

        $offset = 0;

        while ($offset < $count) {

            $tasks[] = [
                'code' => 'objects-' . $city->getId() . '-' . $offset,
                'name' => 'Загрузка объектов [offset = ' . $offset . ', limit = 50, count = ' . $count . ']: ' . $city->getName(),
                'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/kn/object?offset=' . $offset . '&limit=50&sortField=default&sortType=desc&place=' . $city->getXmlId(),
                'method' => 'get',
                'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectsTask::class,
                'done' => false,
                'step' => 3,
                'params' => [
                    'sectionId' => $city->getId()
                ]
            ];

            $offset += 50;
        }
    }
}

if($step == 4) {

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
        'filter' => [
            'STATUS.VALUE' => 2056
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

if($step == 5) {

    $developers = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
        'select' => ['ID', 'XML_ID', 'CODE', 'NAME', 'SHORTNAME', 'INN'],
        'filter' => [
            'LOGIC' => 'OR',
            'CONTACT.VALUE' => false,
            'WWW.VALUE' => false,
            'PHONE.VALUE' => false,
            'EMAIL.VALUE' => false
        ]
    ])->fetchCollection();
    foreach ($developers as $developer) {

        $tasks[] = [
            'code' => 'developer-' . $developer->getId(),
            'name' => 'Загрузка контактов застройщика: ' . $developer->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/%D0%B5%D0%B4%D0%B8%D0%BD%D1%8B%D0%B9-%D1%80%D0%B5%D0%B5%D1%81%D1%82%D1%80-%D0%B7%D0%B0%D1%81%D1%82%D1%80%D0%BE%D0%B9%D1%89%D0%B8%D0%BA%D0%BE%D0%B2/%D0%B7%D0%B0%D1%81%D1%82%D1%80%D0%BE%D0%B9%D1%89%D0%B8%D0%BA/' . $developer->getXmlId(),
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportDevelopersTask::class,
            'done' => false,
            'step' => 5,
            'params' => [
                'developerId' => $developer->getId()
            ],
            'rawData' => true
        ];
    }
}

if($step == 6) {

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'DATETIME_PHOTO_UPDATED'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            //'IBLOCK_SECTION_ID' => 5189
        ],
        'order' => ['DATETIME_PHOTO_UPDATED.VALUE' => 'ASC']
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $tasks[] = [
            'code' => 'photo-' . $realtyObject->getId(),
            'name' => 'Загрузка фотографий объекта: ' . $realtyObject->getName() . ' / ' . $realtyObject->getDatetimePhotoUpdated()->getValue(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/%D1%81%D0%B5%D1%80%D0%B2%D0%B8%D1%81%D1%8B/api/object/construction/progress/photo/' . $realtyObject->getXmlId(),
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectPhotosTask::class,
            'done' => false,
            'step' => 6,
            'params' => [
                'objectId' => $realtyObject->getId()
            ]
        ];
    }
}

if($step == 7) {

    if(array_key_exists("code", $_REQUEST)) {

        $filter = [
            'ID' => preg_replace("/[^\d]+/iu", "", $_REQUEST["code"]),
        ];

    } else {

        $filter = [
            'STATUS.VALUE' => 2056,
            'FLAT_STUDIO_COUNT.VALUE' => false,
            'FLAT_ONEROOM_COUNT.VALUE' => false,
            'FLAT_TWOROOM_COUNT.VALUE' => false,
            'FLAT_THREEROOM_COUNT.VALUE' => false
        ];
    }

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'DATETIME_PHOTO_UPDATED'],
        'filter' => $filter
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $tasks[] = [
            'code' => 'flats-studio-' . $realtyObject->getId(),
            'name' => 'Загрузка данных по студиям: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/objects/'.$realtyObject->getXmlId().'/flats?flatGroupType=studio&limit=1000&offset=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectFlatsTask::class,
            'done' => false,
            'step' => 7,
            'params' => [
                'objectId' => $realtyObject->getId(),
                'flatType' => 'studio'
            ]
        ];


        $tasks[] = [
            'code' => 'flats-oneRoom-' . $realtyObject->getId(),
            'name' => 'Загрузка данных по однушкам: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/objects/'.$realtyObject->getXmlId().'/flats?flatGroupType=oneRoom&limit=1000&offset=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectFlatsTask::class,
            'done' => false,
            'step' => 7,
            'params' => [
                'objectId' => $realtyObject->getId(),
                'flatType' => 'oneRoom'
            ]
        ];

        $tasks[] = [
            'code' => 'flats-twoRoom-' . $realtyObject->getId(),
            'name' => 'Загрузка данных по двушкам: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/objects/'.$realtyObject->getXmlId().'/flats?flatGroupType=twoRoom&limit=1000&offset=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectFlatsTask::class,
            'done' => false,
            'step' => 7,
            'params' => [
                'objectId' => $realtyObject->getId(),
                'flatType' => 'twoRoom'
            ]
        ];

        $tasks[] = [
            'code' => 'flats-threeRoom-' . $realtyObject->getId(),
            'name' => 'Загрузка данных по трешкам: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/objects/'.$realtyObject->getXmlId().'/flats?flatGroupType=threeRoom&limit=1000&offset=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectFlatsTask::class,
            'done' => false,
            'step' => 7,
            'params' => [
                'objectId' => $realtyObject->getId(),
                'flatType' => 'threeRoom'
            ]
        ];

        $tasks[] = [
            'code' => 'flats-fourRoom-' . $realtyObject->getId(),
            'name' => 'Загрузка данных по четверкам: ' . $realtyObject->getName(),
            'url' => 'https://xn--80az8a.xn--d1aqf.xn--p1ai/portal-kn/api/kn/objects/'.$realtyObject->getXmlId().'/flats?flatGroupType=fourRoom&limit=1000&offset=0',
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectFlatsTask::class,
            'done' => false,
            'step' => 7,
            'params' => [
                'objectId' => $realtyObject->getId(),
                'flatType' => 'fourRoom'
            ]
        ];
    }
}

if($step == 8) {

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'DATETIME_PHOTO_UPDATED'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            '>AVG_PRICE.VALUE' => 0,
            '!DATE_READY.VALUE' => false
        ],
        'order' => ['DATETIME_MERGE_UPDATED.VALUE' => 'ASC']
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $tasks[] = [
            'code' => 'merge-' . $realtyObject->getId(),
            'name' => 'Сравнение объекта: ' . $realtyObject->getName() . ' / ' . $realtyObject->getDatetimeMergeUpdated()->getValue(),
            'url' => null,
            'method' => 'get',
            'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectMergeTask::class,
            'done' => false,
            'step' => 8,
            'params' => [
                'objectId' => $realtyObject->getId()
            ],
            'rawData' => true
        ];
    }
}