<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

function getRateType($rate)
{

    $rateTypes = [
            -10 => [
                    'title' => 'Крайне нег.',
                    'class' => 'badge p-2 bg-danger'
            ],
            -5 => [
                    'title' => 'Негативный',
                    'class' => 'badge p-2 bg-warning text-dark'
            ],
            -3 => [
                    'title' => 'Умеренно нег.',
                    'class' => 'badge p-2 bg-small-negative text-dark',
            ],
            0 => [
                    'title' => 'Нейтральный',
                    'class' => 'badge p-2 bg-secondary'
            ],
            2 => [
                    'title' => 'Умеренно поз.',
                    'class' => 'badge p-2 bg-small-positive text-dark'
            ],
            5 => [
                    'title' => 'Позитивный',
                    'class' => 'badge p-2 bg-positive'
            ],
            7 => [
                    'title' => 'Крайне поз.',
                    'class' => 'badge p-2 bg-success'
            ]
    ];

    $resultType = [];
    foreach ($rateTypes as $keyType => $rateType) {

        if ($rate >= $keyType) $resultType = $rateType;
        else break;
    }

    $resultType["value"] = $rate;

    return $resultType;
}

?>
<div class="row review" id="<?echo $this->GetEditAreaId($arResult['ID'])?>">
    <div class="col-12 col-md-6 col-lg-8">
        <?if($arParams["DISPLAY_DATE"]!="N" && $arResult["DISPLAY_ACTIVE_FROM"]):?>
            <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1"><i class="fa fa-calendar-o"></i> <?echo $arResult["DISPLAY_ACTIVE_FROM"]?></span>
        <?endif?>
        <?php if($arResult["PROPERTIES"]["DATE_FROM_ANALYZE"]["VALUE"] && $arResult["PROPERTIES"]["DATE_TO_ANALYZE"]["VALUE"]) { ?>
            <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Обзор новостей за <?=$arResult["PROPERTIES"]["DATE_FROM_ANALYZE"]["VALUE"]?> - <?=$arResult["PROPERTIES"]["DATE_TO_ANALYZE"]["VALUE"]?></span>
        <?php } ?>
        <a href="#block-comments-anchor" class="bg-light text-decoration-none d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Комментариев: <span class="count" data-block="comments-count">0</span></a>
        <?php if($arResult["JSON_DATA"]) { ?>
            <a href="#ticker-rates-block" class="bg-light text-decoration-none d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Изменения индексов: <?=count($arResult["JSON_DATA"])?></a>
        <?php } ?>
        <?php if($arResult["NEWS"]) { ?>
            <a href="#ticker-news-block" class="bg-light text-decoration-none d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Новостей: <?=count($arResult["NEWS"])?></a>
        <?php } ?>

        <div class="mt-2">
            <?echo $arResult["DETAIL_TEXT"];?>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <?php if($arResult["PREVIEW_TEXT"]) { ?>
        <div class="border border-1 rounded rounded-1 p-3">
            <h6>Краткий итог</h6>
            <div class="review-preview-content text-secondary"><?=$arResult["PREVIEW_TEXT"]?></div>
        </div>
        <?php } ?>
        <div class="mt-3">
            <div class="adv-yandex">
                <!-- Yandex.RTB R-A-20292804-1 -->
                <div id="yandex_rtb_R-A-20292804-1"></div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.Context.AdvManager.render({
                            "blockId": "R-A-20292804-1",
                            "renderTo": "yandex_rtb_R-A-20292804-1"
                        })
                    })
                </script>
            </div>
        </div>
        <?php if($arResult["JSON_DATA"]) { ?>
            <a name="ticker-rates-block"></a>
            <div class="border border-1 rounded rounded-1 p-3 mt-3">
                <h6 class="mb-4">Изменение индекса информационного фона за период</h6>
                <div class="ticker-rates-block">
                    <?php foreach ($arResult["JSON_DATA"] as $dataItem) {

                        $ticker = $arResult["TICKERS"][$dataItem["TICKER"]];
                        if($ticker) {

                            $startValue = getRateType($dataItem["START_RATE"]["VALUE"]);
                            $finishValue = getRateType($dataItem["FINISH_RATE"]["VALUE"]);
                        ?>
                        <div class="ticker-rates-item mb-4">
                            <div class="me-2"><a class="btn btn-sm btn-outline-secondary" href="/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getName()?></a></div>
                            <div class="d-flex align-items-center">
                                <div class="me-2 mt-2 p-2 bg-light rounded rounded-2">
                                    <div class="date mb-1 text-center"><?=$dataItem["START_RATE"]["DATE"]?></div>
                                    <div class="value <?=$startValue["class"]?>"><?=$startValue["title"]?></div>
                                </div>
                                <div class="me-2 fs-1">&rarr;</div>
                                <div class="mt-2 p-2 bg-light rounded rounded-2">
                                    <div class="date mb-1 text-center"><?=$dataItem["FINISH_RATE"]["DATE"]?></div>
                                    <div class="value <?=$finishValue["class"]?>"><?=$finishValue["title"]?></div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        <?php if($arResult["NEWS"]) { ?>
        <a name="ticker-news-block"></a>
        <div class="border border-1 rounded rounded-1 p-3 mt-3">
            <h6 class="mb-4">Новости за период</h6>
            <div class="ticker-news-block" style="max-height: 600px; overflow: auto"><?php
                foreach ($arResult["NEWS"] as $newsItem) {

                    $standartPreviewText = false;
                    $previewText = trim($newsItem->getPreviewText());
                    if(preg_match_all('/<ul>/iu', $previewText, $matches)) {

                        if(count($matches[0]) == 3) $standartPreviewText = true;
                    }

                    $ticker = $newsItem->getTicker()?->getElementList()[0];

                    ?>
                    <div class="ticker-news-item">
                        <div class="d-flex align-items-center">
                            <div class="me-2"><a class="btn btn-sm btn-outline-secondary" href="/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getName()?></a></div>
                            <div><div class="ticker-news-date"><?=$newsItem->getActiveFrom()->format("d.m.Y H:i")?>, <strong><?=$newsItem->getContentPlatform()->getSection()->getName()?></strong></div></div>
                        </div>
                        <div class="d-flex mt-3">
                            <div class="ticker-news-title"><a href="<?=$newsItem->getUrl()->getValue()?>" target="_blank"><?=$newsItem->getName()?></a></div>
                        </div>
                        <div class="d-flex mt-3">
                                    <?php if($arResult["ESTIMATION_NEWS_RATES"][$newsItem->getId()]) {

                                        $rate = round(array_sum($arResult["ESTIMATION_NEWS_RATES"][$newsItem->getId()]) / count($arResult["ESTIMATION_NEWS_RATES"][$newsItem->getId()]), 2);
                                        $power = round(array_sum($arResult["ESTIMATION_NEWS_POWERS"][$newsItem->getId()]) / count($arResult["ESTIMATION_NEWS_POWERS"][$newsItem->getId()]), 2);

                                        ?>
                                            <div class="badge me-2 p-2 <?=($rate > 0 ? "bg-success" : "bg-danger")?>"><i class="bi bi-bar-chart-line"></i>&nbsp;<?=sprintf("%+.1f", $rate)?></div>
                                            <div class="badge me-2 p-2 bg-secondary"><i class="bi bi-fuel-pump"></i>&nbsp;<?=sprintf("%.1f", abs($power))?></div>
                                    <?php } ?>
                                    <div><a  data-bs-toggle="collapse" href="#collapseNews<?=$newsItem->getId()?>" role="button" aria-expanded="false" aria-controls="collapseNews<?=$newsItem->getId()?>" class="btn btn-sm btn-outline-secondary">Подробнее</a></div>
                        </div>
                        <div class="ticker-news-preview<?=($standartPreviewText ? ' ticker-news-preview-normal' : '')?> collapse" id="collapseNews<?=$newsItem->getId()?>"><?=$previewText?></div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<?=\Kimet\Trade\Helpers\System\StructuredData::article('NewsArticle', [
    'title' => $arResult["NAME"],
    'description' => \Kimet\Trade\Helpers\System\StructuredData::text($arResult["PREVIEW_TEXT"] ?: $arResult["DETAIL_TEXT"]),
    'published' => \Kimet\Trade\Helpers\System\StructuredData::iso($arResult["ACTIVE_FROM"] ?: $arResult["DATE_CREATE"]),
    'modified' => \Kimet\Trade\Helpers\System\StructuredData::iso($arResult["TIMESTAMP_X"]),
])?>
