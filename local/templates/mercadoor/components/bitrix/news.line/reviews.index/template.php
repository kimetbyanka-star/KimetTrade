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
		<div class="news-line-item border-bottom border-1" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <?php if($arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"] && $arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]) { ?>
            <div class="mb-1">
                <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Обзор за неделю</span> <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1"><?=$arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"]?> - <?=$arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]?></span>
            </div>
            <?php } ?>
            <div class="mb-2"><a href="<?echo $arItem["DETAIL_PAGE_URL"]?>" class="news-item-subtitle fg-3"><?echo $arItem["NAME"]?></a></div>
            <p class="news-item-text"><?echo ($arItem["PREVIEW_TEXT"] ? $arItem["PREVIEW_TEXT"] : $arItem["DETAIL_TEXT"]) ?></p>
            <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>" class="btn btn-sm btn-outline-success mb-3">Подробнее</a>
        </div>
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
        <div class="col-12 col-md-4 ps-4 news-line-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <?php if($arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"] && $arItem["PROPERTY_DATE_TO_ANALYZE_VALUE"]) { ?>
                <div class="mb-1">
                    <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1">Обзор за день</span> <span class="bg-light d-inline-block ps-3 pe-3 pt-1 pb-1 rounded rounded-3 mb-1"><?=$arItem["PROPERTY_DATE_FROM_ANALYZE_VALUE"]?></span>
                </div>
            <?php } ?>
            <div class="mb-2"><a href="<?echo $arItem["DETAIL_PAGE_URL"]?>" class="news-item-subtitle fg-3"><?echo $arItem["NAME"]?></a></div>
        </div>
        <?php
            if($cnt >= 2) break;
            $cnt++;
        } ?>
    <?endforeach;?>
    </div>
</div>
