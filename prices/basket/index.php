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

$isAdmin = $USER->IsAdmin();

if($code) {

    $variant = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATETIME', 'INDICATOR.ELEMENT'],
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
                        'filter' => ['=IBLOCK_SECTION_ID' => [54, 5209], 'ACTIVE' => 'Y'],
                        'select' => ['ID', 'CODE', 'NAME', 'PARAMS', 'IBLOCK_SECTION', 'BUTTON_TITLE'],
                        'order' => ["SORT" => "ASC"]
                ]
        )->fetchCollection();

        foreach ($collectionInflationVariants as $variantInflation) {

            $rateObject = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                    'filter' => [
                            'UF_INDICATOR_VARIANT' => $variantInflation->getId(),
                    ]
            ])->fetchObject();

            if($rateObject) $inflationRates[$variantInflation->getIblockSection()->getCode()][$variantInflation->getParam("BASKET")] = $rateObject;
        }

        $inflationRateMM = $inflationRates["InflationMM"][$variant->getId()] ?? null;
        $inflationRateSumY = $inflationRates["InflationSumY"][$variant->getId()] ?? null;

        $lastYear = (new \Bitrix\Main\Type\DateTime())->add("-1 year")->format("Y");
        $dateStart = new \Bitrix\Main\Type\DateTime('01.12.'.$lastYear);
        $dateFinish = new \Bitrix\Main\Type\DateTime('31.12.'.$lastYear);

        $pricePrevYear = 0;
        $pricePrevYearCnt = 0;
        $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                'filter' => [
                        'UF_INDICATOR_VARIANT' => $variant->getId(),
                        '>=UF_DATETIME' => $dateStart,
                        '<=UF_DATETIME' => $dateFinish
                ],
                'order' => ['UF_DATETIME' => 'ASC']
        ])->fetchCollection();
        foreach ($estimations as $estimation) {

            $pricePrevYear += $estimation->getUfRate();
            $pricePrevYearCnt++;
        }
?>
<?php
$products = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'URL', 'PRICE', 'PRICE_TOTAL', 'QUANTITY', 'UNIT.ITEM', 'MULTIPLICITY', 'PARSER.ELEMENT', 'DATE_UPDATED', 'COUNT_ERRORS', 'INFLATION_MM', 'INFLATION_SUMY'],
        'filter' => [
                '=ACTIVE' => 'Y',
                'IBLOCK_SECTION_ID' => $valuesByCode["SECTION"]
        ],
        'order' => [
                'SORT' => 'ASC'
        ],
])->fetchCollection();
?>

        <div class="d-flex flex-wrap flex-row-reverse mb-3">
            <?php if($inflationRateSumY) { ?><div class="badge badge-value mb-2 <?=($inflationRateSumY->getUfRate() < 0 ? "bg-success" : "bg-danger")?>">накопл.: <?=$inflationRateSumY->getUfRate()?> %</div><?php } ?>
            <div class="badge badge-value mb-2 <?=($inflationRateMM->getUfRate() < 0 ? "bg-success" : "bg-danger")?>">м/м: <?=$inflationRateMM->getUfRate()?> %</div>
            <div class="badge badge-value mb-2 <?=($estimationPrice->getUfRate() >= 0 ? "bg-success" : "bg-danger")?>"><?=$estimationPrice->getUfRate()?> руб.</div>
            <div class="badge badge-value mb-2"><a href="#block-products" class="text-decoration-none">Продуктов: <?=$products->count()?></a></div>
            <!--<div class="badge badge-value bg-danger fs-6">Накопленная инфляция в текущем году: <?=(round($estimationPrice->getUfRate() / ($pricePrevYear / $pricePrevYearCnt), 2) - 1) * 100?> %</div>-->
        </div>
        <figure class="highcharts-figure">
            <div id="highcharts-container"></div>
        </figure>
<?=$variant->getPreviewText()?>
<a name="block-products"></a>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
    <tr>
        <th>Товар</th>
        <th>Объем</th>
        <th>Стоимость, руб.</th>
        <th>Изменение м/м</th>
        <th>Изменение накопленное за год</th>
        <?php if($isAdmin) { ?><th>Дата обновления</th><?php } ?>
    </tr>
    </thead>
    <tbody>
    <?php
    $totalPrice = 0;
    foreach ($products as $product) {

        $totalPrice += $product->getPriceTotal()->getValue();

        ?>
        <tr>
            <td>
                <a href="<?= $product->getUrl()->getValue() ?>" class="me-4" target="_blank"><?= $product->getName() ?></a>
                <button data-product-id="<?=$product->getId()?>" class="btn btn-sm btn-outline-secondary btn-ajax-highcharts-modal" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal">Подробнее</button>
            </td>
            <td><?= $product->getQuantity()->getValue() ?> <?= $product->getUnit()->getItem()->getValue() ?></td>
            <td><?= number_format($product->getPriceTotal()->getValue(), 2, ',', ' ') ?></td>
            <td><span class="<?=($product->getInflationMm()->getValue() >= 0 ? "text-success" : "text-danger")?>"><?=sprintf("%+0.2f", $product->getInflationMm()->getValue())?></span></td>
            <td><span class="<?=($product->getInflationSumy()->getValue() >= 0 ? "text-success" : "text-danger")?>"><?=sprintf("%+0.2f", $product->getInflationSumy()->getValue())?></span></td>
            <?php if($isAdmin) { ?><td><?= $product->getDateUpdated()->getValue() ? $product->getDateUpdated()->getValue() : 'Не обновлялся' ?></td><?php } ?>
        </tr>
        <?php if($isAdmin && $product->getCountErrors()->getValue() > 0) { ?>
        <tr>
            <td colspan="6">
                <div class="ajax-block">
                    <div class="d-flex align-items-center">
                        <div class="me-4">Количество ошибок - <?=$product->getCountErrors()->getValue()?></div>
                        <div><a href="/bitrix/admin/iblock_element_edit.php?IBLOCK_ID=11&type=content&lang=ru&ID=<?=$product->getId()?>" target="_blank" class="btn btn-outline-secondary btn-sm">Замена</a>
                    </div>
                </div>
            </td>
        </tr>
        <?php } ?>
    <?php } ?>
    </tbody>
    <tfoot>
    <tr>
        <th colspan="2">Итого:</th>
        <th><?php echo number_format($totalPrice, 2, ',', ' '); ?> руб.</th>
        <th colspan="3"></th>
    </tr>
    </tfoot>
</table>
</div>

<div id="ajaxHighchartsModal" class="modal fade bottom">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Стоимость, руб.</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="highcharts-modal-container">
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$APPLICATION->IncludeFile("/ajax/comments/include/block-comments.inc.php", [
        "ID" => $variant->getId()
]);
?>
<script>
    const comments = new Comments({
        entityType: 'iblock-element',
        entityId: <?=$variant->getId()?>,
        container: $(".block-comments")[0],
        isAuthorized: <?=($USER->IsAuthorized() ? "true" : "false")?>
    });
</script>
<script type="text/javascript">

    const date = new Date();
    const offset = date.getTimezoneOffset();

    Highcharts.setOptions({
        time: {
            timezoneOffset: offset
        }
    });

    function initHighchartsContainer(id, yAxis, series) {

        Highcharts.chart(id, {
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
            yAxis: yAxis,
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
            scrollbar: {
                enabled: false,
            },
            series: series,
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
    }

    $(".btn-ajax-highcharts-modal").click(function() {

        $.ajax({
            url: '/prices/basket/ajax/prices/?id=' + $(this).data("product-id"),
            success: function (response) {

                if(response.success) {

                    var html = '';
                    html += response.title;

                    if(response.price) html += ', цена - ' + response.price + ' руб.';
                    if(response.inflationMM) html += ', м/м - <span class="' + (response.inflationMM ? 'text-success' : 'text-danger') + '">' + response.inflationMM + ' %</span>';
                    if(response.inflationSumy) html += ', накопленная - <span class="' + (response.inflationSumy ? 'text-success' : 'text-danger') + '">' + response.inflationSumy + ' %</span>';

                    $("#ajaxHighchartsModal .modal-title").html(html);

                    initHighchartsContainer(
                        'highcharts-modal-container',
                        [
                            {
                                labels: {
                                    format: '{value}'
                                },
                                title: {
                                    text: 'Стоимость, руб.',
                                },
                                opposite: false
                            },
                            {
                                labels: {
                                    format: '{value}'
                                },
                                title: {
                                    text: 'Объем, ' + response.unit,
                                },
                                opposite: true
                            }
                        ],
                        [
                            {
                                name: 'Стоимость, руб.',
                                type: 'spline',
                                yAxis: 0,
                                data: response.pricesData,
                                marker: {
                                    enabled: false
                                },
                                dashStyle: 'line',
                                tooltip: {
                                    valueSuffix: ''
                                }
                            },
                            {
                                name: 'Объем, ' + response.unit,
                                type: 'spline',
                                yAxis: 1,
                                data: response.multiplicityData,
                                marker: {
                                    enabled: false
                                },
                                dashStyle: 'shortdot',
                                tooltip: {
                                    valueSuffix: ''
                                }
                            }
                        ]
                    );
                }
            }
        });
    });

    initHighchartsContainer(
        'highcharts-container',
        [
            {
                labels: {
                    format: '{value}'
                },
                title: {
                    text: 'Стоимость корзины, руб.',
                },
                opposite: false
            },
            {
                labels: {
                    format: '{value}'
                },
                title: {
                    text: 'Инфляция, %',
                },
                opposite: true
            }
        ],
        [
            {
                name: 'Стоимость корзины, руб.',
                type: 'spline',
                yAxis: 0,
                data: [
                    <?php

                    $dateStart = new \Bitrix\Main\Type\DateTime();
                    $dateStart->add("-12 months");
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

                        while(($nextEstimation != false) && ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp())) {
                            $currentEstimation = $nextEstimation;
                            $tmpEstimation = next($estimations);
                            if($tmpEstimation) $nextEstimation = $tmpEstimation;
                            else break;
                        }

                        if($currentEstimation) $data[] = "\n/* ".$dateStart->format("d.m.Y")." */".'['.($dateStart->getTimestamp() * 1000).','.$currentEstimation->getUfRate().']';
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
            }<?php foreach ($collectionInflationVariants as $variantInflation) { ?>,
            {
                name: '<?=$variantInflation->getButtonTitle()->getValue()?>',
                type: 'spline',
                yAxis: 1,
                data: [
                    <?php

                    $dateStart = new \Bitrix\Main\Type\DateTime();
                    $dateStart->add("-12 months");
                    $dateFinish = new \Bitrix\Main\Type\DateTime();

                    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
                        'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                        'filter' => [
                            'UF_INDICATOR_VARIANT' => $variantInflation->getId(),
                            '>UF_DATETIME' => $dateStart
                        ],
                        'order' => ['UF_DATETIME' => 'ASC']
                    ])->fetchCollection()->getAll();

                    $currentEstimation = $nextEstimation = current($estimations);

                    $data = [];
                    while(($dateFinish->getTimestamp() - $dateStart->getTimestamp()) / 24 >= 0) {

                        while(($nextEstimation != false) && ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp())) {
                            $currentEstimation = $nextEstimation;
                            $tmpEstimation = next($estimations);
                            if($tmpEstimation) $nextEstimation = $tmpEstimation;
                            else break;
                        }

                        if($currentEstimation) $data[] = "\n/* ".$dateStart->format("d.m.Y")." */".'['.($dateStart->getTimestamp() * 1000).','.$currentEstimation->getUfRate().']';
                        $dateStart->add("1 day");
                    } ?>
                    <?=implode(', ', $data)?>
                ],
                marker: {
                    enabled: false
                },
                dashStyle: 'spline',
                tooltip: {
                    valueSuffix: ''
                }
            }
            <?php } ?>
        ]
    );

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