<?

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Регистрация застройщика");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");

$id = intval($_REQUEST["utm_content"]);

if($id > 0) {

    $email = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
            "select" => ["ID"],
            "filter" => [
                    "ID" => $id,
            ]
    ])->fetchObject();

    if ($email) {

        $currentTime = new \Bitrix\Main\Type\DateTime();
        $email->setClicked(2063);
        $email->setClickedDatetime($currentTime);
        $email->save();
    }
}

?>
<?php if($USER->IsAuthorized()) {

    $developer = null;
    $code = trim($_REQUEST["code"]);

    if(!empty($code)) {

        $developer = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
            'select' => ['ID', 'ATTACH_CODE', 'OWNER'],
            'filter' => ['ACTIVE' => 'Y', 'ATTACH_CODE.VALUE' => $code]
        ])->fetchObject();
    }

    if($developer) {

        if($developer->getOwner()->getValue() > 0)  ShowError("Застройщик уже привязан");
        else {

            $developer->setOwner($USER->GetID());
            $developer->save();

            $newGroupID = Application::getEnvConfigParam('groups.realty.developer');
            $arGroups = \CUser::GetUserGroup($USER->GetID());
            if (!in_array($newGroupID, $arGroups)) {

                $arGroups[] = $newGroupID;
                \CUser::SetUserGroup($USER->GetID(), $arGroups);
            }

            LocalRedirect('/profile/realty/');
            die();
        }
    } else {

        ShowError("Застройщик не найден");
    }

} else { ?>
<div class="row">
    <div class="col-md-6 col-xl-4 mb-4">
        <div class="description mb-4">Для того чтобы продолжить, авторизуйтесь через один из сервисов:</div>
        <div id="auth-id-block" class="mb-2" style="min-width: 200px; overflow: hidden;"></div>
        <div id="auth-vk-id-block" style="min-width: 200px;">
            <script nonce="csp_nonce" src="https://unpkg.com/@vkid/sdk@<3.0.0/dist-sdk/umd/index.js"></script>
            <script nonce="csp_nonce" type="text/javascript">
                if ('VKIDSDK' in window) {
                    const VKID = window.VKIDSDK;
                    const container = document.currentScript.parentElement;

                    $.get('https://mercadoor.ru/tools/oauth/verifier.php', function(data) {

                        VKID.Config.init({
                            app: 54408650,
                            codeVerifier: data.code,
                            redirectUrl: 'https://mercadoor.ru/tools/oauth/vkontakte.php',
                            responseMode: VKID.ConfigResponseMode.Callback,
                            source: VKID.ConfigSource.LOWCODE,
                            mode: VKID.ConfigAuthMode.InNewTab,
                            scope: ''
                        });

                        const oneTap = new VKID.OneTap();

                        oneTap.render({
                            container: container,
                            showAlternativeLogin: false,
                            styles: {
                                borderRadius: 4,
                                height: 36
                            }
                        })
                            .on(VKID.WidgetEvents.ERROR, vkidOnError)
                            .on(VKID.OneTapInternalEvents.LOGIN_SUCCESS, function (payload) {

                                $.ajax({
                                    type: "POST",
                                    url: 'https://mercadoor.ru/tools/oauth/vkontakte.php',
                                    data: payload,
                                    success: function (data) {
                                        if(data.error != true) location.reload();
                                    }
                                });
                            });

                        function vkidOnError(error) { }
                    });
                }
            </script>
        </div>
    </div>
</div>
<?php } ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>