<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$id = intval($_REQUEST["id"]);

$developerId = false;
$objectId = false;

if($realtyObjectPlan = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::getList([
    'select' => ['ID', 'NAME', 'CODE', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DEVELOPER.ELEMENT', 'OBJECT.ELEMENT', 'ROOMS', 'SQUARE'],
    'filter' => [
        'ID' => $id
    ],
    'limit' => 1
])->fetchObject()) {

    $developerId = $realtyObjectPlan->getDeveloper()->getElement()->getId();
    $objectId = $realtyObjectPlan->getObject()->getElement()->getId();
}

$permission = \Kimet\Trade\Permissions::get("realtyObjectPlanEdit", ["developer" => $developerId, "object" => $objectId]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "id" => $id
]);

if($permission->access()) {

    $arPreviewPicture = false;
    if($realtyObjectPlan->getPreviewPicture()) {

        $arPreviewPicture = \CFile::ResizeImageGet(
            $realtyObjectPlan->getPreviewPicture(),
            array(
                "width" => 170,
                "height" => 170
            ),
            BX_RESIZE_IMAGE_PROPORTIONAL
        );
    }

    $arDetailPicture = false;
    if($realtyObjectPlan->getDetailPicture()) {

        $arDetailPicture = \CFile::ResizeImageGet(
            $realtyObjectPlan->getDetailPicture(),
            array(
                "width" => 170,
                "height" => 170
            ),
            BX_RESIZE_IMAGE_PROPORTIONAL
        );
    }

    $response->setParams([
        "flatPlan" => $realtyObjectPlan->getPreviewPicture() ? \CFile::GetPath($realtyObjectPlan->getPreviewPicture()) : false,
        "floorPlan" => $realtyObjectPlan->getDetailPicture() ? \CFile::GetPath($realtyObjectPlan->getDetailPicture()) : false,
        "flatPlanPreview" => $arPreviewPicture ? $arPreviewPicture["src"] : false,
        "floorPlanPreview" => $arDetailPicture ? $arDetailPicture["src"] : false,
        "developerId" => $developerId,
        "objectId" => $objectId,
        "rooms" => $realtyObjectPlan->getRooms()->getValue(),
        "square" => $realtyObjectPlan->getSquare()->getValue()
    ]);
    $response->setSuccess(true);

} else $response->setParam("message", "Доступ запрещен");

$response->output();