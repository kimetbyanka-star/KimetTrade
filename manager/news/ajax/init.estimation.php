<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$ID = intval($_REQUEST["ID"]);
$YN = ($_REQUEST["estimation"] == "Y");

if($USER->IsAdmin() && $ID > 0) {

    $tasksEntityClass = \Kimet\Trade\Tasks\BaseTask::getTasksEntityClass();
    $task = $tasksEntityClass::getById($ID)->fetch();

    if($task) {

        $news = \Bitrix\Iblock\Elements\ElementNewsTable::getById($task["UF_ENTITY_ID"])->fetchObject();

        $propertyNeedEstimation = \Bitrix\Iblock\PropertyTable::getList(array(
            'filter' => array('IBLOCK_ID' => $news->getIblockId(), 'CODE' => 'NEED_ESTIMATION'),
            'select' => array('ID', 'CODE'),
        ))->fetchObject();

        if ($YN) {

            $enumY = \Bitrix\Iblock\PropertyEnumerationTable::getList(array(
                'filter' => array('PROPERTY_ID' => $propertyNeedEstimation->getId(), 'XML_ID' => 'Y'),
            ))->fetch();
            $news->setNeedEstimation($enumY["ID"]);

        } else {

            $enumN = \Bitrix\Iblock\PropertyEnumerationTable::getList(array(
                'filter' => array('PROPERTY_ID' => $propertyNeedEstimation->getId(), 'XML_ID' => 'N'),
            ))->fetch();
            $news->setNeedEstimation($enumN["ID"]);
        }

        $news->save();

        $tasksEntityClass::update($task["ID"], [
            "UF_PROCESSED" => true,
            "UF_DATETIME_PROCESSED" => new \Bitrix\Main\Type\DateTime()
        ]);
    }
}

?>
