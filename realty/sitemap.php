<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

use Kimet\Trade\Application;
$date = new \Bitrix\Main\Type\DateTime();
$date->add("-1 hour");

$minutes = rand(-45, 45);
$date->add($minutes." minute");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php

    $urls = [];

    $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $regionObjects = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_URL"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => true
        ],
    ])->fetchCollection();
    ?>
    <?php foreach($regionObjects as $regionObject) {

        $urls[$regionObject->getId()] = $regionObject->getUfUrl();
        ?>
    <url>
        <loc>https://mercadoor.ru<?=$regionObject->getUfUrl()?></loc>
        <lastmod><?=$regionObject->getTimestampX()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
    <?php
    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'TIMESTAMP_X', 'XML_ID', 'IBLOCK_SECTION_ID'],
            'filter' => [
                    'STATUS.VALUE' => 2056
            ],
            "order" => ["SORT" => "ASC"]
    ])->fetchCollection();
    foreach ($realtyObjects as $realtyObject) {
        $sectionId = $realtyObject['IBLOCK_SECTION_ID'];
        $sectionUrl = $urls[$sectionId] ?? null;
        if($sectionUrl) {
            ?>
            <url>
                <loc>https://mercadoor.ru<?=$sectionUrl?>object/<?=$realtyObject->getCode()?>/</loc>
                <lastmod><?=$realtyObject->getTimestampX()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
            </url>
            <?php
        }
    }
    ?>
</urlset>
