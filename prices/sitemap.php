<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );
?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php
    $collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
            [
                    'filter' => ['=IBLOCK_SECTION_ID' => 7, 'ACTIVE' => 'Y'],
                    'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'TIMESTAMP_X'],
                    'order' => ["SORT" => "ASC"]
            ]
    )->fetchCollection();

    $variantIds = [];
    foreach ($collectionVariants as $variant) $variantIds[] = $variant->getID();

    $rates = [];
    if(count($variantIds) > 0) {

        $rateObjects = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'filter' => [
                        'UF_INDICATOR_VARIANT' => $variantIds,
                ]
        ])->fetchCollection();

        foreach($rateObjects as $rateObject) $rates[$rateObject->getUfIndicatorVariant()] = $rateObject;
    }

    ?>
    <?php foreach($collectionVariants as $collectionVariant) { ?>
    <url>
        <loc>https://mercadoor.ru/prices/basket/<?=$collectionVariant->getCode()?>/</loc>
        <lastmod><?=$rates[$collectionVariant->getId()]->getUfDatetime()->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
</urlset>
