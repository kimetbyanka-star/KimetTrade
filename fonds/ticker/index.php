<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>
<?php

$code = trim($_REQUEST['code']);
$error404 = true;

if($code) {

    $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($ticker) {

        ?>
        <h1>Анализ акций &laquo;<?=$ticker->getName()?>&raquo;</h1>
        <div class="ticker-analysis">

            <div class="ticker-description">
                <?=$ticker->getPreviewText()?>
            </div>
        </div>
        <?php
        $error404 = false;
    }
}

if($error404) {

    CHTTP::SetStatus("404 Not Found");
    @define("ERROR_404","Y");
    $APPLICATION->SetTitle("404 Not Found");
}

?>
<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>