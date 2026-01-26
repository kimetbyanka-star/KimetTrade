<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );
?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php
    $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'TIMESTAMP_X'],
        'filter' => ['=ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
        'order' => ['SORT' => 'ASC']
    ])->fetchCollection();
    ?>
    <?php foreach($tickers as $ticker) { ?>
    <url>
        <loc>https://mercadoor.ru/fonds/ticker/<?=$ticker->getCode()?>/</loc>
        <lastmod><?=$ticker->getTimestampX()->format("Y-m-d\TH:s:i+03:00")?></lastmod>
    </url>
    <?php } ?>
</urlset>
