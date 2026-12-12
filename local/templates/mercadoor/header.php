<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/jquery/jquery-3.7.1.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/boorstrap/css/bootstrap.min.css");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/boorstrap/js/bootstrap.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/icons/font/bootstrap-icons.css");
Asset::getInstance()->addString('<link rel="stylesheet" type="text/css" href="/local/templates/mercadoor/assets/libs/fontawesome/css/brands.css">');
//Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/popper/popper.min.js");
Asset::getInstance()->addJs("https://unpkg.com/@popperjs/core@2.0.0-rc.1");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/pageactions.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/reactivevalue.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/ajax-component.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/charts-theme.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/css/charts.css");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/grid/grid.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/js/grid/grid.css");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/up-btn/up-btn.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/up-btn/up-btn.css");

Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/css/adaptive.css");

if (!empty($_GET['backurl'])) {

    $backUrl = $_GET['backurl'];
    LocalRedirect($backUrl);
}

?>
<!DOCTYPE html>
<html lang="ru" dir="ltr">
<head>
	<title><?$APPLICATION->ShowTitle()?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <?=\Kimet\Trade\Helpers\System\StructuredData::site()?>
    <link rel="canonical" href="https://<?=SITE_SERVER_NAME?><?=preg_replace("/\/nav\/page\-[0-9]+\//iu", "/", $APPLICATION->GetCurDir())?>" />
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

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-92KX62JCTD"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-92KX62JCTD');
    </script>
    <!-- Yandex.RTB -->
    <script>window.yaContextCb=window.yaContextCb||[]</script>
    <script src="https://yandex.ru/ads/system/context.js" async></script>
</head>
<body>
    <div class="panel"><?$APPLICATION->ShowPanel();?></div>
    <div class="border-bottom sticky-top bg-white mb-4">
        <header class="container row" style="margin: auto;">
            <nav class="col-9 col-md navbar navbar-expand-lg navbar-fixed-top navbar-light">
                <a class="navbar-brand" href="<?=SITE_DIR?>">
                    <img width="190" src="<?=SITE_TEMPLATE_PATH?>/images/logo.svg" alt="Меркадор. Умные инвестиции. Анализ рынков." />
                    <div class="slogan">Умные инвестиции</div>
                </a>
                <a href="https://t.me/Mercadoor" class="d-block link-dark text-decoration-none" target="_blank"><i class="fa-brands fa-telegram" style="font-style: normal; font-size: 28px"></i></a>
                <a href="https://max.ru/id760213133605_biz" class="d-block link-dark text-decoration-none ms-2 bg-dark rounded rounded-circle" style="line-height: 1vh; padding: 5px;" target="_blank"><img src="/local/templates/mercadoor/images/max_logo_white.svg" width="18" height="18" alt="Меркадор в Max" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end" data-bs-theme="blue" id="navbarSupportedContent">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Разделы</h5>
                        <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body justify-content-md-end">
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
                </div>
            </nav>
            <?php if($USER->IsAuthorized()) {

                $personalPhoto = false;
                $personalPhotoId = $USER->GetParam("PERSONAL_PHOTO");
                if($personalPhotoId) $personalPhoto = \CFile::GetPath($personalPhotoId);
                else $personalPhoto = SITE_TEMPLATE_PATH."/images/no-avatar.png";

                $permission = \Kimet\Trade\Permissions::get("realtyEdit");
                ?>
                <div class="d-flex justify-content-center align-items-center col-3 col-md-auto">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-secondary dropdown-toggle active avatar" type="button" id="dropdownAuthButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?=$personalPhoto?>" width="32" height="32" />
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownAuthButton">
                            <li><a class="dropdown-item" href="/profile/edit/">Мой профиль</a></li>
                            <?php if($permission->access()) { ?>
                                <li><a class="dropdown-item" href="/profile/realty/">Моя недвижимость</a></li>
                            <?php } ?>
                            <li><a class="dropdown-item" href="/profile/subscriptions/">Мои подписки</a></li>
                            <li><a class="dropdown-item" href="/?logout=yes&<?=bitrix_sessid_get()?>&backurl=<?=urlencode($APPLICATION->GetCurDir())?>">Выход</a></li>
                        </ul>
                    </div>
                </div>
            <?php } else if(!\CSite::InDir("/services/")) { ?>
                <div class="dropdown col-3 col-md-auto">
                    <button class="btn btn-sm btn-secondary dropdown-toggle dropdown-authorize" type="button" id="dropdownAuthButton" data-bs-toggle="dropdown" aria-expanded="false">Вход</button>
                    <div id="authDropdownBlock" class="dropdown-menu" aria-labelledby="dropdownAuthButton">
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
                    <div class="dropdown-overlay"></div>
                </div>
                <script typeof="text/javascript">
                    document.addEventListener('DOMContentLoaded', function() {

                        const dropdown = document.querySelector('.dropdown');
                        dropdown.addEventListener('show.bs.dropdown', function () {
                            dropdown.querySelector('.dropdown-overlay').classList.add('show');
                        });

                        // При закрытии
                        dropdown.addEventListener('hidden.bs.dropdown', function () {
                            dropdown.querySelector('.dropdown-overlay').classList.remove('show');
                        });
                    });
                </script>
            <?php } ?>
        </header>
    </div>
    <div class="container">
        <div class="content">
            <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "", Array(
                    "START_FROM" => "0",
                    "PATH" => "",
                    "SITE_ID" => "s1"
                )
            );?>
            <?php $APPLICATION->ShowProperty("h1"); ?>
            <?php if ($APPLICATION->GetDirProperty('right_menu') === 'Y' && $USER->IsAdmin()): ?>
            <div class="container"><div class="row"><div class="col-md-9">
            <?php endif; ?>