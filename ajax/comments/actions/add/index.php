<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$entityType = trim($_REQUEST["entityType"]);
$entityId = intval($_REQUEST["entityId"]);
$content = trim($_REQUEST["content"]);
$parentId = intval($_REQUEST["parentId"]);

$permission = \Kimet\Trade\Permissions::get("commentsEdit");
$response = \Kimet\Trade\Data\System\Response::fromArray([]);

if($permission->access()) {

    $isError = false;
    if(mb_strlen($content) <= 2) {
        $response->setParam("message", "Комментарий должен содержать не менее 2 символов");
        $isError = true;
    }

    if(!$isError) {

        $result = \Kimet\Trade\Entities\Content\CommentsTable::add([
            "UF_ENTITY_TYPE" => $entityType,
            "UF_ENTITY_ID" => $entityId,
            "UF_COMMENT" => $content,
            "UF_DATETIME" => new \Bitrix\Main\Type\DateTime(),
            "UF_USER" => $USER->GetID(),
            "UF_PARENT_ID" => $parentId
        ]);

        if ($result->isSuccess()) $response->setSuccess(true);
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();