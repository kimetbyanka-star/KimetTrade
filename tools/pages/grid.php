<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Индекс информационного фона акций");
$APPLICATION->SetPageProperty("description", "Индекс информационного фона акций. Показатель, который оценивает тональность и насыщенность публикаций в СМИ и социальных сетях об определенной компании.");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");
?>
<div class="grid-container grid-moex-container"></div>
<p>Сейчас используется: время жизни новости - 90 дней, период полузатухания - 7 дней</p>
<script type="text/javascript">

    const grid = new Grid({
        container: $(".grid-moex-container")[0],
        columns: [
            {
                field: 'code',
                title: '#',
                width: '90px',
                minWidth: 90,
                align: 'center',
                sortable: true,
                filterable: false,
                hiddenMobile: true,
                formatter: (value, row) => '<strong>' + value + '</strong>'
            },
            {
                field: 'name',
                title: 'Название',
                width: '150px',
                minWidth: 150,
                mobileWidth: '50%',
                sortable: true,
                filterable: false,
                mobileFormatter: (value, row, index, column) => '<div style="width: 200px;"><a href="/fonds/ticker/' + row.code + '/"><strong>' + value + '</strong></a></div><div class="text-nowrap">' + row.updatedDatetime + ' | #' + row.code + '</div>'
            },
            {
                field: 'updatedDatetime',
                title: 'Обновлено',
                width: '120px',
                minWidth: 120,
                hiddenMobile: true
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
                title: 'Новостной фон + Россия',
                minWidth: 200,
                formatter: (value, row) => '<div class="' + value.class + '">' + value.title + '<span class="number border border-info rounded-pill p-1 fs-7 text-black p-2">' + value.value + '</span></div>',
                mobileFormatter: (value, row, index, column) => '<div class="' + value.class + ' m-2">' + value.value + '</div>'
            }
        ],
        mobileBreakpoint: 992,
        pageSize: 50,
        showSearch: false,
        showFilters: false,
        responsive: true,
        onRowClick: (row, index, event) => {
        },
        cellRenderers: {
            'status': (value, row) => {
                const colors = {
                    active: 'green',
                    inactive: 'red',
                    pending: 'orange'
                };
                return `<span style="color: ${colors[value]}">● ${value}</span>`;
            }
        }
    });

    // Динамическое обновление колонок
    grid.setColumns([
        ...grid.columns,
        {
            field: 'actions',
            title: 'Действия',
            width: '150px',
            align: 'center',
            formatter: (_, row) => '<a href="/fonds/ticker/' + row.code + '/" class="btn btn-sm btn-outline-secondary">Подробнее</a>',
            hiddenMobile: true
            //mobileFormatter: (_, row) => '<a href="/fonds/ticker/' + row.code + '/" class="btn btn-sm btn-outline-secondary">...</a>'
        }
    ]);

    $(document).ready(function() {
        $.ajax({
            url: '/fonds/ajax/grids/iif.index.php',
            success: function (data) {
                // Загрузка данных
                grid.loadData(data);
            }
        });
    });

</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>