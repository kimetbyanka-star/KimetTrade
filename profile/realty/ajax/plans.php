<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$ID = intval($_REQUEST["id"]);
$OID = intval($_REQUEST["oid"]);

$permission = \Kimet\Trade\Permissions::get("realtyObjectPlanEdit", ["developer" => $ID, "object" => $OID]);

if($permission->access()) {

    $response = [
        'success' => true,
        'blocks' => ["plans"],
        'plans' => []
    ];

    $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
        'filter' => [
            'ID' => $ID,
            'OWNER.VALUE' => $USER->GetID()
        ],
        'limit' => 1
    ])->fetchObject();

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'DEVELOPER.ELEMENT'],
        'filter' => [
            'ID' => $OID,
            'DEVELOPER.VALUE' => $developerObject->getId()
        ],
        'limit' => 1
    ])->fetchObject();

    if ($developerObject && $realtyObject) {

        $plans = [];
        $realtyObjectPlans = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::getList([
            'select' => ['ID', 'NAME', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'CODE', 'ROOMS', 'SQUARE'],
            'filter' => [
                'DEVELOPER.VALUE' => $developerObject->getId(),
                'OBJECT.VALUE' => $realtyObject->getId(),
            ]
        ])->fetchCollection();
        foreach ($realtyObjectPlans as $plan) {

            $arPreviewPicture = false;
            if($plan->getPreviewPicture()) {

                $arPreviewPicture = \CFile::ResizeImageGet(
                    $plan->getPreviewPicture(),
                    array(
                        "width" => 170,
                        "height" => 170
                    ),
                    BX_RESIZE_IMAGE_PROPORTIONAL
                );
            }

            $arDetailPicture = false;
            if($plan->getDetailPicture()) {

                $arDetailPicture = \CFile::ResizeImageGet(
                    $plan->getDetailPicture(),
                    array(
                        "width" => 170,
                        "height" => 170
                    ),
                    BX_RESIZE_IMAGE_PROPORTIONAL
                );
            }

            $plans[$plan->getRooms()->getValue()][(string)$plan->getSquare()->getValue()] = [
                "id" => $plan->getId(),
                "flatPlan" => $plan->getPreviewPicture() ? \CFile::GetPath($plan->getPreviewPicture()) : false,
                "floorPlan" => $plan->getDetailPicture() ? \CFile::GetPath($plan->getDetailPicture()) : false,
                "flatPlanPreview" => $arPreviewPicture ? $arPreviewPicture["src"] : false,
                "floorPlanPreview" => $arDetailPicture ? $arDetailPicture["src"] : false
            ];
        }

        $flatsData = [];
        $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
            "filter" => [
                "UF_OBJECT_ID" => $realtyObject->getId()
            ],
            "order" => ["UF_ROOMS" => "ASC"]
        ])->fetchCollection();
        foreach ($flats as $flat) {

            $square = (string)str_replace(',', '.', $flat->getUfTotalArea());
            $plan = $plans[$flat->getUfRooms()][$square];
            $flatsData[$flat->getUfRooms()][$square] = [
                "id" => $plan ? $plan["id"] : false,
                "flatPlan" => $plan ? $plan["flatPlan"] : false,
                "floorPlan" => $plan ? $plan["floorPlan"] : false,
                "flatPlanPreview" => $plan ? $plan["flatPlanPreview"] : false,
                "floorPlanPreview" => $plan ? $plan["floorPlanPreview"] : false
            ];
        }

        $index = 1;

        foreach($flatsData as $rooms => $roomsData) {
            foreach ($roomsData as $square => $room) {

                $response["plans"][] = [
                    "index" => $index++,
                    "id" => $room["id"],
                    "rooms" => $rooms,
                    "square" => $square,
                    "flatPlan" => $room["flatPlan"],
                    "flatPlanPreview" => $room["flatPlanPreview"],
                    "floorPlan" => $room["floorPlan"],
                    "floorPlanPreview" => $room["floorPlanPreview"],
                    "developerId" => $developerObject->getId(),
                    "objectId" => $realtyObject->getId()
                ];
            }
        }
    }


} else {

    $response = [
        'success' => false
    ];
}

header('Content-Type: application/json');
echo json_encode($response);