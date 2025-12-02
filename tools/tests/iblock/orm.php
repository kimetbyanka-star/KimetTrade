<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$task = new \Kimet\Trade\Tasks\Estimations\EstimationRateTask();
/*$items = \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("Tasks")::getList([
    "select" => ["ID", "UF_QUEUE"]
])->fetchObject();
var_dump($items->getUfQueue());*/
//echo $task->getTasksEntityClass(); exit;
$task->execute();
$task->destroy();

?>