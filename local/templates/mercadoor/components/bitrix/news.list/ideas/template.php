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
$this->addExternalCss(SITE_TEMPLATE_PATH . '/css/ideas.css');
$this->addExternalJs(SITE_TEMPLATE_PATH . '/js/ideas/votes.js');


?>
<div class="bx-newslist">
<?if($arParams["DISPLAY_TOP_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?><br />
<?endif;?>
<div class="idea-list">
<?foreach($arResult["ITEMS"] as $arItem):
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    $userObject = $arResult["USERS"][$arItem["PROPERTIES"]["OWNER"]["VALUE"]] ?? null;
    $interval = new \Kimet\Trade\Helpers\System\DateInterval(new \Bitrix\Main\Type\DateTime($arItem["TIMESTAMP_X"]), new \Bitrix\Main\Type\DateTime());
    ?>
    <article class="idea-card" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <button type="button" class="idea-vote" data-idea-vote="<?=(int)$arItem['ID']?>" aria-pressed="false" title="Поддержать идею">
            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i><span class="idea-vote-count">…</span>
        </button>
        <div class="idea-body">
            <span class="idea-status<?= empty($arItem["PROPERTIES"]["STATUS"]["VALUE"]) ? ' d-none' : '' ?>" data-idea-status-label="<?=(int)$arItem["ID"]?>"><?=htmlspecialcharsbx((string)$arItem["PROPERTIES"]["STATUS"]["VALUE"])?></span>
            <h3 class="idea-title"><a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a></h3>
            <?if($arItem["PREVIEW_TEXT"]):?><div class="idea-text"><?=$arItem["PREVIEW_TEXT"]?></div><?endif;?>
            <div class="idea-meta">
                <?if($userObject && ($photo = \Kimet\Trade\Helpers\System\User::getPhotoFromUserArray($userObject, 100, 100))):?><img class="idea-avatar" src="<?=$photo->getSrc()?>" alt=""><?endif;?>
                <?if($userObject):?><a href="/blog/user/<?=(int)$userObject["ID"]?>/"><?=htmlspecialcharsbx(\Kimet\Trade\Helpers\System\User::getNameFromUserArray($userObject))?></a><?endif;?>
                <span><?=$interval->show()?></span>
                <a href="<?=$arItem["DETAIL_PAGE_URL"]?>#block-comments-anchor"><i class="bi bi-chat" aria-hidden="true"></i> <?=(int)($arResult["COMMENTS"][$arItem["ID"]] ?? 0)?></a>
            </div>
        </div>
    </article>
<?endforeach;?>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>
</div>
