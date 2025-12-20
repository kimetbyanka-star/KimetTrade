<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Indicators\ExecuteTask::class;

$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => [/*'=IBLOCK_SECTION_ID' => 3*/'ACTIVE' => 'Y'],
        'select' => ['ID', 'NAME', 'UPDATE_PERIOD', 'UPDATED_DATATIME', 'INDICATOR.ELEMENT']
    ]
);

foreach($collectionVariants->fetchCollection() as $variant) {

    $currentDatatime = new \Bitrix\Main\Type\DateTime();

    if(preg_match('/^\d{4}\-\d{2}\-\d{2}/', $variant->getUpdatedDatatime()->getValue())) $updatedDatatime = new \Bitrix\Main\Type\DateTime($variant->getUpdatedDatatime()->getValue(), 'Y-m-d H:i:s');
    else $updatedDatatime = new \Bitrix\Main\Type\DateTime($variant->getUpdatedDatatime()->getValue());

    $currentDatatime->add('-'.$variant->getUpdatePeriod()->getValue().' hours');

    //echo $variant->getName().":".$currentDatatime->format('d.m.Y H:i:s')." >= ".$updatedDatatime->format('d.m.Y H:i:s')."<br />";

    if($currentDatatime >= $updatedDatatime || !$variant->getUpdatedDatatime()->getValue()) {

        $type = 'execute';
        $data = [
            'command' => $class,
            'params' => [
                'indicator' => $variant->getIndicator()->getElement()->getCode(),
                'variant' => $variant->getId()
            ]
        ];

        $task = new $class();
        $task->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, false);
        $task->destroy();
    }
}

?>