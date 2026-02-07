<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Редактирование профиля");

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/rcrop/dist/rcrop.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/rcrop/dist/rcrop.min.css");
Asset::getInstance()->addJs("/profile/edit/workspace.js");

$permission = \Kimet\Trade\Permissions::get("viewOwnProfile");

?>
<?php if($permission->access()) {

    $photo = \Kimet\Trade\Helpers\System\User::getPersonalPhoto(0, 150, 150);
    ?>
<div class="workspace-profile-edit">
    <label id="avatarImageLabel" for="avatarImageInput"<?=($photo ? " style=\"background: url('" . $photo->getSrc() . "') center center no-repeat;\""  : "")?>
           class="block-file-upload<?=($photo ? " active" : "")?> cursor-pointer d-flex align-items-center justify-content-center p-2 rounded-circle">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
             class="icon">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
        </svg>
    </label>
    <input id="avatarImageInput" type="file" accept="image/*" class="d-none" />

    <?$APPLICATION->IncludeComponent("bitrix:main.profile","core",Array(
            "USER_PROPERTY_NAME" => "",
            "SET_TITLE" => "Y",
            "AJAX_MODE" => "N",
            "USER_PROPERTY" => Array(),
            "SEND_INFO" => "Y",
            "CHECK_RIGHTS" => "N",
            "AJAX_OPTION_JUMP" => "N",
            "AJAX_OPTION_STYLE" => "Y",
            "AJAX_OPTION_HISTORY" => "N"
        )
    );?>

    <div class="modal fade" id="avatarImageCropModal" tabindex="-1" aria-labelledby="avatarImageCropModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <img id="avatarImageCrop" src="" alt="Изображение для обрезки" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="button" id="avatarImageCropApplyBtn" class="btn btn-primary">Загрузить</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--<h2>Привязка Telegram-бота</h2>-->
<style>
    .modal#avatarImageCropModal {
        z-index: -1;
        display: flex !important;
        justify-content: center;
        align-items: center;
    }
    .modal.show#avatarImageCropModal {
        z-index: 1060;
    }
    #avatarImageCropModal .modal-dialog {
        max-width: 100%;
        width: auto !important;
        display: inline-block;
        margin: auto;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        const workspace = new WorkspaceProfileEdit('.workspace-profile-edit');
        workspace.init();
    });
</script>
<?php } else $permission->error(); ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>