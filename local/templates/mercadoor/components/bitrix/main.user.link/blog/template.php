<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/** @var CBitrixComponentTemplate $this */
/** @var array $arParams */
/** @var array $arResult */

use Bitrix\Main\UI;

if (!empty($arResult["FatalError"]))
{
	?><span class="alert alert-danger"><?=$arResult["FatalError"]?></span><?
}
else
{
	$anchor_id = $this->randString(8);

    $tooltipUserId = (
        $arResult["User"]["DETAIL_URL"] <> ''
        && $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
        && (
            !array_key_exists("USE_TOOLTIP", $arResult)
            || $arResult["USE_TOOLTIP"]
        )
            ? $arResult["User"]["ID"]
            : ''
    );
    ?>
    <div class="bx-user d-flex align-items-center">
    <?php
    if ($arParams["USE_THUMBNAIL_LIST"] == "Y")
    {
                ?><div class="bx-user-info-thumbnail"><?
        if (!empty($arResult["User"]["HREF"]))
        {
            ?><a href="<?=$arResult["User"]["HREF"]?>"<?=(isset($arParams["SEO_USER"]) && $arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?></a><?
        }
        elseif ($arResult["User"]["DETAIL_URL"] <> '')
        {
            ?><a href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=(isset($arParams["SEO_USER"]) && $arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?></a><?
        }
        else
        {
            ?><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?><?
        }
        ?></div><?
    }

    if (!empty($arResult["User"]["HREF"]))
    {
        ?><div class="bx-user-info-name"><a href="<?=$arResult["User"]["HREF"]?>"<?=(isset($arParams["SEO_USER"]) && $arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["NAME_FORMATTED"]?></a></div><?
    }
    elseif ($arResult["User"]["DETAIL_URL"] <> '')
    {
        ?><div class="bx-user-info-name"><a href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=(isset($arParams["SEO_USER"]) && $arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["NAME_FORMATTED"]?></a></div><?
    }
    else
    {
        ?><div class="bx-user-info-name"><?=$arResult["User"]["NAME_FORMATTED"]?></div><?
    }
    ?></div><?php
}
