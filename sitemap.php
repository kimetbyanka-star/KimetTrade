<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

$date = new \Bitrix\Main\Type\DateTime();
$date->add("-12 hour");

$minutes = rand(-45, 45);
$date->add($minutes." minute");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<sitemapindex xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <sitemap>
        <loc>https://mercadoor.ru/sitemap_files.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/fonds/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php if(false) { ?>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/crypto/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php } ?>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/realty/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/prices/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/blog/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/content/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
    <?php
    $minutes = rand(-45, 45);
    $date->add($minutes." minute");
    ?>
    <sitemap>
        <loc>https://mercadoor.ru/bonds/sitemap.php</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </sitemap>
</sitemapindex>
