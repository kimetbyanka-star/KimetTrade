<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Индекс информационного фона акций");
$APPLICATION->SetPageProperty("description", "Индекс информационного фона акций. Показатель, который оценивает тональность и насыщенность публикаций в СМИ и социальных сетях об определенной компании.");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");
?>
    <div class="grid-container grid-moex-container"></div>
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
    <script type="text/javascript">

        const grid = new Grid({
            container: $(".grid-moex-container")[0],
            columns: [
                {
                    field: 'code',
                    title: 'Название',
                    width: '90px',
                    minWidth: 90,
                    align: 'left',
                    sortable: true,
                    filterable: false,
                    formatter: (value, row) => '<strong>' + value + '</strong><br />' + row.name + '<br />' + row.updatedDatetime,
                    mobileFormatter: (value, row, index, column) => '<div style="width: 160px;"><a href="/fonds/ticker/' + row.code + '/" class="link""><strong>' + value + '</strong></a></div><div class="text-nowrap">' + row.updatedDatetime + ' | #' + row.code + '</div>'
                },
                {
                    field: 'iif',
                    title: 'Новостной фон',
                    minWidth: 200,
                    formatter: (value, row) => '<div class="' + value.class + '">' + value.title + '<span class="number border border-info rounded-pill p-1 fs-7 text-black p-2">' + value.value + '</span></div>',
                    mobileFormatter: (value, row, index, column) => '<div class="' + value.class + ' m-2 mx-4">' + value.value + '</div>'
                },
                {
                    field: 'iifPlusRussia',
                    title: '+ Россия',
                    minWidth: 200,
                    formatter: (value, row) => '<div class="' + value.class + '">' + value.title + '<span class="number border border-info rounded-pill p-1 fs-7 text-black p-2">' + value.value + '</span></div>',
                    mobileFormatter: (value, row, index, column) => '<div class="' + value.class + ' m-2">Россия: ' + value.value + '</div>'
                },
                {
                    field: 'indicators',
                    title: 'Индикаторы',
                    minWidth: 200,
                    mobileRow: true,
                    //className: 'full-width',
                    formatter: (value, row) => {

                        var result = '';
                        if(value && value.length) {

                            value.forEach(function(item) {

                                result += '<div class="badge p-2 m-1 mt-0 ' + item.class + '">' + item.period + ': ' + item.rate + '</div>';
                            })
                        }

                        return result;
                    },
                    mobileFormatter: (value, row) => {

                        var result = '';
                        if(value && value.length) {

                            value.forEach(function(item) {

                                result += '<div class="badge p-2 m-1 mt-0 ' + item.class + '">' + item.period + ': ' + item.rate + '</div>';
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
                    formatter: (_, row) => '<a href="/fonds/ticker/' + row.code + '/" class="btn btn-sm btn-outline-secondary link">Подробнее</a>',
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
                            location.href = $(this).find(".link").attr("href");
                        });
                    });
                }
            });
        });

    </script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>