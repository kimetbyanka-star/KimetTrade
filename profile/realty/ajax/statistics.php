<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;

$id = intval($_REQUEST["id"]);
$oid = intval($_REQUEST["oid"]);

$permission = \Kimet\Trade\Permissions::get("realtyShowObjectStatistics", ["developer" => $id, "object" => $oid]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "blocks" => ["statistics"],
    'statistics' => []
]);

$currentData = \Bitrix\Main\Type\DateTime::createFromTimestamp(time());
$currentYear = $currentData->format("Y");
$currentMonth = $currentData->format("m");

$currentData->add("-1 months");
$previousMonth = $currentData->format("m");
$previousYear = $currentData->format("Y");

if($permission->access()) {

    $attachColumns = [
        "UF_VIEWS" => "views",
        "UF_PHOTO_VIEWS" => "photoViews",
        "UF_CONTACT_VIEWS" => "contactViews",
        "UF_FLAT_VIEWS" => "flatsViews",
        "UF_DETAIL_VIEWS" => "detailViews",
        "UF_MAP_VIEWS" => "mapViews"
    ];

    $statData = [
        "current" => [
            "viewsInList" => [
                "title" => "Просмотры в списке",
                "value" => 0
            ],
            "views" => [
                "title" => "Обратили внимание",
                "value" => 0
            ],
            "photoViews" => [
                "title" => "Просмотры фото",
                "value" => 0
            ],
            "contactViews" => [
                "title" => "Просмотры контактов",
                "value" => 0
            ],
            "flatsViews" => [
                "title" => "Просмотры квартир",
                "value" => 0
            ],
            "detailViews" => [
                "title" => "Просмотры детальной страницы",
                "value" => 0
            ],
            "mapViews" => [
                "title" => "Просмотры на карте",
                "value" => 0
            ]
        ],
        "previous" => [
            "viewsInList" => [
                "title" => "Просмотры в списке",
                "value" => 0
            ],
            "views" => [
                "title" => "Обратили внимание",
                "value" => 0
            ],
            "photoViews" => [
                "title" => "Просмотры фото",
                "value" => 0
            ],
            "contactViews" => [
                "title" => "Просмотры контактов",
                "value" => 0
            ],
            "flatsViews" => [
                "title" => "Просмотры квартир",
                "value" => 0
            ],
            "detailViews" => [
                "title" => "Просмотры детальной страницы",
                "value" => 0
            ],
            "mapViews" => [
                "title" => "Просмотры на карте",
                "value" => 0
            ]
        ]
    ];

    $sectionId = 0;
    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
        'filter' => [
            'ID' => $oid
        ],
    ])->fetchObject();
    if($realtyObject) $sectionId = $realtyObject->getIblockSectionId();

    $currentRecordViews = RealtyObjectsViewsTable::getList([
        'select' => ['*'],
        'filter' => [
            'UF_SECTION' => 0,
            'UF_ELEMENT' => $oid,
            'UF_YEAR' => intval($currentYear),
            'UF_MONTH' => intval($currentMonth)
        ]
    ])->fetchObject();

    $previousRecordViews = RealtyObjectsViewsTable::getList([
        'select' => ['*'],
        'filter' => [
            'UF_SECTION' => 0,
            'UF_ELEMENT' => $oid,
            'UF_YEAR' => intval($previousYear),
            'UF_MONTH' => intval($previousMonth)
        ]
    ])->fetchObject();

    foreach ($attachColumns as $column => $key) {

        if($currentRecordViews) $statData["current"][$key]["value"] = intval($currentRecordViews->get($column));
        if($previousRecordViews) $statData["previous"][$key]["value"] = intval($previousRecordViews->get($column));
    }

    if($sectionId) {

        $currentRecordViews = RealtyObjectsViewsTable::getList([
            'select' => ['*'],
            'filter' => [
                'UF_SECTION' => $sectionId,
                'UF_ELEMENT' => 0,
                'UF_YEAR' => intval($currentYear),
                'UF_MONTH' => intval($currentMonth)
            ]
        ])->fetchObject();
        if($currentRecordViews) $statData["current"]["viewsInList"]["value"] = intval($currentRecordViews->getUfViews());

        $previousRecordViews = RealtyObjectsViewsTable::getList([
            'select' => ['*'],
            'filter' => [
                'UF_SECTION' => $sectionId,
                'UF_ELEMENT' => 0,
                'UF_YEAR' => intval($previousYear),
                'UF_MONTH' => intval($previousMonth)
            ]
        ])->fetchObject();
        if($previousRecordViews) $statData["previous"]["viewsInList"]["value"] = intval($previousRecordViews->getUfViews());
    }

    $response->setSuccess(true);
    $response->setParam("statistics", $statData);

} else $response->setParam("message", "Доступ запрещен");

$response->output();