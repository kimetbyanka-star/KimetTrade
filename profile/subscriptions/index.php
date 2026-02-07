<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Подписки");

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs("/profile/subscriptions/workspace.js");

$permission = \Kimet\Trade\Permissions::get("subscribe");

?>
<?php if($permission->access()) {

    $uuid = false;
    $currentUser = \Bitrix\Main\Engine\CurrentUser::get();

    $arFilter = ["ID" => $currentUser->getId()];
    $arParams["SELECT"] = array("ID", "UF_TELEGRAM_UUID");
    $existUser = \CUser::GetList($by = "ID", $desc = "ASC", $arFilter, $arParams);
    if ($arUser = $existUser->Fetch()) $uuid = $arUser["UF_TELEGRAM_UUID"];
    ?>
<div class="workspace-profile-subscribe">
    <p>С помощью Telegram-подписки вы можете подписаться на изменения индикаторов, продуктовых корзин и блогов.</p>
    <?php if(empty($uuid)) { ?>
    <form id="tokenGenerateForm" action="/profile/subscriptions/ajax/token.php" method="post">
        <input type="hidden" name="action" value="generate">
        <?php } ?>
    <div class="row mb-3">
        <label for="token" class="col-3 col-md-2 col-form-label text-end">Токен</label>
        <div class="col col-md-4">
            <input type="text" readonly class="form-control" id="token" name="token" maxlength="50" value="<?=$uuid ? $uuid : ""?>">
        </div>
        <?php if(empty($uuid)) { ?>
        <div class="col col-md-2">
            <input type="submit" class="btn btn-primary" name="generate" value="Генерировать">
        </div>
        <?php } ?>
    </div>
    <?php if(empty($uuid)) { ?></form><?php } ?>
    <ol>
        <li>Скопируйте сгенерированный токен.</li>
        <li>Перейдите в Telegram-бот <a href="https://t.me/MercadoorBot" target="_blank">@MercadoorBot</a>.</li>
        <li>Введите команду <strong>/attachUser</strong> и введите скопированный токен.</li>
        <li>Далее, заходя на любой биржевой инструмент, подписывайтесь на уведомления.</li>
    </ol>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        const workspace = new WorkspaceProfileSubscribe('.workspace-profile-subscribe');
        workspace.init();
    });
</script>
<?php } else $permission->error(); ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
