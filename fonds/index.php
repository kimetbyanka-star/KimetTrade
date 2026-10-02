<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
//$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Индекс информационного фона акций");
$APPLICATION->SetPageProperty("description", "Индекс информационного фона акций. Показатель, который оценивает тональность и насыщенность публикаций в СМИ и социальных сетях об определенной компании.");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");
?>
    <a href="#annotation" class="btn btn-sm btn-outline-secondary mb-3">Аннотация</a>
    <div class="grid-container grid-moex-container"></div>
    <a name="annotation"></a>
    <p>Сейчас используется: время жизни новости - 90 дней, период полузатухания - 7 дней</p>
    <h2>Индикаторы</h2>
    <p>
    <div class="badge p-2 m-1 mt-0 bg-success">M30: 1.00</div> - вероятность максимума на 30 минутном графике.<br />
    <div class="badge p-2 m-1 mt-0 bg-danger">M30: 1.00</div> - вероятность минимума на 30 минутном графике.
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

    <div id="tickerEventsModal" class="modal fade right">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">События</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ajax-ticker-events">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">

        const grid = new Grid({
            container: $(".grid-moex-container")[0],
            columns: [
                {
                    field: 'code',
                    title: 'Название',
                    width: '120px',
                    minWidth: 120,
                    align: 'left',
                    sortable: true,
                    filterable: false,
                    formatter: (value, row) => '<strong>' + value + '</strong><br />' + row.name + '<br />' + row.updatedDatetime,
                    mobileFormatter: (value, row, index, column) => '<div style="width: 160px;"><a href="/fonds/ticker/' + value + '/" class="link""><strong>' + row.name + '</strong></a></div><div class="text-nowrap">' + row.updatedDatetime + ' | #' + row.code + '</div>'
                },
                {
                    field: 'iif',
                    title: 'Новостной фон',
                    minWidth: 150,
                    formatter: (value, row) => '<div class="' + value.class + '">' + value.title + '<span class="number border border-info rounded-pill p-1 fs-7 text-black p-2">' + value.value + '</span></div>',
                    mobileFormatter: (value, row, index, column) => '<div class="' + value.class + ' m-2 mx-4">' + value.value + '</div>'
                },
                {
                    field: 'iifPlusRussia',
                    title: '+ Россия',
                    minWidth: 150,
                    formatter: (value, row) => '<div class="' + value.class + '">' + value.title + '<span class="number border border-info rounded-pill p-1 fs-7 text-black p-2">' + value.value + '</span></div>',
                    mobileFormatter: (value, row, index, column) => '<div class="' + value.class + ' m-2">Россия: ' + value.value + '</div>'
                },
                {
                    field: 'indicators',
                    title: 'Индикаторы',
                    minWidth: 350,
                    //row: true,
                    mobileRow: true,
                    //className: 'full-width',
                    formatter: (value, row) => {

                        var result = '';
                        if(value && value.length) {

                            value.forEach(function(item) {

                                var direction = '';
                                if(item.direction == 1) direction = '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></span>';
                                else if(item.direction == -1) direction = '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></span>';
                                else if(item.direction > 0) direction = '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
                                else if(item.direction < 0) direction = '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';

                                result += '<div class="d-inline-block">' + direction + '<div class="badge p-2 m-1 mt-0 ' + item.class + '" style="margin-right: 8px!important;">' + item.period + ': ' + item.rate + '</div></div>';
                            })
                        }

                        return result;
                    },
                    mobileFormatter: (value, row) => {

                        var result = '';
                        if(value && value.length) {

                            value.forEach(function(item) {

                                var direction = '';
                                if(item.direction == 1) direction = '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i></span>';
                                else if(item.direction == -1) direction = '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i></span>';
                                else if(item.direction > 0) direction = '<span class="badge p-0"><i class="bi bi-arrow-up-right text-success"></i><i class="bi bi-arrow-down-right text-danger"></i></span>';
                                else if(item.direction < 0) direction = '<span class="badge p-0"><i class="bi bi-arrow-down-right text-danger"></i><i class="bi bi-arrow-up-right text-success"></i></span>';

                                result += '<div class="d-inline-block">' + direction + '<div class="badge p-2 m-1 mt-0 ' + item.class + '" style="margin-right: 8px!important;">' + item.period + ': ' + item.rate + '</div></div>';
                            })
                        }

                        return result;
                    },
                },
                {
                    field: 'actions',
                    title: 'Действия',
                    width: '150px',
                    align: 'center',
                    formatter: (_, row) => '<a href="/fonds/ticker/' + row.code + '/" class="btn btn-sm btn-outline-success link d-block">Подробнее</a>' + (row.events > 0 ? '<a href="#" data-ajax-href="/fonds/ajax/events/?code=' + row.code + '" class="btn btn-sm btn-outline-secondary link ajax-ticker-events-modal d-block mt-2" data-bs-toggle="modal" data-bs-target="#tickerEventsModal">События: ' + row.nowEvents + ' / ' + row.events + '</a>' : ''),
                    hiddenMobile: true
                    //mobileFormatter: (_, row) => '<a href="/fonds/ticker/' + row.code + '/" class="btn btn-sm btn-outline-secondary">...</a>'
                }
            ],
            mobileBreakpoint: 992,
            pageSize: 50,
            showSearch: false,
            showFilters: false,
            responsive: true,
            onRowClick: (row, index, event) => {
            },
            cellRenderers: {}
        });

        $(document).ready(function() {
            $.ajax({
                url: '/fonds/ajax/grids/iif.index.php',
                success: function (data) {
                    // Загрузка данных
                    grid.loadData(data, false, function() {

                        $(".grid-row").click(function () {

                            if($(this).find(".link").length) location.href = $(this).find(".link").attr("href");
                        });

                        $(".ajax-ticker-events-modal").click(function() {

                            $.ajax({
                                url: $(this).data('ajax-href'),
                                success: function (data) {

                                    if(data.success) {

                                        var html = '';
                                        if(data.events && data.events.length) {

                                            data.events.forEach(function(item) {

                                                html += '<div class="ticker-event-item border-bottom mb-2 pb-2">';
                                                html += '<div class="date d-flex justify-content-between"><div>' + item.date + '</div></div>';
                                                html += '<div class="content">' + item.content + '</div>';
                                                html += '</div>';
                                            });
                                        } else {
                                            html = '<p>Событий нет</p>';
                                        }

                                        $(".ajax-ticker-events").html(html);
                                    }
                                }
                            });

                            return false;
                        });
                    });
                }
            });
        });

    </script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>