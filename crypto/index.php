<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Вероятность максимума или минимума в криптовалютах");
$APPLICATION->SetPageProperty("description", "Вероятность максимума или минимума в криптовалютах. Глубокий технический анализ крипторынка. Метрики в связке с классическим ТА. Инструменты для принятия взвешенных решений.");
$APPLICATION->SetPageProperty("keywords", "вероятность минимума, вероятность максимума, технический анализ криптовалют, анализ графиков, индикаторы для трейдинга");

use \Kimet\Trade\Application;

?>
<p>Данные предоставлены криптобиржей <a href="<?=Application::getEnvConfigParam("exmo.partnerLink")?>" target="_blank">EXMO.me</a></p>
<a href="#annotation" class="btn btn-sm btn-outline-secondary mb-3">Аннотация</a>
<div class="grid-container grid-crypto-container"></div>
<a name="annotation"></a>
<p>Индикатор показывает вероятность появления максимума или минимума в текущеее время.<br />1 - это самая высокая вероятность, но это не значит, что она стопроцентная. Принимать решения только Вам!</p>
<p>
    <div class="badge p-2 m-1 mt-0 bg-success">1.00</div> - вероятность максимума на графике.<br />
    <div class="badge p-2 m-1 mt-0 bg-danger">1.00</div> - вероятность минимума на графике.
</p>
<h2>Интервалы</h2>
<p>
    <div class="badge p-2 m-1 bg-secondary">M15</div> - 15-минутные интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">M30</div> - 30-минутные интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">H</div> - часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">2H</div> - 2-ух часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">4H</div> - 4-ух часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">D</div> - дневные интервалы<br />
</p>
<h2>Тренд</h2>
<p>
    <div class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></div> - тренд повыщение<br />
    <div class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></div> - тренд на понижение<br />
    <div class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></div> - возможная смена тренда с повышения на понижение<br />
    <div class="badge p-0"><i class="bi bi-arrow-down-right text-danger"><i class="bi bi-arrow-up-right text-success"></i></i></div> - возможная смена тренда с понижения на повыжение
</p>
<script type="text/javascript">
    $(document).ready(function() {

        function formatterPeriodCell(column, value) {

            var result = '<div class="d-inline-block">';
            if(value) {

                if(value.exmo_direction == 1) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></span>';
                else if(value.exmo_direction == -1) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if(value.exmo_direction > 0) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if(value.exmo_direction < 0) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';

                if(value.exmo_maximum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-success" style="margin-right: 8px!important;">' + value.exmo_maximum_value + '</div></div>';
                else if(value.exmo_minimum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-danger" style="margin-right: 8px!important;">' + value.exmo_minimum_value + '</div></div>';
                else result += '<div class="badge p-2 m-1 mt-0 bg-secondary" style="margin-right: 8px!important;">0.00</div></div>';
            }
            result += '</div>';
            return result;
        }

        function mobileFormatterPeriodCell(column, value) {
            var result = '<div class="d-inline-block text-nowrap">';
            if (value) {

                if (value.exmo_direction == 1) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></span>';
                else if (value.exmo_direction == -1) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if (value.exmo_direction > 0) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if (value.exmo_direction < 0) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';

                if (value.exmo_maximum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-success" style="margin-right: 8px!important;">' + column.title + ': ' + value.exmo_maximum_value + '</div></div>';
                else if (value.exmo_minimum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-danger" style="margin-right: 8px!important;">' + column.title + ': ' + value.exmo_minimum_value + '</div></div>';
                else result += '<div class="badge p-2 m-1 mt-0 bg-secondary" style="margin-right: 8px!important;">' + column.title + ': 0.00</div></div>';
            }
            result += '</div>';
            return result;
        }

        const grid = new Grid({
            container: $(".grid-crypto-container")[0],
            columns: [
                {
                    field: 'name',
                    title: 'Название',
                    width: '120px',
                    minWidth: 120,
                    align: 'left',
                    sortable: true,
                    filterable: false,
                    formatter: (value, row) => '<a href="/crypto/ticker/' + row.code + '/" class="link"><strong>' + value + '</strong></a>',
                    mobileFormatter: (value, row) => '<a href="/crypto/ticker/' + row.code + '/" class="link text-nowrap" style="margin-right: 20px;"><strong>' + value + '</strong></a>'
                },
                {
                    field: 'M15',
                    title: 'M15',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                },
                {
                    field: 'M30',
                    title: 'M30',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                },
                {
                    field: 'M60',
                    title: 'H',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                },
                {
                    field: 'M120',
                    title: '2H',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                },
                {
                    field: 'M240',
                    title: '4H',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                },
                {
                    field: 'D',
                    title: 'D',
                    minWidth: 70,
                    formatter: (value, row, index, column) => {
                        return formatterPeriodCell(column, value);
                    },
                    mobileFormatter: (value, row, index, column) => {
                        return mobileFormatterPeriodCell(column, value);
                    }
                }
            ],
            mobileBreakpoint: 992,
            pageSize: 50,
            showSearch: false,
            showFilters: false,
            responsive: false,
            mobileWrap: true,
            onRowClick: (row, index, event) => {
            },
            cellRenderers: {}
        });

        $(document).ready(function() {
            $.ajax({
                url: '/crypto/ajax/grids/probability.price.extremums.php',
                success: function (data) {
                    // Загрузка данных
                    grid.loadData(data, false, function() {

                        $(".grid-row").click(function () {

                            if($(this).find(".link").length) location.href = $(this).find(".link").attr("href");
                        });
                    });
                }
            });
        });
    });
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>