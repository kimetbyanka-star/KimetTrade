<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>
<?php

$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");

$asset = \Bitrix\Main\Page\Asset::getInstance();

$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/stock.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

$code = trim($_REQUEST['code']);
$periodCode = !empty($_REQUEST['period'])?$_REQUEST['period']:'D';
$error404 = true;

if($code) {

    $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT', 'PERIODS.ITEM'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($ticker) {

        $name = $ticker->getName();
        $APPLICATION->SetTitle("Индекс информационного фона (ИИФ) акций &laquo;".$name."&raquo;");
        $APPLICATION->SetPageProperty("description", "Индекс информационного фона акций &laquo;".$name."&raquo;. Технический анализ акций. Оценивает тональность и насыщенность публикаций в СМИ и социальных сетях.");
        $APPLICATION->SetPageProperty("keywords", $name." ИИФ, акции, индекс, ММВБ");
        ?>
        <?php

        $periods = $ticker->getPeriods();
        $arPeriodSort = ["M1" => null, "M5" => null, "M15" => null, "M30" => null, "M45" => null, "M60" => null, "M120" => null, "M240" => null, "D" => null, "W" => null, "M" => null];
        foreach($periods as $period) $arPeriodSort[$period->getItem()->getXmlId()] = $period;
        ?>
        <?php

        $eventObjectsStat = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
                "filter" => [
                        "UF_TICKER_ID" => $ticker->getId(),
                        "UF_PROCESSED" => true
                ],
                "select" => [
                        new \Bitrix\Main\Entity\ExpressionField(
                                'CNT',
                                'COUNT(*)'
                        )
                ],
        ])->fetch();


        $eventObjects = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
                "filter" => [
                        "UF_TICKER_ID" => $ticker->getId(),
                        "UF_PROCESSED" => true
                ],
                "limit" => 500
        ])->fetchCollection();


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
        <div class="d-flex flex-wrap flex-row-reverse mb-3 indicator-actions">
            <div class="page-actions"></div>
            <div class="d-flex flex-wrap indicator-values"></div>
        </div>
        <div class="row">
            <div class="col">
                <form id="updateChart" action="/fonds/ticker/ajax/series.php" method="post">
                    <input type="hidden" name="code" value="<?=$code?>">
                    <div class="btn-group btn-group-periods mb-4" role="group" aria-label="">
                        <?php foreach($arPeriodSort as $period) {
                            if($period) {  ?>
                                <input type="radio" class="btn-check" name="period" id="period<?=$period->getItem()->getValue()?>" value="<?=$period->getItem()->getXmlId()?>"<?=(($period->getItem()->getXmlId() === $periodCode) ? " checked" : "")?> autocomplete="off">
                                <label class="btn btn-outline-secondary" for="period<?=$period->getItem()->getValue()?>"><?=$period->getItem()->getValue()?></label>
                                <?php
                            }
                        } ?>
                    </div>
                </form>
            </div>
            <div class="col-md-auto">
                <a href="#events" class="btn btn-sm btn-outline-secondary btn-tab-link" data-tab="events-tab">События (<?=$eventObjectsStat["CNT"]?>)</a>
                <a href="#news" class="btn btn-sm btn-outline-secondary btn-tab-link" data-tab="news-tab">Новости (<?=count($news)?>)</a>
            </div>
        </div>
        <figure class="highcharts-figure">
            <div id="highcharts-container" style="height: 70vh"></div>
        </figure>
        <div class="ticker-description">
            <?php if($ticker->getPreviewText()) { ?>
                <?=$ticker->getPreviewText()?>
            <?php } ?>
            <div class="dynamic"></div>
        </div>
        <a name="news"></a>
        <a name="events"></a>
        <ul class="nav nav-pills mt-4" id="tickerTab" role="tablist">
            <li class="nav-item me-2" role="presentation">
                <button class="nav-link active" id="news-tab" data-bs-toggle="tab" data-bs-target="#news" type="button" role="tab" aria-controls="news" aria-selected="true">Новости</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#events" type="button" role="tab" aria-controls="events" aria-selected="false">События</button>
            </li>
        </ul>
        <div class="tab-content" id="tickerTabContent">
            <div class="tab-pane fade show active" id="news" role="tabpanel" aria-labelledby="news-tab">
                <div class="ticker-analysis">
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
            </div>
            </div>
            <div class="tab-pane fade" id="events" role="tabpanel" aria-labelledby="events-tab">
                <h2>События</h2>
                <div class="ticker-events-block"><?php
                    foreach ($eventObjects as $eventObject) {

                        ?>
                        <div class="ticker-event-item border-bottom mb-2 pb-2">
                            <div class="date"><?=$eventObject->getUfDate()->format("d.m.Y")?></div>
                            <div class="content"><?=$eventObject->getUfContent()?></div>
                        </div>
                        <?php
                    }
                    ?></div>
            </div>
        </div>
        <?php
        $APPLICATION->IncludeFile("/ajax/comments/include/block-comments.inc.php", [
                "ID" => $ticker->getId(),
        ]);
        ?>
        <script>
            const comments = new Comments({
                entityType: 'iblock-element',
                entityId: <?=$ticker->getId()?>,
                container: $(".block-comments")[0],
                isAuthorized: <?=($USER->IsAuthorized() ? "true" : "false")?>
            });
        </script>
        <script type="text/javascript">

            $(document).ready(function() {

                const date = new Date();
                const offset = date.getTimezoneOffset();

                $(".btn-tab-link").click(function() {

                    const tab = $(this).data("tab");
                    const tabPane = $("#" + tab);

                    if(tabPane.length > 0) {

                        bootstrap.Tab.getOrCreateInstance(tabPane[0]).show()
                    }
                });

                Highcharts.setOptions({
                    time: {
                        timezoneOffset: offset
                    }
                });

                $('#updateChart input').change(function() {

                    $(this).parents("form").submit();
                });

                $('#updateChart').submit(function() {

                    $.ajax({
                        url: $(this).attr("action"),
                        type: "POST",
                        dataType: "json",
                        data : {code : $(this).find("input[name=code]").val(), period: $(this).find("input[name=period]:checked").val()},
                        success: function(data) {

                            $('.indicator-values').html("");
                            data.acrtualIndicators.forEach(function(indicator) {

                                var indicatorHtml = '<div class="d-flex align-items-center value"><div class="name cursor-pointer" data-toggle="tooltip" data-code="' + indicator.code + '">' +
                                    (indicator.description ? '<i class="bi bi-question-square"></i>&nbsp;' : '') +
                                    indicator.name + ': </div><div class="badge badge-value ' + (indicator.value > 0 ? "bg-success" : (indicator.value < 0 ? "bg-danger" : "bg-secondary")) + '">' + indicator.value + '</div></div>';

                                $('.indicator-values').append(indicatorHtml);
                            });

                            $(".ticker-description .dynamic").html("");
                            data.acrtualIndicators.forEach(function(indicator) {
                                if(indicator.description) {
                                    $('.indicator-values [data-toggle="tooltip"][data-code="' + indicator.code + '"]').tooltip({
                                        placement: 'bottom',
                                        title: indicator.description,
                                        html: true
                                    });
                                    $(".ticker-description .dynamic").append(indicator.description);
                                }
                            });

                            $('.page-actions')[0].dataset.request = data.actionsRequest;

                            var chart = Highcharts.chart('highcharts-container', {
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
                                            format: '{value}',
                                            enabled: false
                                        },
                                        title: {
                                            text: 'Индикаторы',
                                        },
                                        opposite: true,
                                        min: 0,
                                        max: 1,
                                    }, {
                                        labels: {
                                            format: '{value}'
                                        },
                                        title: {
                                            text: 'Котировки',
                                        },
                                        opposite: false
                                    }, {
                                        labels: {
                                            format: '{value}'
                                        },
                                        title: {
                                            text: 'ИИФ',
                                        },
                                        opposite: true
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

                                        return '<strong>' + Highcharts.dateFormat('%e.%m.%Y %H:%M', new Date(this.x)) + '</strong><br />' + s.join('<br />');
                                    }
                                },
                                navigator: {
                                    series: {
                                        type: 'areaspline',
                                        color: 'red',
                                        label: ''
                                    },
                                    enabled: true
                                },
                                scrollbar: {
                                    enabled: true,
                                },
                                series: [
                                    {
                                        name: 'Индекс информационного фона',
                                        type: 'spline',
                                        yAxis: 2,
                                        data: data.series[1],
                                        marker: {
                                            enabled: false
                                        },
                                        dashStyle: 'shortdot',
                                        tooltip: {
                                            valueSuffix: ''
                                        },
                                        showInNavigator: false
                                    },
                                    {
                                        name: 'Котировки',
                                        type: 'spline',
                                        yAxis: 1,
                                        data: data.series[0],
                                        marker: {
                                            enabled: false
                                        },
                                        dashStyle: 'line',
                                        tooltip: {
                                            valueSuffix: ''
                                        },
                                        showInNavigator: true
                                    },
                                    {
                                        name: 'Вероятность минимума',
                                        type: 'column',
                                        yAxis: 0,
                                        data: data.series[2],
                                        marker: {
                                            enabled: true
                                        },
                                        dashStyle: 'shortdot',
                                        tooltip: {
                                            valueSuffix: ''
                                        }
                                    },
                                    {
                                        name: 'Вероятность максимума',
                                        type: 'column',
                                        yAxis: 0,
                                        data: data.series[3],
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
                        },
                        cache: false
                    });

                    return false;
                });

                $('#updateChart').submit();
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