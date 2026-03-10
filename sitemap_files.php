<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

$date = new \Bitrix\Main\Type\DateTime();
$date->add("-1 hour");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://mercadoor.ru/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php $date->add("5 minute"); ?>
    <url>
        <loc>https://mercadoor.ru/fonds/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php
    $dateBlog = new \Bitrix\Main\Type\DateTime();
    $dateBlog->add("-1 day");
    ?>
    <url>
        <loc>https://mercadoor.ru/blog/</loc>
        <lastmod><?=$dateBlog->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php $date->add("5 minute"); ?>
    <url>
        <loc>https://mercadoor.ru/prices/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php $date->add("5 minute"); ?>
    <url>
        <loc>https://mercadoor.ru/crypto/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <url>
        <loc>https://mercadoor.ru/realty/investment/</loc>
        <lastmod>2026-03-05T12:06:00+03:00</lastmod>
    </url>
    <url>
        <loc>https://mercadoor.ru/realty/ipoteka/</loc>
        <lastmod>2026-03-05T12:06:00+03:00</lastmod>
    </url>
    <?php $date->add("5 minute"); ?>
    <url>
        <loc>https://mercadoor.ru/prices/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
</urlset>
