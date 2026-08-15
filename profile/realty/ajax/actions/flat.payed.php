<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$id = intval($_REQUEST["id"]);
$payed = trim($_REQUEST["payed"]) == "Y" ? true : false;

$permission = \Kimet\Trade\Permissions::get("realtyObjectFlatEdit", ["flat" => $id]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "id" => $id
]);

if($permission->access()) {

    if($realtyObjectFlat = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
        'filter' => [
            'ID' => $id
        ],
        'limit' => 1
    ])->fetchObject()) {

        $realtyObjectFlat->setUfForSale($payed == "Y" ? true : false);
        $realtyObjectFlat->save();

        $response->setSuccess(true);
        $response->setParam("message", "Квартира добавлена в лист продажи");
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();