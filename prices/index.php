<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Продуктовые корзины");
?>
<h1>Продуктовые корзины</h1>

<?php

$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => ['=IBLOCK_SECTION_ID' => 7, 'ACTIVE' => 'Y'],
        'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'UPDATE_PERIOD', 'UPDATED_DATATIME', 'INDICATOR.ELEMENT'],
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
<table class="table">
    <thead>
    <tr>
        <th>Корзина</th>
        <th>Стоимость, руб.</th>
        <th>Дата обновления</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($collectionVariants as $variant) {
        $rate = $rates[$variant->getId()];
        ?>
        <tr>
            <td>
                <a href="/prices/basket/<?=$variant->getCode()?>/"><?=$variant->getName()?></a>
                <?=$variant->getPreviewText()?>
            </td>
            <td><?=$rate->getUfRate()?></td>
            <td><?=$rate->getUfDatetime()?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>