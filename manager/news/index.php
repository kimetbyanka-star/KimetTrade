<?

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Новости");
?>
<?php
if($USER->IsAdmin()) {

$queueTask = Application::getQueuesBrokerExchange('news');
$typeTask = 'estimation.question';
$tasksEntityClass = \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("Tasks");

$filter = [
        'UF_QUEUE' => $queueTask,
        'UF_TYPE' => $typeTask,
        'UF_PROCESSED' => 'N'
];
$tasks = $tasksEntityClass::getList([
        'select' => ['*'],
        'filter' => $filter,
        'order' => ['UF_DATETIME_INIT' => 'ASC']
])->fetchCollection();

?>
<div class="ticker-news-block">
<?php

foreach ($tasks as $task) {

    $newObject = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
            'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
            'filter' => ['ID' => $task->getUfEntityId()],
    ])->fetchObject();
    $tickerObject = \Bitrix\Iblock\Elements\ElementTickersTable::getById($task->getUfParam_0())->fetchObject();
    ?>
    <div class="ticker-news-item">
        <div class="row">
            <div class="col-2">
                <a class="btn btn-sm btn-outline-secondary" href="/fonds/ticker/<?=$tickerObject->getCode()?>/"><?=$tickerObject->getName()?></a>
            </div>
            <div class="col">
                <div class="ticker-news-date"><?=$newObject->getActiveFrom()->format("d.m.Y H:i")?>, <strong><?=$newObject->getContentPlatform()->getSection()->getName()?></strong></div>
                <div class="ticker-news-title"><a href="<?=$newObject->getUrl()->getValue()?>" target="_blank"><?=$newObject->getName()?></a></div>
            </div>
            <div class="col-md-auto text-end">
                <a href="/manager/news/ajax/init.estimation.php?ID=<?=$task->getId()?>&estimation=Y" class="btn btn-sm btn-success btn-ajax">Да</a>
                <a href="/manager/news/ajax/init.estimation.php?ID=<?=$task->getId()?>&estimation=N" class="btn btn-sm btn-danger btn-ajax">Нет</a>
            </div>
        </div>
    </div>
    <?php
}
?>
</div>
<script type="text/javascript">

    setTimeout(function() {
        location.href = '/manager/news/';
    }, 60 * 60 * 1000);

    $(".btn-ajax").click(function () {

        const _this = $(this);
        const href = $(this).attr('href');

        $.ajax({
            url: href,
            success: function(response) {

                _this.parents(".ticker-news-item").remove();
            },
            error: function(xhr, status, error) {
            }
        });

        return false;
    });

</script>
<?php } ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>