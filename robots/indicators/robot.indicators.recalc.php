<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use \Kimet\Trade\Application;

$class = \Kimet\Trade\Tasks\Indicators\ExecuteTask::class;

$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => [
            /*'=IBLOCK_SECTION_ID' => 3*/
            'ACTIVE' => 'Y',
            [
                'LOGIC' => 'OR',
                '>UPDATE_PERIOD.VALUE' => 0,
                '>UPDATE_PERIOD_MINUTES.VALUE' => 0
            ],
            [
                'LOGIC' => 'OR',
                'BLOCKED_DATETIME.VALUE' => false,
                '<BLOCKED_DATETIME.VALUE' => (new \Bitrix\Main\Type\DateTime())->format('d.m.Y H:i:s')
            ]
        ],
        'select' => ['ID', 'NAME', 'UPDATE_PERIOD', 'UPDATE_PERIOD_MINUTES', 'UPDATED_DATETIME', 'INDICATOR.ELEMENT'],
        'order' => [
            'UPDATED_DATETIME.VALUE' => 'ASC'
        ]
    ]
);

$cnt = 0;
foreach($collectionVariants->fetchCollection() as $variant) {

    $currentDatatime = new \Bitrix\Main\Type\DateTime();

    if(preg_match('/^\d{4}\-\d{2}\-\d{2}/', $variant->getUpdatedDatetime()->getValue())) $updatedDatatime = new \Bitrix\Main\Type\DateTime($variant->getUpdatedDatetime()->getValue(), 'Y-m-d H:i:s');
    else $updatedDatatime = new \Bitrix\Main\Type\DateTime($variant->getUpdatedDatetime()->getValue());

    if($variant->getUpdatePeriod()->getValue()) $currentDatatime->add('-'.$variant->getUpdatePeriod()->getValue().' hours');
    else if($variant->getUpdatePeriodMinutes()->getValue()) $currentDatatime->add('-'.$variant->getUpdatePeriodMinutes()->getValue().' minutes');

    //echo $variant->getName()." [ ".$variant->getId()." ]:".$currentDatatime->format('d.m.Y H:i:s')." >= ".$updatedDatatime->format('d.m.Y H:i:s')."<br />";
    //exit;
    //continue;

    if($currentDatatime >= $updatedDatatime || !$variant->getUpdatedDatetime()->getValue()) {

        echo $variant->getId()." ";

        $blockedDatetime = new \Bitrix\Main\Type\DateTime();
        if($variant->getUpdatePeriod()->getValue() > 0) $blockedDatetime->add($variant->getUpdatePeriod()->getValue().' hours');
        else if($variant->getUpdatePeriodMinutes()->getValue() > 0) $blockedDatetime->add($variant->getUpdatePeriodMinutes()->getValue().' minutes');

        $variant->setBlockedDatetime($blockedDatetime);
        $variant->save();

        $type = 'execute';
        $data = [
            'command' => $class,
            'params' => [
                'indicator' => $variant->getIndicator()->getElement()->getCode(),
                'variant' => $variant->getId(),
                'recalc' => true
            ]
        ];

        $task = new $class();
        $task->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, false);
        $task->destroy();

        $cnt++;
    }

    //if($cnt > 100) break;
}

?>