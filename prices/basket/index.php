<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$code = trim($_REQUEST['code']);
$error404 = true;

if($code) {

    $variant = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATATIME', 'INDICATOR.ELEMENT'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($variant) {

        $error404 = false;
        $APPLICATION->SetTitle("Инфляция: ".$variant->getName());
        $APPLICATION->SetPageProperty("description", "Инфляция: ".$variant->getName());
        $APPLICATION->SetPageProperty("keywords", $variant->getName().", продуктовые корзины, инфляция, рост цен");

        $valuesByCode = [];
        $values = $variant->getParams()->getValueList();
        $descriptions = $variant->getParams()->getDescriptionList();

        foreach ($values as $key => $param) $valuesByCode[$descriptions[$key]] = $param;

?>
<?=$variant->getPreviewText()?>
<?php
$products = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'URL', 'PRICE', 'PRICE_TOTAL', 'QUANTITY', 'UNIT.ITEM', 'MULTIPLICITY', 'PARSER.ELEMENT', 'DATE_UPDATED'],
    'filter' => [
        '=ACTIVE' => 'Y',
        'IBLOCK_SECTION_ID' => $valuesByCode["SECTION"]
    ],
    'order' => [
        'SORT' => 'ASC'
    ],
])->fetchCollection();
?>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
    <tr>
        <th>Товар</th>
        <th>Объем</th>
        <th>Стоимость, руб.</th>
        <th>Дата обновления</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $totalPrice = 0;
    foreach ($products as $product) {

        $totalPrice += $product->getPriceTotal()->getValue();

        ?>
        <tr>
            <td><a href="<?= $product->getUrl()->getValue() ?>" target="_blank"><?= $product->getName() ?></a></td>
            <td><?= $product->getQuantity()->getValue() ?> <?= $product->getUnit()->getItem()->getValue() ?></td>
            <td><?= number_format($product->getPriceTotal()->getValue(), 2, ',', ' ') ?></td>
            <td><?= $product->getDateUpdated()->getValue() ? $product->getDateUpdated()->getValue() : 'Не обновлялся' ?></td>
        </tr>
    <?php } ?>
    </tbody>
    <tfoot>
    <tr>
        <th colspan="2">Итого:</th>
        <th><?php echo number_format($totalPrice, 2, ',', ' '); ?> руб.</th>
        <th></th>
    </tr>
    </tfoot>
</table>
</div>
<?php
    }
}

?>
<?php if($error404) { ?>
<?php

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");
$APPLICATION->SetTitle("404 Not Found");

?>
<?php } ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>