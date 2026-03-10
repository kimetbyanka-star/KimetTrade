<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $tasks;
include_once ("config.inc.php");

$step = intval($_REQUEST["step"]);

$stepTasks = [];
foreach($tasks as $task) {

    if($task["step"] == $step) $stepTasks[] = $task;
}

header('Content-Type: application/json');
echo json_encode([
    "tasks" => $stepTasks
]);