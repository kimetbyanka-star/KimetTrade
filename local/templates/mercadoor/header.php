<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/jquery/jquery-3.7.1.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/boorstrap/css/bootstrap.min.css");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/boorstrap/js/bootstrap.min.js");
Asset::getInstance()->addJs("https://unpkg.com/@popperjs/core@2.0.0-rc.1");
?>
<!DOCTYPE html>
<html lang="ru" dir="ltr">
<head>
	<title><?$APPLICATION->ShowTitle()?></title>
    <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
	<link rel="shortcut icon" type="image/x-icon" href="/favicon.ico" />
	<?php $APPLICATION->ShowHead(); ?>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=105676545', 'ym');

        ym(105676545, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/105676545" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</head>
<body>
    <div clas="panel"><?$APPLICATION->ShowPanel();?></div>
    <div class="container">
        <header class="row">
            <nav class="col navbar navbar-expand-lg navbar-fixed-top navbar-absolute navbar-light">
                <a class="navbar-brand" href="<?=SITE_DIR?>"><img width="200" src="<?=SITE_TEMPLATE_PATH?>/images/logo.svg" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" data-bs-theme="blue" id="navbarSupportedContent">
                    <?$APPLICATION->IncludeComponent("bitrix:menu", "top", Array(
                            "ALLOW_MULTI_SELECT" => "N",
                            "CHILD_MENU_TYPE" => "left",
                            "DELAY" => "N",
                            "MAX_LEVEL" => "2",
                            "MENU_CACHE_GET_VARS" => array(
                                0 => "",
                            ),
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "ROOT_MENU_TYPE" => "top",
                            "USE_EXT" => "N"
                        ),
                        false
                    );?>
                </div>
            </nav>
            <?php if($USER->IsAuthorized()) {

                $personalPhoto = false;
                $personalPhotoId = $USER->GetParam("PERSONAL_PHOTO");
                if($personalPhotoId) $personalPhoto = \CFile::GetPath($personalPhotoId);
                else $personalPhoto = SITE_TEMPLATE_PATH."/images/no-avatar.png";
                ?>
                <div class="dropdown col-md-auto">
                    <button class="btn btn-sm btn-secondary dropdown-toggle avatar" type="button" id="dropdownAuthButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?=$personalPhoto?>" width="20" height="20" />
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownAuthButton">
                        <li><a class="dropdown-item" href="/profile/edit/">Профиль</a></li>
                        <li><a class="dropdown-item" href="/?logout=yes&<?=bitrix_sessid_get()?>">Выход</a></li>
                    </ul>
                </div>
            <?php } else { ?>
            <div class="dropdown col-md-auto">
                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownAuthButton" data-bs-toggle="dropdown" aria-expanded="false">Вход</button>
                <div class="dropdown-menu" aria-labelledby="dropdownAuthButton">
                    <div class="description">Вы можете войти через один из сервисов:</div>
                    <div id="auth-id-block" style="min-width: 200px; overflow: hidden;"></div>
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
        </header>
        <div class="content">
            <!--<table class="table">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">First</th>
                    <th scope="col">Last</th>
                    <th scope="col">Handle</th>
                </tr>
                </thead>
                <tbody class="table-group-divider">
                <tr>
                    <th scope="row">1</th>
                    <td>Mark</td>
                    <td>Otto</td>
                    <td>@mdo</td>
                </tr>
                <tr>
                    <th scope="row">2</th>
                    <td>Jacob</td>
                    <td>Thornton</td>
                    <td>@fat</td>
                </tr>
                <tr>
                    <th scope="row">3</th>
                    <td>John</td>
                    <td>Doe</td>
                    <td>@social</td>
                </tr>
                </tbody>
            </table>-->