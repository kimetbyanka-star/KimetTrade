<?php

use Bitrix\Main\Web\Json;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 */
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();
?>

<div class="bx-auth-profile">

<form method="post" name="form1" action="<?=$arResult["FORM_TARGET"]?>" enctype="multipart/form-data">
<?=$arResult["BX_SESSION_CHECK"]?>
<input type="hidden" name="lang" value="<?=LANG?>" />
<input type="hidden" name="ID" value=<?=$arResult["ID"]?> />
<div class="row mb-3">
    <div class="col-sm-2"></div>
    <div class="col-sm-4">
        <? if (!empty($arResult["strProfileError"])) { ?>
            <div class="alert alert-danger"><?=$arResult["strProfileError"]?></div>
        <?php } ?>
        <? if (isset($arResult['DATA_SAVED']) && $arResult['DATA_SAVED'] == 'Y') { ?>
            <div class="alert alert-success"><?=GetMessage('PROFILE_DATA_SAVED')?></div>
        <?php } ?>
    </div>
</div>
<div class="row mb-3">
    <label for="blogName" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('blog_ALIAS')?></label>
    <div class="col col-md-4"><input type="text" class="form-control" id="blogName" name="blog_ALIAS" maxlength="50" value="<?=$arResult["arBlogUser"]["ALIAS"]?>" /></div>
</div>
<div class="row mb-3">
    <label for="userName" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('NAME')?></label>
    <div class="col col-md-4"><input type="text" class="form-control" id="userName" name="NAME" maxlength="50" value="<?=$arResult["arUser"]["NAME"]?>" /></div>
</div>
<div class="row mb-3">
    <label for="userLastName" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('LAST_NAME')?></label>
    <div class="col col-md-4"><input type="text" class="form-control" id="userLastName" name="LAST_NAME" maxlength="50" value="<?=$arResult["arUser"]["LAST_NAME"]?>" /></div>
</div>
<div class="row mb-3">
    <label for="userSecondName" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('SECOND_NAME')?></label>
    <div class="col col-md-4"><input type="text" class="form-control" id="userSecondName" name="SECOND_NAME" maxlength="50" value="<?=$arResult["arUser"]["SECOND_NAME"]?>" /></div>
</div>
<div class="row mb-3">
    <label for="userEmail" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('EMAIL')?><?if($arResult["EMAIL_REQUIRED"]):?><span class="starrequired">*</span><?endif?></label>
    <div class="col col-md-4"><input type="text" class="form-control" id="userEmail" name="EMAIL" maxlength="50" value="<? echo $arResult["arUser"]["EMAIL"]?>" /></div>
</div>
<div class="row mb-3">
    <label for="userGender" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage('USER_GENDER')?></label>
    <div class="col col-md-4"><select name="PERSONAL_GENDER" class="form-control" id="userGender" >
        <option value=""><?=GetMessage("USER_DONT_KNOW")?></option>
        <option value="M"<?=$arResult["arUser"]["PERSONAL_GENDER"] == "M" ? " SELECTED=\"SELECTED\"" : ""?>><?=GetMessage("USER_MALE")?></option>
        <option value="F"<?=$arResult["arUser"]["PERSONAL_GENDER"] == "F" ? " SELECTED=\"SELECTED\"" : ""?>><?=GetMessage("USER_FEMALE")?></option>
    </select></div>
</div>
<div class="row mb-3">
    <label for="userBirthday" class="col-3 col-md-2 col-form-label text-end"><?=GetMessage("USER_BIRTHDAY_DT")?> (<?=$arResult["DATE_FORMAT"]?>):</label>
    <div class="col col-md-4"><?
    $APPLICATION->IncludeComponent(
        'bitrix:main.calendar',
        'bootstrap',
        array(
            'SHOW_INPUT' => 'Y',
            'FORM_NAME' => 'form1',
            'INPUT_NAME' => 'PERSONAL_BIRTHDAY',
            'INPUT_VALUE' => $arResult["arUser"]["PERSONAL_BIRTHDAY"],
            'SHOW_TIME' => 'N'
        ),
        null,
        array('HIDE_ICONS' => 'Y')
    );
    ?></div>
</div>
<div class="row mb-3">
    <div class="col-3 col-md-2"></div>
    <div class="col col-md-4"><input type="submit" class="btn btn-primary" name="save" value="<?=(($arResult["ID"]>0) ? GetMessage("MAIN_SAVE") : GetMessage("MAIN_ADD"))?>"></div>
</div>
</form>
</div>
