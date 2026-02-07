<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Продуктовые корзины. Инфляция");
$APPLICATION->SetPageProperty("description", "Замер инфляции по продуктовым корзинам. Рост цен от месяца к месяцу.");
$APPLICATION->SetPageProperty("keywords", "продуктовые корзины, инфляция, рост цен");

?>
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

$inflationRates = [];
$collectionInflationVariants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(
        [
                'filter' => ['=IBLOCK_SECTION_ID' => 54, 'ACTIVE' => 'Y'],
                'select' => ['ID', 'CODE', 'NAME', 'PARAMS'],
                'order' => ["SORT" => "ASC"]
        ]
)->fetchCollection();

foreach ($collectionInflationVariants as $variant) {

    $rateObject = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
            'filter' => [
                    'UF_INDICATOR_VARIANT' => $variant->getId(),
            ]
    ])->fetchObject();

    if($rateObject) $inflationRates[$variant->getParam("BASKET")] = $rateObject;
}

?>
<table class="table">
    <thead>
    <tr>
        <th>Корзина</th>
        <th>Стоимость, руб.</th>
        <th>Инфляция (м/м)</th>
        <th>Дата обновления</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($collectionVariants as $variant) {
        $rate = $rates[$variant->getId()];
        if($rate) {

            $inflationRate = $inflationRates[$variant->getId()] ?? null;
        ?>
        <>
            <td>
                <a href="/prices/basket/<?=$variant->getCode()?>/"><?=$variant->getName()?></a>
                <?=$variant->getPreviewText()?>
            </td>
            <td>
                <div class="badge badge-value bg-success">
                    <?=$rate->getUfRate()?>
                </div>
            </td>>
            <td>
                <?php if($inflationRate) { ?>
                    <div class="badge badge-value <?=($inflationRate->getUfRate() < 0 ? "bg-success" : "bg-danger")?>"><?=$inflationRate->getUfRate()?> %</div>
                <?php } ?>
            </td>
            <td><?=$rate->getUfDatetime()?></td>
        </tr>
        <?php } ?>
    <?php } ?>
    </tbody>
</table>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>