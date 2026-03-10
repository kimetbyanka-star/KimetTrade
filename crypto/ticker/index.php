<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>
<?php

use \Kimet\Trade\Application;

$asset = \Bitrix\Main\Page\Asset::getInstance();

$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/stock.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

$code = trim($_REQUEST['code']);
$periodCode = !empty($_REQUEST['period'])?$_REQUEST['period']:'M15';
$error404 = true;

if($code) {

    $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT', 'PERIODS.ITEM'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($ticker) {

        $name = ($ticker->getShortname() ? $ticker->getShortname()->getValue() : $ticker->getName());
        $APPLICATION->SetTitle("Вероятности максимумов и минимумов криптовалюты &laquo;".$name."&raquo;");
        $APPLICATION->SetPageProperty("description", "Глубокий технический анализ криптовалюты ".$name.". Метрики в связке с классическим ТА. Инструменты для принятия взвешенных решений.");
        $APPLICATION->SetPageProperty("keywords", $name."технический анализ криптовалют, анализ графиков, индикаторы для трейдинга");
        ?>
        <p>Данные предоставлены криптобиржей <a href="<?=Application::getEnvConfigParam("exmo.partnerLink")?>" target="_blank">EXMO.me</a></p>
        <?php

        $periods = $ticker->getPeriods();
        $arPeriodSort = ["M1" => null, "M5" => null, "M15" => null, "M30" => null, "M45" => null, "M60" => null, "M120" => null, "M240" => null, "D" => null, "W" => null, "M" => null];
        foreach($periods as $period) $arPeriodSort[$period->getItem()->getXmlId()] = $period;
        ?>
        <div class="d-flex flex-row-reverse mb-3 indicator-actions">
            <div class="page-actions"></div>
            <div class="d-flex indicator-values"></div>
        </div>
        <form id="updateChart" action="/crypto/ticker/ajax/series.php" method="post">
            <input type="hidden" name="code" value="<?=$code?>">
            <div class="btn-group mb-4" role="group" aria-label="">
                <?php foreach($arPeriodSort as $period) {
                    if($period) {  ?>
                <input type="radio" class="btn-check" name="period" id="period<?=$period->getItem()->getValue()?>" value="<?=$period->getItem()->getXmlId()?>"<?=(($period->getItem()->getXmlId() === $periodCode) ? " checked" : "")?> autocomplete="off">
                <label class="btn btn-outline-secondary" for="period<?=$period->getItem()->getValue()?>"><?=$period->getItem()->getValue()?></label>
                <?php
                    }
                } ?>
            </div>
        </form>
        <figure class="highcharts-figure">
            <div id="highcharts-container" style="height: 70vh"></div>
        </figure>
        <div class="ticker-description">
            <?=$ticker->getPreviewText()?>
            <div class="dynamic"></div>
        </div>
        <script type="text/javascript">

            $(document).ready(function() {
                const date = new Date();
                const offset = date.getTimezoneOffset();

                Highcharts.setOptions({
                    time: {
                        timezoneOffset: offset
                    }
                });

                $('#updateChart input').change(function () {

                    $(this).parents("form").submit();
                });

                $('#updateChart').submit(function () {

                    $.ajax({
                        url: $(this).attr("action"),
                        type: "POST",
                        dataType: "json",
                        data: {
                            code: $(this).find("input[name=code]").val(),
                            period: $(this).find("input[name=period]:checked").val()
                        },
                        success: function (data) {

                            $('.indicator-values').html("");
                            data.acrtualIndicators.forEach(function (indicator) {
                                var indicatorHtml = '<div class="d-flex align-items-center value"><div class="name cursor-pointer" data-toggle="tooltip" data-code="' + indicator.code + '">' +
                                    (indicator.description ? '<i class="bi bi-question-square"></i>&nbsp;' : '') +
                                    indicator.name + ': </div><div class="badge badge-value ' + (indicator.value > 0 ? "bg-success" : (indicator.value < 0 ? "bg-danger" : "bg-secondary")) + '">' + indicator.value + '</div></div>';

                                $('.indicator-values').append(indicatorHtml);
                            });

                            $(".ticker-description .dynamic").html("");
                            data.acrtualIndicators.forEach(function (indicator) {
                                if (indicator.description) {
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
                                    text: ''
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
                                            text: 'Котировки',
                                        },
                                        opposite: false
                                    },
                                    {
                                        labels: {
                                            format: '{value}'
                                        },
                                        title: {
                                            text: 'Вероятность экстремумов',
                                        },
                                        opposite: true,
                                        min: 0,
                                        max: 1
                                    }
                                ],
                                tooltip: {
                                    shared: true,
                                    formatter: function () {
                                        var s = [];

                                        $.each(this.points, function (i, point) {
                                            s.push('<div>' + point.series.name + ' : ' +
                                                point.y + '</div>');
                                        });

                                        return '<strong>' + Highcharts.dateFormat('%e.%m.%Y %H:%M', new Date(this.x)) + '</strong><br />' + s.join('<br />');
                                    }
                                },
                                plotOptions: {
                                    series: {
                                        marker: {
                                            enabled: true
                                        }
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
                                        name: 'Котировки',
                                        type: 'spline',
                                        yAxis: 0,
                                        data: data.series[0],
                                        marker: {
                                            enabled: false
                                        },
                                        dashStyle: 'line',
                                        tooltip: {
                                            valueSuffix: ''
                                        },
                                        showInNavigator: true,
                                        title: {
                                            text: 'Котировки',
                                        },
                                    },
                                    {
                                        name: 'Вероятность минимума',
                                        type: 'column',
                                        yAxis: 1,
                                        data: data.series[1],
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
                                        yAxis: 1,
                                        data: data.series[2],
                                        marker: {
                                            enabled: false
                                        },
                                        dashStyle: 'shortdot',
                                        tooltip: {
                                            valueSuffix: ''
                                        }

                                    },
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
                            }, function (chart) {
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