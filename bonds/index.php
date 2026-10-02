<?

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
//$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Облигации ММВБ");
$APPLICATION->SetPageProperty("description", "Облигации ММВБ");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");

$sectionCode = trim($_REQUEST["section"]);
$error404 = true;

$iblockId = Application::getEnvConfigParam("moex.iblocks.tickers");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

if(empty($sectionCode)) {

    LocalRedirect("/bonds/ofz/", false, "301 Moved permanently");
    die();
}

$sections = [];
$sectionObjects = $entity::getList([
    "select" => ["*"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "ACTIVE" => "Y",
        "IBLOCK_SECTION_ID" => 5204
    ],
    "order" => ["SORT" => "ASC"]
])->fetchCollection();
foreach ($sectionObjects as $sectionObject) {

    $sections[$sectionObject->getCode()] = $sectionObject;
}

if(array_key_exists($sectionCode, $sections)) {

    $section = $sections[$sectionCode];
    $error404 = false;

    $ipropValues = new \Bitrix\Iblock\InheritedProperty\SectionValues(
        $iblockId,
        $section->getId()
    );

    $seoProps = $ipropValues->getValues();

    if($seoProps['SECTION_PAGE_TITLE'] || $seoProps['SECTION_META_TITLE']) $APPLICATION->SetTitle($seoProps['SECTION_PAGE_TITLE'] ? $seoProps['SECTION_PAGE_TITLE'] : $seoProps['SECTION_META_TITLE']);
    if($seoProps['SECTION_META_TITLE']) $APPLICATION->SetPageProperty('title', $seoProps['SECTION_META_TITLE']);
    if($seoProps['SECTION_META_DESCRIPTION']) $APPLICATION->SetPageProperty('description', $seoProps['SECTION_META_DESCRIPTION']);
    if($seoProps['SECTION_META_KEYWORDS']) $APPLICATION->SetPageProperty('keywords', $seoProps['SECTION_META_KEYWORDS']);

    $APPLICATION->AddChainItem(
        $section->getName(),
        "/bonds/".$section->getCode()."/"
    );
?>
<ul class="nav nav-pills mb-3">
    <?php foreach ($sections as $sectionItem) { ?>
        <li class="nav-item me-2">
            <a class="nav-link <?=($sectionItem->getCode() == $section->getCode() ? "active" : "")?>" href="/bonds/<?=$sectionItem->getCode()?>/"><?=$sectionItem->getName()?></a>
        </li>
    <?php } ?>
</ul>
<div class="grid-container grid-moex-container grid-small-text"></div>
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
                formatter: (value, row, index, column) => '<div><strong>' + row.name + '</strong></div><div class="text-nowrap">' + row.code + '</div>' + (row.floatingCoupon ? '<span class="alert alert-danger p-0 ps-2 pe-2">ПК</span>' : ''),
                mobileFormatter: (value, row, index, column) => '<div style="width: 160px;"><strong>' + row.name + '</strong></div><div class="text-nowrap">' + row.code + '</div>' + (row.floatingCoupon ? '<span class="alert alert-danger p-0 ps-2 pe-2">ПК</span>' : '')
                //formatter: (value, row, index, column) => '<div><a href="' + row.url + '" class="link""><strong>' + row.name + '</strong></a></div><div class="text-nowrap">' + row.code + '</div>' + (row.floatingCoupon ? '<span class="alert alert-danger p-0 ps-2 pe-2">ПК</span>' : ''),
                //mobileFormatter: (value, row, index, column) => '<div style="width: 160px;"><a href="' + row.url + '" class="link""><strong>' + row.name + '</strong></a></div><div class="text-nowrap">' + row.code + '</div>' + (row.floatingCoupon ? '<span class="alert alert-danger p-0 ps-2 pe-2">ПК</span>' : '')
            },
            {
                field: 'placementDate',
                title: 'Размещение',
                minWidth: 90,
                align: 'left',
                sortable: true,
                filterable: false,
                formatter: (value, row, index, column) => value,
                mobileFormatter: (value, row, index, column) => value,
            },
            {
                field: 'repaymentDate',
                title: 'Погашение',
                minWidth: 90,
                align: 'left',
                sortable: true,
                filterable: false,
                formatter: (value, row, index, column) => value + '<br /><strong>' + row.repaymentYears + '</strong> год',
                mobileFormatter: (value, row, index, column) => value + '<br /><strong>' + row.repaymentYears + '</strong> год',
            },
            {
                field: 'profitabilityCurrent',
                title: 'Дох., %',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'profitabilityCoupon',
                title: 'Купон. дох., %',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'ytm',
                title: 'YTM',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'price',
                title: 'Цена, %',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'volume',
                title: 'Объем, млн. руб.',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'coupon',
                title: 'Купон, руб.',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'freqPayments',
                title: 'Купонов в год',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'nkd',
                title: 'НКД, руб.',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'duration',
                title: 'Дюрация, лет',
                align: 'left',
                sortable: true,
                filterable: false
            },
            {
                field: 'couponDate',
                title: 'Дата купона',
                minWidth: 90,
                align: 'left',
                sortable: true,
                filterable: false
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
            url: '/bonds/ajax/grids/list.php?code=<?=$section->getCode()?>',
            success: function (data) {
                // Загрузка данных
                grid.loadData(data.items, false, function() {

                    $(".grid-row").click(function () {

                        if($(this).find(".link").length) location.href = $(this).find(".link").attr("href");
                    });
                });
            }
        });
    });

</script>
<?php }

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

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>