<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$permission = \Kimet\Trade\Permissions::get("commentsGenerate");
$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$entityType = $_REQUEST["entityType"] ?? false;
$entityId = intval($_REQUEST["entityId"]) ?? false;
$userId = intval($_REQUEST["userId"]) ?? false;
$comment = trim($_REQUEST["comment"]) ?? false;
$parentId = intval($_REQUEST["parentId"]) ?? 0;

include_once ($_SERVER["DOCUMENT_ROOT"]."/tools/comments/generate/config.inc.php");


if($permission->access()) {

    $result = \Kimet\Trade\Entities\Content\CommentsTable::add([
        "UF_ENTITY_TYPE" => $entityType,
        "UF_ENTITY_ID" => $entityId,
        "UF_COMMENT" => $comment,
        "UF_DATETIME" => new \Bitrix\Main\Type\DateTime(),
        "UF_USER" => $userId,
        "UF_PARENT_ID" => $parentId,
        "UF_NEED_MODERATE" => false
    ]);

    if ($result->isSuccess()) $response->setSuccess(true);

} else $response->setParam("message", "Доступ запрещен");

$response->output();