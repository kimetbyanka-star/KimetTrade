<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$id = intval($_REQUEST["id"]);
$oid = intval($_REQUEST["oid"]);
$fid = intval($_REQUEST["fid"]);
$action = trim($_REQUEST["action"]);

$permission = \Kimet\Trade\Permissions::get("realtyObjectFlatEdit", ["flat" => $fid, "developer" => $id, "object" => $oid]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "blocks" => ["flats"],
    'flats' => []
]);

if($permission->access()) {

    $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
        'filter' => [
            'ID' => $id,
            'OWNER.VALUE' => $USER->GetID()
        ],
        'limit' => 1
    ])->fetchObject();

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'DEVELOPER.ELEMENT'],
        'filter' => [
            'ID' => $oid,
            'DEVELOPER.VALUE' => $developerObject->getId()
        ],
        'limit' => 1
    ])->fetchObject();

    if ($developerObject && $realtyObject) {

        $plansData = [];
        $pricesData = [];
        $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
            "filter" => [
                "UF_OBJECT_ID" => $realtyObject->getId()
            ],
            "order" => ["UF_ENTRANCE_NUMBER" => "ASC", "UF_FLOOR_NUMBER" => "ASC", "UF_ROOMS" => "ASC"]
        ])->fetchCollection();
        foreach ($flats as $flat) {

            if($flat->getUfPlan()) $plansData[$flat->getUfPlan()] = null;
            if($flat->getUfPrice()) $pricesData[$flat->getUfPrice()] = null;
        }

        if(count($plansData) > 0) {

            $realtyObjectPlans = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::getList([
                'select' => ['ID', 'NAME', 'PREVIEW_PICTURE', 'CODE', 'ROOMS', 'SQUARE'],
                'filter' => [
                    'ID' => array_keys($plansData)
                ]
            ])->fetchCollection();
            foreach ($realtyObjectPlans as $plan) $plansData[$plan->getId()] = $plan;
        }

        if(count($pricesData) > 0) {

            $pricePlans = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
                "select" => ["ID", "NAME", "ROOMS", "FLOORS", "PRICE"],
                "filter" => [
                    "ID" => array_keys($pricesData)
                ],
            ])->fetchCollection();
            foreach ($pricePlans as $pricePlan) $pricesData[$pricePlan->getId()] = $pricePlan;
        }

        foreach ($flats as $flat) {

            $plan = $plansData[$flat->getUfPlan()];
            $price = $pricesData[$flat->getUfPrice()];

            $arPreviewPicture = false;

            if(!is_null($plan)) {

                if ($plan->getPreviewPicture()) {

                    $arPreviewPicture = \CFile::ResizeImageGet(
                        $plan->getPreviewPicture(),
                        array(
                            "width" => 170,
                            "height" => 170
                        ),
                        BX_RESIZE_IMAGE_PROPORTIONAL
                    );
                }
            }

            $data = [
                "id" => $flat->getId(),
                "name" => $flat->getUfName(),
                "entranceNumber" => $flat->getUfEntranceNumber(),
                "floorNumber" => $flat->getUfFloorNumber(),
                "rooms" => $flat->getUfRooms(),
                "square" => $flat->getUfTotalArea(),
                "forSale" => $flat->getUfForSale(),
                "plan" => $plan ? [
                    "id" => $plan->getId(),
                    "picture" => $arPreviewPicture ? $arPreviewPicture["src"] : false,
                ] : null,
                "price" => $price ? [
                    "id" => $price->getId(),
                    "name" => $price->getName(),
                    "price" => $price->getPrice()->getValue(),
                ] : null,
            ];

            $response->addToArrayParam("flats", $data);
        }

        $response->setSuccess(true);
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();