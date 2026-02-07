<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Indicators\ExecuteTask::class;

$type = 'execute';
$data = [
    'command' => $class,
    'params' => [
        'indicator' => "iif",
        'variant' => 835
    ]
];

$task = new $class();
$task->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, false);
$task->destroy();