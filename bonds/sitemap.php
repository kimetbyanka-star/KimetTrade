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

    $iblockId = Application::getEnvConfigParam("moex.iblocks.tickers");
    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $contentSections = $entity::getList([
        "select" => ["ID", "CODE", "TIMESTAMP_X"],
        "filter" => [
            "ACTIVE" => "Y",
            "IBLOCK_ID" => $iblockId,
            "IBLOCK_SECTION_ID" => 5204
        ],
    ])->fetchCollection();
    foreach($contentSections as $contentSection) {

        $urls[$contentSection->getId()] = "/bonds/" . $contentSection->getCode() . "/";
        ?>
        <url>
            <loc>https://mercadoor.ru/bonds/<?=$contentSection->getCode()?>/</loc>
            <lastmod><?=$contentSection->getTimestampX()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
        </url>
        <?php
    }
    ?>
</urlset>
