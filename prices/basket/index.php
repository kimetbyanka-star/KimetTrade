<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

$code = trim($_REQUEST['code']);
$error404 = true;

if($code) {

    $variant = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(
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

        $valuesByCode = $variant->getAllParams();

        $estimationPrice = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'select' => ['ID', 'UF_RATE'],
                'filter' => [
                        'UF_INDICATOR_VARIANT' => $variant->getId()
                ]
        ])->fetchObject();

        $inflationRates = [];
        $collectionInflationVariants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(
                [
                        'filter' => ['=IBLOCK_SECTION_ID' => 54, 'ACTIVE' => 'Y'],
                        'select' => ['ID', 'CODE', 'NAME', 'PARAMS'],
                        'order' => ["SORT" => "ASC"]
                ]
        )->fetchCollection();

        foreach ($collectionInflationVariants as $variantInflation) {

            $rateObject = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                    'filter' => [
                            'UF_INDICATOR_VARIANT' => $variantInflation->getId(),
                    ]
            ])->fetchObject();

            if($rateObject) $inflationRates[$variantInflation->getParam("BASKET")] = $rateObject;
        }

        $inflationRate = $inflationRates[$variant->getId()] ?? null;
?>
        <div class="d-flex flex-row-reverse mb-3">
            <div class="badge badge-value <?=($inflationRate->getUfRate() < 0 ? "bg-success" : "bg-danger")?>"><?=$inflationRate->getUfRate()?> %</div>
            <div class="badge badge-value <?=($estimationPrice->getUfRate() >= 0 ? "bg-success" : "bg-danger")?>"><?=$estimationPrice->getUfRate()?> руб.</div>
        </div>
        <figure class="highcharts-figure">
            <div id="highcharts-container"></div>
        </figure>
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
<script type="text/javascript">

    const date = new Date();
    const offset = date.getTimezoneOffset();

    Highcharts.setOptions({
        time: {
            timezoneOffset: offset
        }
    });

    Highcharts.chart('highcharts-container', {
        chart: {
            zooming: {
                type: 'xy'
            }
        },
        title: {
            text: '',
            align: 'left',
        },
        xAxis: {
            type: 'datetime'
        },
        yAxis: [
            {
                labels: {
                    format: '{value}'
                },
                title: {
                    text: 'Стоимость корзины, руб.',
                },
                opposite: false
            }
        ],
        tooltip: {
            shared: true,
            formatter: function () {
                var s = [];

                $.each(this.points, function(i, point) {
                    s.push('<div>'+ point.series.name +' : '+
                        point.y +'</div>');
                });

                return '<strong>' + Highcharts.dateFormat('%e.%m.%Y', new Date(this.x)) + '</strong><br />' + s.join('<br />');
            }
        },
        series: [
            {
                name: 'Стоимость корзины, руб.',
                type: 'spline',
                yAxis: 0,
                data: [
                    <?php

                    $dateStart = new \Bitrix\Main\Type\DateTime();
                    $dateStart->add("-3 months");
                    $dateFinish = new \Bitrix\Main\Type\DateTime();

                    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
                            'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                            'filter' => [
                                    'UF_INDICATOR_VARIANT' => $variant->getId(),
                                    '>UF_DATETIME' => $dateStart
                            ],
                            'order' => ['UF_DATETIME' => 'ASC']
                    ])->fetchCollection()->getAll();

                    $currentEstimation = $nextEstimation = current($estimations);

                    $data = [];
                    while(($dateFinish->getTimestamp() - $dateStart->getTimestamp()) / 24 >= 0) {

                        while($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp()) {
                            $currentEstimation = $nextEstimation;
                            $tmpEstimation = next($estimations);
                            if($tmpEstimation) $nextEstimation = $tmpEstimation;
                            else break;
                        }

                        $data[] = "\n/* ".$dateStart->format("d.m.Y")." */".'['.($dateStart->getTimestamp() * 1000).','.$currentEstimation->getUfRate().']';
                        $dateStart->add("1 day");
                    } ?>
                    <?=implode(', ', $data)?>
                ],
                marker: {
                    enabled: false
                },
                dashStyle: 'shortdot',
                tooltip: {
                    valueSuffix: ''
                }

            }
        ],
        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        floating: false,
                        layout: 'horizontal',
                        align: 'center',
                        verticalAlign: 'bottom',
                        x: 0,
                        y: 0
                    },
                    yAxis: [{
                        labels: {
                            align: 'right',
                            x: 0,
                            y: -6
                        },
                        showLastLabel: false
                    }, {
                        visible: false
                    }]
                }
            }]
        },
        credits: {
            enabled: false
        }
    }, function(chart) {
        var arr = chart.options.exporting.buttons.contextButton.menuItems;
        var index = arr.indexOf("viewData");
        if (index !== -1) arr.splice(index, 1);
    });

</script>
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