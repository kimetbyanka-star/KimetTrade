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
$this->addExternalJs(SITE_TEMPLATE_PATH . '/js/ideas/status.js');


?>
<?php
$ownerId = (int)$arResult["PROPERTIES"]["OWNER"]["VALUE"];
$owner = $arResult["OWNER_USER"];
$interval = new \Kimet\Trade\Helpers\System\DateInterval(new \Bitrix\Main\Type\DateTime($arResult["TIMESTAMP_X"]), new \Bitrix\Main\Type\DateTime());
?>
<article class="idea-card idea-card-detail" id="<?=$this->GetEditAreaId($arResult['ID'])?>">
    <div class="idea-body">
        <div class="idea-status-row" data-idea-status="<?=(int)$arResult["ID"]?>">
            <span class="idea-status<?= empty($arResult["PROPERTIES"]["STATUS"]["VALUE"]) ? ' d-none' : '' ?>" data-idea-status-label="<?=(int)$arResult["ID"]?>"><?=htmlspecialcharsbx((string)$arResult["PROPERTIES"]["STATUS"]["VALUE"])?></span>
        </div>
        <div class="idea-meta">
            <?php if($owner && ($photo = \Kimet\Trade\Helpers\System\User::getPhotoFromUserArray($owner, 100, 100))) { ?><img class="idea-avatar" src="<?=$photo->getSrc()?>" alt=""><?php } ?>
            <?php if($owner) { ?><a href="/blog/user/<?=$ownerId?>/"><?=htmlspecialcharsbx(\Kimet\Trade\Helpers\System\User::getNameFromUserArray($owner))?></a><?php } ?>
            <span><?=$interval->show()?></span>
        </div>
        <div class="idea-text"><?=$arResult["DETAIL_TEXT"] ?: $arResult["PREVIEW_TEXT"]?></div>
        <div class="idea-actions">
        <button type="button" class="idea-vote" data-idea-vote="<?=(int)$arResult['ID']?>" aria-pressed="false" title="Поддержать идею">
            <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i><span class="idea-vote-count">…</span>
        </button>
            <a href="#block-comments-anchor">Обсудить</a>
        </div>
    </div>
</article>
<?=\Kimet\Trade\Helpers\System\StructuredData::article('DiscussionForumPosting', [
    'title' => $arResult["NAME"],
    'description' => \Kimet\Trade\Helpers\System\StructuredData::text($arResult["DETAIL_TEXT"] ?: $arResult["PREVIEW_TEXT"]),
    'published' => \Kimet\Trade\Helpers\System\StructuredData::iso($arResult["DATE_CREATE"] ?: $arResult["TIMESTAMP_X"]),
    'modified' => \Kimet\Trade\Helpers\System\StructuredData::iso($arResult["TIMESTAMP_X"]),
    'author' => !empty($owner) ? \Kimet\Trade\Helpers\System\User::getNameFromUserArray($owner) : null,
])?>
