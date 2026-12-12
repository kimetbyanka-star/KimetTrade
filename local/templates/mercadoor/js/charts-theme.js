// Единая тема графиков Highcharts: минимализм, тонкие линии, спокойные цвета.
// Применяется сразу после загрузки Highcharts; настройки конкретного графика важнее темы.
(function () {
    const FONT = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
    const MUTED = '#6f819a';
    const LINE = '#d5dfeb';

    const theme = {
        colors: ['#0e5196', '#14a3b8', '#4f5fd6', '#e07a1f', '#16a34a', '#9aa7b8'],
        chart: {
            backgroundColor: 'transparent',
            style: {fontFamily: FONT},
            spacing: [12, 8, 8, 4],
            animation: {duration: 500}
        },
        title: {
            align: 'left',
            style: {fontSize: '15px', fontWeight: '600', color: '#1d2733'}
        },
        subtitle: {align: 'left', style: {color: MUTED, fontSize: '12px'}},
        credits: {enabled: false},
        xAxis: {
            lineColor: LINE,
            tickColor: LINE,
            tickLength: 4,
            crosshair: {width: 1, color: '#b8c3d1', dashStyle: 'Dash'},
            labels: {style: {color: MUTED, fontSize: '12px'}}
        },
        yAxis: {
            gridLineColor: '#eef1f5',
            gridLineWidth: 1,
            lineWidth: 0,
            tickWidth: 0,
            title: {style: {color: MUTED, fontSize: '12px', fontWeight: '500'}},
            labels: {style: {color: MUTED, fontSize: '12px'}}
        },
        legend: {
            itemStyle: {color: '#46515f', fontSize: '12px', fontWeight: '500'},
            itemHoverStyle: {color: '#0e5196'},
            itemHiddenStyle: {color: '#b8c3d1'},
            symbolRadius: 2
        },
        tooltip: {
            backgroundColor: 'rgba(255, 255, 255, .97)',
            borderColor: LINE,
            borderRadius: 8,
            borderWidth: 1,
            shadow: {color: 'rgba(14, 55, 105, .18)', offsetX: 0, offsetY: 4, width: 12},
            padding: 10,
            style: {color: '#1d2733', fontSize: '12px'}
        },
        plotOptions: {
            series: {
                animation: {duration: 600},
                states: {hover: {lineWidthPlus: 0}},
                marker: {radius: 3, symbol: 'circle', lineWidth: 2, lineColor: '#fff', states: {hover: {radius: 5}}}
            },
            line: {lineWidth: 2.5},
            spline: {lineWidth: 2.5},
            area: {lineWidth: 2.5, fillOpacity: 0.1},
            areaspline: {lineWidth: 2.5, fillOpacity: 0.1},
            column: {borderWidth: 0, borderRadius: 3},
            bar: {borderWidth: 0, borderRadius: 3},
            pie: {borderWidth: 2, borderColor: '#fff'}
        },
        navigation: {
            buttonOptions: {symbolStroke: MUTED, theme: {fill: 'transparent', states: {hover: {fill: '#eef1f5'}, select: {fill: '#eaf1f9'}}}}
        },
        lang: {resetZoom: 'Сбросить масштаб'},
        resetZoomButton: {theme: {fill: '#fff', stroke: LINE, r: 6, style: {color: '#0e5196', fontSize: '12px'}}}
    };

    let applied = false;
    function apply() {
        if (applied || !window.Highcharts || typeof window.Highcharts.setOptions !== 'function') return;
        applied = true;
        window.Highcharts.setOptions(theme);
    }

    // Тема ставится в момент появления Highcharts, до создания первого графика
    let stored = window.Highcharts;
    try {
        Object.defineProperty(window, 'Highcharts', {
            configurable: true,
            get: () => stored,
            set: (value) => { stored = value; apply(); }
        });
    } catch (e) { /* запасной вариант ниже */ }

    document.addEventListener('DOMContentLoaded', apply);
    window.addEventListener('load', apply);
    apply();
})();
