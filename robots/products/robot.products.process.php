<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$cn = \Bitrix\Main\Application::getConnection();
$cn->query("SET session wait_timeout = 60 * 60 * 24;");
$cn->query("SET session interactive_timeout = 60 * 60 * 24;");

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

    $paramLines = [];
    $params = $data["params"];
    foreach($params as $code => $value) $paramLines[] = $code." = ".$value;

    try {

        if($command) {

            $task = new $command($data);
            if ($task) {
                $task->execute();
                $task->destroy();
            }
        }

        fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command.(count($paramLines) ? "[".implode(", ", $paramLines)."]" : "")."\n");

    } catch (\Throwable $exception) {

        fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command.(count($paramLines) ? "[".implode(", ", $paramLines)."]" : "")."\n");
        fwrite(STDOUT, "-------------------------------------------------------------------------\n\n");
        fwrite(STDOUT, \Bitrix\Main\Entity\Query::getLastQuery()."\n");
        fwrite(STDOUT, $exception->getFile() . ':' . $exception->getLine(). ' - ' . $exception->getMessage()."\n\n".$exception->getTraceAsString()."\n");
        fwrite(STDOUT, "-------------------------------------------------------------------------\n\n");
    }

};

$channel->basic_consume(Application::getQueuesBrokerExchange('products', 'process'), '', false, true, false, false, $callback);
$channel->consume();

$channel->close();
$connection->close();
?>