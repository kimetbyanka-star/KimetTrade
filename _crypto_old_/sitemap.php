<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

$date = new \Bitrix\Main\Type\DateTime();
$date->add("-1 hour");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php
    $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'TIMESTAMP_X'],
        'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y'],
        'order' => ['SORT' => 'ASC']
    ])->fetchCollection();
    ?>
    <?php foreach($tickers as $ticker) {

        $minutes = rand(-5, 5);
        $date->add($minutes." minutes");

        ?>
    <url>
        <loc>https://mercadoor.ru/crypto/ticker/<?=$ticker->getCode()?>/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
</urlset>
