<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $tasks;
include_once ("config.inc.php");

$taskCode = $_REQUEST['code'];
$taskData = json_decode($_REQUEST['data'], true);

$result = [
    "success" => false
];

$currentTask = false;

foreach ($tasks as $task) {

    if($task["code"] == $taskCode) {

        $currentTask = $task;
        break;
    }
}

$taskObject = new $currentTask["class"]($taskData, $currentTask);
if($taskObject->execute()) $result["success"] = true;
else $result["errors"] = $taskObject->getErrors();

header('Content-Type: application/json');
echo json_encode($result);