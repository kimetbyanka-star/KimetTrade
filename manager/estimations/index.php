<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оценки");
?>
<?php

use Kimet\Trade\Entities\Content\AiEstimationNewsTable;
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/summernote/summernote-bs5.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/summernote/summernote-bs5.css");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/admin/workspace.js");

$nav = new \Bitrix\Main\UI\PageNavigation("page");
$nav->allowAllRecords(true)
    ->setPageSize(20)
    ->initFromUri();

$resultEstimationList = AiEstimationNewsTable::getList([
    'select' => ["*", "NEWS", "NEWS.URL", "TICKER", 'AI_CHAT'],
    'order' => ['UF_DATETIME' => 'DESC'],
    'count_total' => true,
    'offset' => $nav->getOffset(),
    'limit' => $nav->getLimit(),
]);
$nav->setRecordCount($resultEstimationList->getCount());
?>
<div class="card-estimations-block">
<?php while($estimation = $resultEstimationList->fetchObject()) { ?>
<div class="card">
    <div class="card-body">
        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill<?php if($estimation->getUfRate() < 0) { ?> bg-danger<?php } else { ?> bg-success<?php } ?>">
            <?=$estimation->getUfRate()?> / <?=$estimation->getUfRatePower()?> <span class="visually-hidden">оценка новости</span>
        </span>
        <h5 class="card-title"><a href="<?=$estimation->getNews()?->getUrl()?->getValue()?>" target="_blank"><?=$estimation->getNews()?->getName()?></a></h5>
        <h6 class="card-subtitle mb-2 text-body-secondary"><?=$estimation->getTicker()?->getName()?>, <?=$estimation->getUfDatetime()?></h6>
        <div class="card-text">
            <form name="estimation<?=$estimation->getId()?>Edit" method="post" action="/manager/estimations/actions/edit/" class="form-estimation-edit">
                <input type="hidden" name="estimationId" value="<?=$estimation->getId()?>">
                <textarea name="contentNews" id="summernote<?=$estimation->getId()?>" class="html-editor" rows="5" placeholder="Введите текст новости">
                    <?=preg_replace("/<style.*?<\/style>/ius", "", $estimation->getNews()?->getPreviewText())?>
                </textarea>
                <div class="d-flex gap-1">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="rateEstimations" placeholder="" value="<?=$estimation->getUfRate()?>">
                        <label for="floatingInput">Оценка</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="ratePowerEstimations" placeholder="" value="<?=$estimation->getUfRatePower()?>">
                        <label for="floatingInput">Сила оценка</label>
                    </div>
                </div>
            </form>
            <div class="row justify-content-between gap-1 p-2">
                <div class="col-auto"><button class="btn btn-success btn-action" data-form="estimation<?=$estimation->getId()?>Edit">Редактировать</button></div>
                <div class="col-auto form-alert"></div>
                <div class="col-auto">
                    <button class="btn btn-success btn-action" data-form="estimation<?=$estimation->getId()?>Apply">Принять</button>
                    <button class="btn btn-danger btn-action" data-form="estimation<?=$estimation->getId()?>Delete">Удалить</button>
                </div>
            </div>
            <div class="d-flex gap-1 p-2">
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEstimation<?=$estimation->getId()?>Content" aria-expanded="false" aria-controls="collapseEstimation<?=$estimation->getId()?>Content">
                    Оценка.Описание
                </button>
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEstimation<?=$estimation->getId()?>Reasoning" aria-expanded="false" aria-controls="collapseEstimation<?=$estimation->getId()?>Reasoning">
                    Оценка.Рассуждение
                </button>
            </div>
            <div class="collapse content-block" id="collapseEstimation<?=$estimation->getId()?>Content">
                <div class="card card-body">
                    <div class="content"><?=preg_replace("/<style.*?<\/style>/ius", "", $estimation->getUfContent())?></div>
                    <div class="d-flex gap-1 p-2">
                        <button class="btn btn-success btn-replace" data-estimation="<?=$estimation->getId()?>">Заменить</button>
                    </div>
                </div>
            </div>
            <div class="collapse content-block" id="collapseEstimation<?=$estimation->getId()?>Reasoning">
                <div class="card card-body">
                    <div class="content"><?=preg_replace("/<style.*?<\/style>/ius", "", $estimation->getUfReasoning())?></div>
                    <div class="d-flex gap-1 p-2">
                        <button class="btn btn-success btn-replace" data-estimation="<?=$estimation->getId()?>">Заменить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
</div>
<script>
    $(document).ready(function () {

        const workspace = new Workspace('.card-estimations-block');
        workspace.init();

        $(".btn-replace").click(function() {

            var id = $(this).data('estimation');
            var content = $(this).parents('.content-block').find('.content').html();
            $('#summernote' + id).summernote('code', content);
        });

        $(".form-estimation-edit").each(function() {

            this.successResult = function(data) {
                alert(data);
            };
        });
    });
</script>
<?php $APPLICATION->IncludeComponent(
    "bitrix:main.pagenavigation",
    "",
    array(
        "NAV_OBJECT" => $nav,
        "SEF_MODE" => "N",
    ),
    false
); ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>