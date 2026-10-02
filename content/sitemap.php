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
    <url>
        <loc>https://mercadoor.ru/content/reviews/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php
    $urls = [];

    $iblockId = Application::getEnvConfigParam("content.iblocks.marketReviews");
    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $contentSections = $entity::getList([
        "select" => ["ID", "CODE"],
        "filter" => [
            "IBLOCK_ID" => $iblockId
        ],
    ])->fetchCollection();
    foreach($contentSections as $contentSection) {

        $urls[$contentSection->getId()] = "/content/reviews/" . $contentSection->getCode() . "/";
    }

    $elements = \Bitrix\Iblock\Elements\ElementMarketReviewsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID', 'TIMESTAMP_X'],
        'filter' => ['=ACTIVE' => 'Y'],
        'order' => ['SORT' => 'ASC']
    ])->fetchCollection();
    ?>
    <?php foreach($elements as $element) { ?>
        <url>
            <loc>https://mercadoor.ru<?=$urls[$element->getIblockSectionId()] ?? ''?><?=$element['CODE']?>/</loc>
            <lastmod><?=$element->getTimestampX()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
        </url>
    <?php } ?>
</urlset>
