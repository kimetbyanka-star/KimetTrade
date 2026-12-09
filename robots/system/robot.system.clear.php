<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Application;

$tasksEntityClass = \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("Tasks");

$connection = Application::getConnection();
$tableName = $tasksEntityClass::getTableName();

$currentDate = new \Bitrix\Main\Type\DateTime();
$currentDate->add('-3 day');

$sqlDate = "'" . $connection->getSqlHelper()->forSql($currentDate->format("Y-m-d H:i:s")) . "'";

$connection->queryExecute(
    "DELETE FROM ".$tableName." WHERE UF_DATETIME_INIT < ".$sqlDate
);