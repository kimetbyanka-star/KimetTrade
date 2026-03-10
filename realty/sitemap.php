<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

use Kimet\Trade\Application;
$date = new \Bitrix\Main\Type\DateTime();
$date->add("-1 hour");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php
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
    <?php foreach($regionObjects as $regionObject) { ?>
    <url>
        <loc>https://mercadoor.ru<?=$regionObject->getUfUrl()?></loc>
        <lastmod><?=$regionObject->getTimestampX()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
</urlset>
