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
<div class="bx-newslist">
<?if($arParams["DISPLAY_TOP_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?><br />
<?endif;?>
<div class="tickers-list-block">
<?php
$cnt = 0;
foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
	<div class="mb-2 p-2 ps-4 pe-4 rounded rounded-2<?=($cnt++ % 2 == 0 ? " bg-light" : "")?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <div class="d-flex align-items-center mb-2 mt-2">
        <?if($arParams["DISPLAY_DATE"]!="N" && $arItem["DISPLAY_ACTIVE_FROM"]):?>
            <div class="bx-newslist-date me-2"><i class="fa fa-calendar-o"></i> <?echo $arItem["DISPLAY_ACTIVE_FROM"]?></div>
        <?endif?>
            <?php if($arItem["PROPERTIES"]["JSON_DATA"]["VALUE"]["TEXT"]) {
                $jsonData = json_decode(htmlspecialcharsBack($arItem["PROPERTIES"]["JSON_DATA"]["VALUE"]["TEXT"]), true);
                ?><div class="bx-newslist-other me-2"> | <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>#ticker-rates-block" class="text-decoration-none ps-1">Изменения индексов: <?=count($jsonData)?></a></div><?php } ?>
            <?php if($arItem["PROPERTIES"]["NEWS"]["VALUE"]) { ?><div class="bx-newslist-other me-2"> | <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>#ticker-news-block" class="text-decoration-none ps-1">Новостей: <?=count($arItem["PROPERTIES"]["NEWS"]["VALUE"])?></a></div><?php } ?>
            <div class="bx-newslist-other"> | <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>#block-comments-anchor" class="text-decoration-none ps-1">Комментарии: <?=intval($arResult["COMMENTS"][$arItem["ID"]])?></a></div>
        </div>
        <?if($arParams["DISPLAY_NAME"]!="N" && $arItem["NAME"]):?>
			<h3 class="bx-newslist-title">
				<?if(!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])):?>
					<a href="<?echo $arItem["DETAIL_PAGE_URL"]?>"><?echo $arItem["NAME"]?></a>
				<?else:?>
					<?echo $arItem["NAME"]?>
				<?endif;?>
			</h3>
		<?endif;?>
		<?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arItem["PREVIEW_TEXT"]):?>
			<div class="bx-newslist-content">
			<?echo $arItem["PREVIEW_TEXT"];?>
			</div>
		<?endif;?>
	</div>
<?endforeach;?>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>
</div>
