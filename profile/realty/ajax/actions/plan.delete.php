<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$id = intval($_REQUEST["id"]);
$action = trim($_REQUEST["action"]);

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

    if ($action == "flat") {

        $fileId = $realtyObjectPlan->getPreviewPicture();
        \CFile::Delete($fileId);
        $realtyObjectPlan->setPreviewPicture(null);

    } else {

        $fileId = $realtyObjectPlan->getDetailPicture();
        \CFile::Delete($fileId);
        $realtyObjectPlan->setDetailPicture(null);
    }

    $realtyObjectPlan->save();

    $response->setSuccess(true);
    $response->setParam("message", "Планировка успешно удалена");

} else $response->setParam("message", "Доступ запрещен");

$response->output();