<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$task = new \Kimet\Trade\Tasks\Errors\ErrorsAlertTask();
$task->execute();
$task->destroy();

?>