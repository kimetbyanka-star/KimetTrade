<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$connection = new AMQPStreamConnection(
    Application::getEnvConfigParam("queues-broker.host"),
    Application::getEnvConfigParam("queues-broker.port"),
    Application::getEnvConfigParam("queues-broker.user"),
    Application::getEnvConfigParam("queues-broker.password"));

$channel = $connection->channel();

$callback = function (AMQPMessage $msg) {

    $task = null;
    $data = json_decode($msg->getBody(), true);
    $command = $data["command"];

    if($command) {

        $task = new $command($data);
        if ($task) {
            $task->execute();
            $task->destroy();
        }
    }
    fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command."\n");

};

$channel->basic_consume(Application::getQueuesBrokerExchange('errors', 'process'), '', false, true, false, false, $callback);

try {
    $channel->consume();
} catch (\Throwable $exception) {

    fwrite(STDOUT, "\n".'['.date('d.m.Y H:i:s').'] ' . $exception->getFile() . ':' . $exception->getLine(). ' - ' . $exception->getMessage()."\n\n".$exception->getTraceAsString()."\n\n");
}

$channel->close();
$connection->close();
?>