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

        $timestamp = $data['timestamp'];
        $scriptName = $data['script_name'];
        //fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command.(count($paramLines) ? "[".implode(", ", $paramLines)."]" : "")." [Created: ".date('d.m.Y H:i:s', $timestamp).", ".$scriptName."]"."\n");
        fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command.(count($paramLines) ? "[".implode(", ", $paramLines)."]" : "")."\n");

    } catch (\Throwable $exception) {

        fwrite(STDOUT, '['.date('d.m.Y H:i:s').'] '.$msg->getRoutingKey().': '.$command.(count($paramLines) ? "[".implode(", ", $paramLines)."]" : "")."\n");
        fwrite(STDOUT, $exception->getFile() . ':' . $exception->getLine(). ' - ' . $exception->getMessage()."\n\n".$exception->getTraceAsString()."\n\n");
    }

};

$channel->basic_consume(Application::getQueuesBrokerExchange('indicators', 'execute'), '', false, true, false, false, $callback);
$channel->consume();

$channel->close();
$connection->close();
?>