<?php

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$id = intval($_REQUEST["id"]);
$app = Application::getInstance();

$permission = \Kimet\Trade\Permissions::get("pricesImport");
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "tasks" => []
]);

if($permission->access()) {

    global $tasks;
    include_once ("config.inc.php");

    $response->setParam("tasks", $tasks);
    $response->setSuccess(true);

} else $response->setParam("message", "Доступ запрещен");

$response->output();