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
	<div class="mb-2 p-2 ps-4 pe-4 idea-item rounded rounded-2<?=($cnt++ % 2 == 0 ? " bg-light" : "")?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <div class="d-flex align-items-center mb-2 mt-2">
            <div class="d-flex align-items-center idea-item-author">
                <?php
                $userObject = $arResult["USERS"][$arItem["PROPERTIES"]["OWNER"]["VALUE"]];
                $photoSrc = null;
                $nameAuthor = null;

                if($userObject) {

                    if ($userObject["BLOG_AVATAR"]) {

                        $photoSrc = \CFile::ResizeImageGet(
                                $userObject["BLOG_AVATAR"],
                                ["width" => 100, "height" => 100],
                                BX_RESIZE_IMAGE_PROPORTIONAL,
                                true
                        )["src"];

                    } else if ($userObject["PERSONAL_PHOTO"]) {

                        $photoSrc = \CFile::ResizeImageGet(
                                $userObject["PERSONAL_PHOTO"],
                                ["width" => 100, "height" => 100],
                                BX_RESIZE_IMAGE_PROPORTIONAL,
                                true
                        )["src"];
                    }

                    $nameAuthor = $userObject["BLOG_ALIAS"];
                    if (!$nameAuthor) $nameAuthor = trim($userObject["NAME"] . " " . $userObject["LAST_NAME"]);
                    if (!$nameAuthor) $nameAuthor = $userObject["LOGIN"];
                }
                ?>
                <?php if($photoSrc) { ?>
                <div class="idea-author-avatar">
                    <a href="/blog/user/<?=$userObject["ID"]?>/"><img src="<?=$photoSrc?>" alt="<?=$nameAuthor?>"></a>
                </div>
                <?php } ?>
                <div class="idea-author-name">
                    <a href="/blog/user/<?=$userObject["ID"]?>/"><?=$nameAuthor?></a>
                </div>
            </div>
            <?php
            $currentTime = new \Bitrix\Main\Type\DateTime();
            $interval = new \Kimet\Trade\Helpers\System\DateInterval(new \Bitrix\Main\Type\DateTime($arItem["TIMESTAMP_X"]), $currentTime);
            ?>
            <div  class="idea-item-interval me-2"><?=$interval->show()?></div>
            <div class="idea-item-other"> | <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>#block-comments-anchor" class="text-decoration-none ps-1">Комментарии: <?=intval($arResult["COMMENTS"][$arItem["ID"]])?></a></div>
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
