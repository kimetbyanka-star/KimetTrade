<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$task = new \Kimet\Trade\Tasks\Estimations\EstimationRateTask();
$task->execute();
$task->destroy();

?>