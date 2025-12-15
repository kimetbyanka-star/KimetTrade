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
	<link rel="shortcut icon" type="image/x-icon" href="<?=SITE_TEMPLATE_PATH?>/favicon.ico" />
	<?php $APPLICATION->ShowHead(); ?>
</head>
<body>
    <div clas="panel"><?$APPLICATION->ShowPanel();?></div>
    <div class="container">
        <header>
            <nav class="navbar navbar-expand-lg navbar-fixed-top navbar-absolute navbar-light justify-content-end">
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