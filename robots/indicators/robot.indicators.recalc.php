<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Indicators\ExecuteTask::class;

$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => ['=IBLOCK_SECTION_ID' => 3],
        'select' => ['ID']
    ]
);

foreach($collectionVariants->fetchCollection() as $variant) {

    $type = 'execute';
    $data = [
        'command' => $class,
        'params' => [
            'indicator' => 'iif',
            'variant' => $variant->getId()
        ]
    ];

    $task = new $class();
    $task->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, true);
    $task->destroy();
}

?>