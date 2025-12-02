<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Errors\ErrorsAlertTask::class;

$type = 'alert';
$data = [
    'command' => $class,
    'params' => []
];

$task = new $class();
$task->queueTask(Application::getQueuesBrokerExchange('errors'), $type, $data, true);
$task->destroy();

?>