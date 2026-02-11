<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>
<?php

$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");

$asset = \Bitrix\Main\Page\Asset::getInstance();

$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

$code = trim($_REQUEST['code']);
$error404 = true;

if($code) {

    $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($ticker) {

        $APPLICATION->SetTitle("Индекс информационного фона (ИИФ) акций &laquo;".$ticker->getName()."&raquo;");
        $APPLICATION->SetPageProperty("description", "Индекс информационного фона акций &laquo;".$ticker->getName()."&raquo;. Технический анализ акций. Оценивает тональность и насыщенность публикаций в СМИ и социальных сетях.");
        $APPLICATION->SetPageProperty("keywords", $ticker->getName()." ИИФ, акции, индекс, ММВБ");

        $tickerVariant = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
                [
                        'filter' => ['TICKER.ELEMENT.ID' => $ticker->getId()],
                        'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS']
                ]
        )->fetchObject();

        $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                'filter' => [
                        'UF_INDICATOR_VARIANT' => $tickerVariant->getId()
                ]
        ])->fetchObject();

        ?>
        <div class="d-flex flex-row-reverse mb-3">

            <div class="page-actions" data-request="<?=base64_encode(json_encode([
                    "subscription" => [
                        [
                            "type" => "indicator",
                            "variants" => [$tickerVariant->getId()]
                        ]
                    ]
            ]))?>">
            </div>
            <div class="badge badge-value <?=($estimation->getUfRate() >= 0 ? "bg-success" : "bg-danger")?>"><?=$estimation->getUfRate()?></div>
        </div>
        <figure class="highcharts-figure">
            <div id="highcharts-container"></div>
        </figure>
        <div class="ticker-analysis">
            <?php
            $dateStart = new \Bitrix\Main\Type\DateTime();
            $dateStart->add("-3 months");

            $news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
                [
                    'filter' => [
                        '=ACTIVE' => 'Y',
                        'TICKER.ELEMENT.ID' => $ticker->getId(),
                        'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                        '>ACTIVE_FROM' => $dateStart
                    ],
                    'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'URL', 'CONTENT_PLATFORM.SECTION'],
                    'order' => ['ACTIVE_FROM' => 'DESC']
                ]
            )->fetchCollection();

            $newsIds = [];
            foreach ($news as $newsItem) $newsIds[] = $newsItem->getId();

            $estimationNews = \Kimet\Trade\Entities\Content\AiEstimationNewsTable::getList([
                'filter' => [
                    'UF_NEWS' => $newsIds
                ],
                'select' => ['ID', 'UF_NEWS', 'UF_RATE', 'UF_RATE_POWER']
            ])->fetchCollection();

            $estimationNewsRates = [];
            $estimationNewsPowers = [];
            foreach ($estimationNews as $estimation) {
                $estimationNewsRates[$estimation->getUfNews()][] = $estimation->getUfRate();
                $estimationNewsPowers[$estimation->getUfNews()][] = $estimation->getUfRatePower();
            }

                ?>
                <h2>Анализируемые новости [ оценка / вес ]</h2>
                <div class="ticker-news-block"><?php
                foreach ($news as $newsItem) {

                    $standartPreviewText = false;
                    $previewText = trim($newsItem->getPreviewText());
                    if(preg_match_all('/<ul>/iu', $previewText, $matches)) {

                        if(count($matches[0]) == 3) $standartPreviewText = true;
                    }

                    ?>
                    <div class="ticker-news-item">
                        <div class="row">
                            <div class="col">
                                <div class="ticker-news-date"><?=$newsItem->getActiveFrom()->format("d.m.Y H:i")?>, <strong><?=$newsItem->getContentPlatform()->getSection()->getName()?></strong></div>
                                <div class="ticker-news-title"><a href="<?=$newsItem->getUrl()->getValue()?>" target="_blank"><?=$newsItem->getName()?></a></div>
                            </div>
                            <div class="col-md-auto text-end">
                                <div class="row">
                                <?php if($estimationNewsRates[$newsItem->getId()]) {

                                    $rate = round(array_sum($estimationNewsRates[$newsItem->getId()]) / count($estimationNewsRates[$newsItem->getId()]), 2);
                                    $power = round(array_sum($estimationNewsPowers[$newsItem->getId()]) / count($estimationNewsPowers[$newsItem->getId()]), 2);
                                    ?>
                                    <div class="col" style="white-space: nowrap; color: <?=($rate >= 0 ? "green" : "red")?>;"><strong>[ <?=$rate?> / <?=$power?> ]</strong></div>
                                <?php } ?>
                                    <div class="col"><a  data-bs-toggle="collapse" href="#collapseNews<?=$newsItem->getId()?>" role="button" aria-expanded="false" aria-controls="collapseNews<?=$newsItem->getId()?>" class="btn btn-sm btn-outline-secondary">Подробнее</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="ticker-news-preview<?=($standartPreviewText ? ' ticker-news-preview-normal' : '')?> collapse" id="collapseNews<?=$newsItem->getId()?>"><?=$previewText?></div>
                    </div>
                    <?php
                }
                ?></div><?php

            ?>
            <?php if($ticker->getPreviewText()) { ?>
            <div class="ticker-description">
                <?=$ticker->getPreviewText()?>
            </div>
            <?php } ?>
        </div>
        <script type="text/javascript">

            $("select[name=PERIOD]").change(function() {

                if($(this).val() == "RAW") $(".admin-filter-column.admin-filter-column-date").addClass("show");
                else $(".admin-filter-column.admin-filter-column-date").removeClass("show");

            });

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
                            text: 'Индекс информационного фона',
                        },
                        opposite: true/*,
                        min: -10,
                        max: 10*/
                    }, {
                        labels: {
                            format: '{value}'
                        },
                        title: {
                            text: 'Котировки',
                        },
                        opposite: false
                    },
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
                        name: 'Индекс информационного фона',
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
                                    'UF_INDICATOR_VARIANT' => $tickerVariant->getId(),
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

                    },

                    {
                        name: 'Котировки',
                        type: 'spline',
                        yAxis: 1,
                        data: [
                            <?php

                            $pathToFile = $_SERVER["DOCUMENT_ROOT"].'/data/moex/history/3months/'.$ticker->getCode().'.json';
                            $history = \Kimet\Trade\Data\Market\PointsCollection::fromFile($pathToFile);

                            $dateStart = new \Bitrix\Main\Type\DateTime();
                            $dateStart->add("-3 months");
                            $dateFinish = new \Bitrix\Main\Type\DateTime();

                            $data = [];
                            $close = 0;
                            while(($dateFinish->getTimestamp() - $dateStart->getTimestamp()) / 24 >= 0) {

                                $historyItem = $history->getByDate($dateStart);
                                if($historyItem) $close = $historyItem->getClose();

                                if($close > 0) $data[] = "\n/* ".$dateStart->format("d.m.Y")." */".'['.($dateStart->getTimestamp() * 1000).','.$close.']';
                                $dateStart->add("1 day");
                            } ?>
                            <?=implode(', ', $data)?>
                        ],
                        marker: {
                            enabled: false
                        },
                        dashStyle: 'line',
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
                                labels: {
                                    align: 'left',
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
        $error404 = false;
    }
}

if($error404) {

    CHTTP::SetStatus("404 Not Found");
    @define("ERROR_404","Y");
    $APPLICATION->SetTitle("404 Not Found");

    \Bitrix\Iblock\Component\Tools::process404(
        '404 Not Found', // Сообщение для отображения
        true, // Устанавливать константу ERROR_404
        true, // Устанавливать статус 404 Not Found
        true, // Показать страницу 404
    );
}

?>
<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>