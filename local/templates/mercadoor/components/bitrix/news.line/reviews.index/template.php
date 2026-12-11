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
?>
<div class="news-line-index">
	<?foreach($arResult["ITEMS"] as $arItem):

        if($arItem["IBLOCK_SECTION_ID"] == 5199) {
        ?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
		?>
		<article class="news-line-item review-week" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <header class="review-week-head">
                <?php if($arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"] && $arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]) { ?>
                <div class="review-meta"><span class="review-chip">Обзор за неделю</span><span><?=$arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"]?> - <?=$arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]?></span></div>
                <?php } ?>
                <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="review-title"><?=$arItem["NAME"]?></a>
            </header>
            <div class="review-week-body">
                <div class="news-item-text"><?=($arItem["PREVIEW_TEXT"] ?: $arItem["DETAIL_TEXT"])?></div>
                <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="btn btn-sm review-btn mt-3">Подробнее</a>
            </div>
        </article>
        <?php break; } ?>
	<?endforeach;?>
    <div class="row g-3 mt-1 mb-1">
    <?
    $cnt = 0;
    foreach($arResult["ITEMS"] as $arItem):

        if($arItem["IBLOCK_SECTION_ID"] != 5199) {
        ?>
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        ?>
        <div class="col-12 col-md-4 news-line-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <article class="review-day position-relative h-100">
                <?php if($arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"] && $arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]) { ?>
                    <div class="review-meta"><span class="review-chip">Обзор за день</span><span><?=$arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"]?></span></div>
                <?php } ?>
                <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="review-title stretched-link"><?=$arItem["NAME"]?></a>
            </article>
        </div>
        <?php
            if($cnt >= 2) break;
            $cnt++;
        } ?>
    <?endforeach;?>
    </div>
</div>
