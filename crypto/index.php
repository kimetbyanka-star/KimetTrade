<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Сигналы криптовалют: вероятность разворота цены");
$APPLICATION->SetPageProperty("description", "Онлайн-индикатор вероятности достижения максимумов и минимумов по 89 криптовалютам. Данные на таймфреймах от 15 минут до дня. Помощь в поиске точек входа для трейдеров.");
$APPLICATION->SetPageProperty("keywords", "криптовалюты, сигналы криптовалют, вероятность максимума, вероятность минимума, точки входа, уровни разворота, индикатор криптовалют, анализ рынка, exmo, биткоин сигналы, эфириум прогноз");

use \Kimet\Trade\Application;

?>
<div class="alert alert-danger">В даный момент биржа EXMO.me работает нестабильно.<br />Данные могут не отражать реальную картину.</div>
<div class="row justify-content-between">
    <div class="col-8 d-inline">
        <div class="d-flex">
            <div style="margin-right: 12px; line-height: 15px; font-size: 0.9rem;"><small>Данные предоставлены<br />криптобиржей</small></div>
            <div><a href="<?=Application::getEnvConfigParam("exmo.partnerLink")?>" class="btn btn-sm btn-outline-secondary mb-3" target="_blank">EXMO.me</a></div>
        </div>
    </div>
    <div class="col-4">
        <div class="d-flex flex-row-reverse">
            <div><a data-bs-toggle="modal" data-bs-target="#annotation" class="btn btn-sm btn-outline-secondary mb-3">Аннотация</a></div>
        </div>
    </div>
</div>

<div class="grid-container grid-crypto-container"></div>

<div id="annotation" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Аннотация</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Индикатор показывает вероятность появления максимума или минимума в текущеее время. Диапазон [0, 1].</p>
                <p>При индикаторе равном <strong>1.00</strong> не означает, что вероятность стопроцентная. Принимать решения только Вам!</p>
                <p>
                <div class="d-flex align-items-center">
                    <div><div class="badge p-2 m-3 bg-success">0.95</div></div>
                    <div style="line-height: 20px"><small>Вероятность максимума на графике, т.е. цена развернется с увеличения на поднижение.</small></div>
                </div>
                <br />
                <div class="d-flex align-items-center">
                    <div><div class="badge p-2 m-3 bg-danger">0.75</div></div>
                    <div style="line-height: 20px"><small>Вероятность минимума на графике, т.е. цена развернется в понижения на повышение.</small></div>
                </div>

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
                <h2>Цена</h2>
                <p>Приращение цены указывается от последнего максимума/минимума.</p>
            </div>
        </div>
    </div>
</div>
<p>Операции с финансовыми инструментами и криптовалютами связаны с высоким уровнем риска. Вы можете потерять часть вложенных средств или весь инвестированный капитал, поэтому данный вид деятельности подходит не каждому инвестору. Рынок криптовалют отличается крайней волатильностью: цены подвержены резким колебаниям под влиянием новостей, изменений в законодательстве и политической обстановки. Использование маржинальной торговли дополнительно увеличивает финансовые риски.</p>
<p>Перед началом работы необходимо ознакомиться со всеми возможными рисками и издержками, оценить свои инвестиционные цели, реальный опыт и готовность к потерям. При необходимости проконсультируйтесь с профессиональными специалистами.</p>
<p>Обратите внимание: информация на сайте может не всегда быть актуальной или точной. Представленные сведения носят ознакомительный характер и не предназначены для совершения сделок. Администрация сайта и поставщики данных не несут ответственности за убытки, возникшие в результате использования размещенной здесь информации.</p>
<script type="text/javascript">
    $(document).ready(function() {

        function formatterPeriodCell(column, value) {

            var result = '<div class="d-inline-block">';
            if(value) {

                if(value.exmo_direction == 1) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></span>';
                else if(value.exmo_direction == -1) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if(value.exmo_direction > 0) result += '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
                else if(value.exmo_direction < 0) result += '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';

                if(value.exmo_maximum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-success" style="margin-right: 0px!important;">' + value.exmo_maximum_value + '</div></div>';
                else if(value.exmo_minimum_value > 0) result += '<div class="badge p-2 m-1 mt-0 bg-danger" style="margin-right: 0px!important;">' + value.exmo_minimum_value + '</div></div>';
                else result += '<div class="badge p-2 m-1 mt-0 bg-secondary" style="margin-right: 0px!important;">0.00</div></div>';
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

        function loadGridData() {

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
        }

        function updateGridData() {

            $.ajax({
                url: '/crypto/ajax/grids/probability.price.extremums.php',
                success: function (data) {

                    grid.updateData(data);
                }
            });
        }

        function intervalUpdateGridData() {

            setTimeout(function() {

                updateGridData();
                intervalUpdateGridData();
            }, 1000 * 60);
        }

        const grid = new Grid({
            container: $(".grid-crypto-container")[0],
            columns: [
                {
                    field: 'name',
                    title: 'Название',
                    width: '120px',
                    mobileWidth: '50%',
                    minWidth: 120,
                    align: 'left',
                    sortable: true,
                    filterable: false,
                    formatter: (value, row) => '<a href="/crypto/ticker/' + row.code + '/" class="link"><strong>' + value + '</strong></a>',
                    mobileFormatter: (value, row) => '<a href="/crypto/ticker/' + row.code + '/" class="link text-nowrap" style="margin-right: 20px;"><strong>' + value + '</strong></a>'
                },
                {
                    field: 'price',
                    title: 'Цена',
                    width: '120px',
                    mobileWidth: '50%',
                    minWidth: 120,
                    align: 'right',
                    sortable: true,
                    filterable: false,
                    formatter: (value, row) => '<span class="text-nowrap fs-6"><strong>' + value + '</strong><sup class="text-' + (row.delta > 0 ? 'success' : 'danger') + '">&nbsp;' + (row.delta > 0 ? '+' + row.delta : row.delta) + '%</sup></span>',
                    mobileFormatter: (value, row) => '<span class="text-nowrap fs-6"><strong>' + value + '</strong><sup class="text-' + (row.delta > 0 ? 'success' : 'danger') + '">&nbsp;' + (row.delta > 0 ? '+' + row.delta : row.delta) + '%</sup></span>'
                },
                {
                    field: 'M15',
                    title: 'M15',
                    minWidth: 70,
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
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
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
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
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
                    headerClassName: 'grid-header-cell-period',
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
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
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
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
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
                    mobileWidth: '33%',
                    align: 'right',
                    mobileAlign: 'right',
                    headerClassName: 'grid-header-cell-period',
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

            loadGridData();
            intervalUpdateGridData();
        });
    });
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>