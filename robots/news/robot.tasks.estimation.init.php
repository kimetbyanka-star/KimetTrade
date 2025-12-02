<?php
/*
 * Инициализация задания в очередь, которое посылает в бот вопросы менеджеру по обработке новостей
 */
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Estimations\EstimationInitTask::class;

$type = 'estimation.init';
$data = [
    'command' => $class,
    'params' => []
];

$task = new $class();
$task->queueTask(Application::getQueuesBrokerExchange('news'), $type, $data, true);
$task->destroy();

?>