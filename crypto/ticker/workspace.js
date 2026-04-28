class WorkspaceCryptoTicker {
    constructor(selector) {

        this.block = $(selector);
        this.updateChartForm = this.block.find('.update-chart-form');
        this.indicatorValues = this.block.find('.indicator-values');
        this.tickerDescription = this.block.find('.ticker-description');
        this.pageActions = this.block.find('.page-actions');
        this.highchartsContainer = this.block.find('.highcharts-container');

        this.date = new Date();
        this.offset = this.date.getTimezoneOffset();

        Highcharts.setOptions({
            time: {
                timezoneOffset: this.offset
            }
        });
    }

    init() {

        this.initUpdateChartForm();
    }

    start() {

        this.updateChartForm.submit();
    }

    initUpdateChartForm() {

        var _this = this;

        this.updateChartForm.find('input').change(function () {

            $(this).parents("form").submit();
        });

        this.updateChartForm.submit(function () {

            $.ajax({
                url: $(this).attr("action"),
                type: "POST",
                dataType: "json",
                data: {
                    code: $(this).find("input[name=code]").val(),
                    period: $(this).find("input[name=period]:checked").val()
                },
                success: function (data) {

                    _this.displayChart(data);
                },
                cache: false
            });

            return false;
        });
    }

    displayIndicator(indicator) {

        if(indicator.code == "exmo_direction") {

            if(indicator.value == 1) return '<span class="badge badge-value border-secondary border border-1"><i class="bi bi-arrow-up-right text-success"></i></span>';
            else if(indicator.value == -1) return '<span class="badge badge-value border-secondary border border-1"><i class="bi bi-arrow-down-right text-danger"></i></span>';
            else if(indicator.value > 0) return '<span class="badge badge-value border-secondary border border-1"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
            else if(indicator.value < 0) return '<span class="badge badge-value border-secondary border border-1"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';


        } else {

            return '<div class="badge badge-value ' + (indicator.value > 0 ? "bg-success" : (indicator.value < 0 ? "bg-danger" : "bg-secondary")) + '">' + indicator.value + '</div>';
        }

        return "";
    }

    displayChart(data) {

        var _this = this;

        _this.indicatorValues.html("");
        data.acrtualIndicators.forEach(function (indicator) {
            var indicatorHtml = '<div class="d-flex align-items-center value mb-2"><div class="name cursor-pointer" data-toggle="tooltip" data-code="' + indicator.code + '">' +
                (indicator.description ? '<i class="bi bi-question-square"></i>&nbsp;' : '') +
                indicator.name + ': </div>' +
                _this.displayIndicator(indicator) +
                '</div>';

            _this.indicatorValues.append(indicatorHtml);
        });

        _this.tickerDescription.find(".dynamic").html("");
        data.acrtualIndicators.forEach(function (indicator) {
            if (indicator.description) {
                _this.indicatorValues.find('[data-toggle="tooltip"][data-code="' + indicator.code + '"]').tooltip({
                    placement: 'bottom',
                    title: indicator.description,
                    html: true
                });
                _this.tickerDescription.find(".dynamic").append(indicator.description);
            }
        });

        _this.pageActions[0].dataset.request = data.actionsRequest;

        var chart = Highcharts.chart(_this.highchartsContainer.attr('id'), {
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
    }
}