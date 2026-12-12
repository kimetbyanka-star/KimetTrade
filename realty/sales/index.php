<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;
use \Bitrix\Main\Page\Asset;

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

Asset::getInstance()->addJs("/realty/sales/workspace.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/realty-sales.css");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.js");
Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.css");

Asset::getInstance()->addJs("/local/templates/mercadoor/js/zoneslider.js");

Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/lightgallery/css/lightgallery-bundle.css");
//Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.umd.js");
Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.min.js");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/imask/imask.js");

Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/noUiSlider/dist/nouislider.css");
Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/noUiSlider/dist/nouislider.js");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/plugins/thumbnail/lg-thumbnail.min.js");
Asset::getInstance()->addJs("https://www.google.com/recaptcha/api.js?render=".Application::getEnvConfigParam('google.captcha.siteKey'));

if($APPLICATION->GetCurDir() == "/realty/sales/") {
    LocalRedirect("/realty/sales/moskva-gorod/moskva/");
    die();
}

$isAjax = false;
if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $isAjax = true;
    $APPLICATION->RestartBuffer();
}

if($_REQUEST["filter"] == "Y") {

    $_SESSION["realty_sales_filter"][intval($_REQUEST["cityId"])] = [
        "nameObject" => trim($_REQUEST["nameObject"]),
        "nameDeveloper" => trim($_REQUEST["nameDeveloper"]),
        "avgPriceMin" => intval(preg_replace("/[^\d]+/iu", "", $_REQUEST["avgPriceMin"])),
        "avgPriceMax" => intval(preg_replace("/[^\d]+/iu", "", $_REQUEST["avgPriceMax"])),
        "checkSaleObjects" => ($_REQUEST["checkSaleObjects"] == "Y")
    ];

} else if($_REQUEST["filter"] == "N") {

    unset($_SESSION["realty_sales_filter"][intval($_REQUEST["cityId"])]);
}

$region = trim($_REQUEST["region"]);
$city = trim($_REQUEST["city"]);

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

$error404 = true;
$regionObject = null;
$cityObject = null;

if($region) {

    $regionObject = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL", "UF_MIN_PRICE", "UF_MAX_PRICE"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "CODE" => $region
        ],
    ])->fetchObject();
}

if($regionObject && $regionObject->getUfIsCity()) {

    $cityObject = $regionObject;

} else if($city) {

    $cityObject = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL", "UF_MIN_PRICE", "UF_MAX_PRICE"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "CODE" => $city
        ],
    ])->fetchObject();
}

if($regionObject && $cityObject) {

    $arTitles = [];

    /*if(!$regionObject->getUfIsCity()) $arTitles = [$regionObject->getName(), $cityObject->getName()];
    else */
    if($cityObject->get("UF_R_NAME")) $arTitles[] = $cityObject->get("UF_R_NAME");
    else $arTitles[] = $cityObject->getName();

    if(!$USER->IsAdmin()) \Kimet\Trade\Repository\Realty\ViewsRepository::touch($cityObject->getId());

    $regionObjects = $entity::getList([
        "select" => ["*", "UF_URL", "UF_IS_CITY"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "DEPTH_LEVEL" => 1,
            "UF_VISIBLE" => true
        ],
        "order" => ["NAME" => "ASC"]
    ])->fetchCollection();

    $cityObjects = $entity::getList([
            "select" => ["*", "UF_URL", "UF_IS_CITY"],
            "filter" => [
                    "IBLOCK_ID" => $iblockId,
                    "IBLOCK_SECTION_ID" => $regionObject->getId(),
                    "UF_VISIBLE" => true
            ],
            "order" => ["NAME" => "ASC"]
    ])->fetchCollection();

?>
<?php
$ids = [];
$filter = [
        'STATUS.VALUE' => 2056,
        'IBLOCK_SECTION_ID' => $cityObject->getId()
];

$activeFilterCnt = 0;
$filterData = [];
if($_SESSION["realty_sales_filter"] && array_key_exists($cityObject->getId(), $_SESSION["realty_sales_filter"])) {

    $filterData = $_SESSION["realty_sales_filter"][$cityObject->getId()];

    if($filterData["nameObject"]) $filter['%NAME'] = $filterData["nameObject"];
    if($filterData["nameDeveloper"]) $filter['%DEVELOPER.ELEMENT.NAME'] = $filterData["nameDeveloper"];
    if($filterData["avgPriceMin"] > 0) $filter['>=AVG_PRICE.VALUE'] = $filterData["avgPriceMin"];
    if($filterData["avgPriceMax"] > 0) $filter['<=AVG_PRICE.VALUE'] = $filterData["avgPriceMax"];
    if($filterData["checkSaleObjects"]) $filter['>ELEM_LIVING_SALE_CNT.VALUE'] = 0;

    if(mb_strlen($filterData["nameObject"]) > 0) $activeFilterCnt++;
    if(mb_strlen($filterData["nameDeveloper"]) > 0) $activeFilterCnt++;
    if($filterData["avgPriceMin"] > 0 || $filterData["avgPriceMax"] > 0) $activeFilterCnt++;
    if($filterData["checkSaleObjects"]) $activeFilterCnt++;
}

$realtyObjectsListUseCase = new \Kimet\UseCase\Realty\RealtyObjectsList($filter, ["SORT" => "ASC"], ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT', 'TITLE', 'AI_RATE_MIN'], 50);
$realtyObjectsList = $realtyObjectsListUseCase->getList();

$realtyObjectsCollection = $realtyObjectsList->fetchCollection();
foreach($realtyObjectsCollection as $realtyObject) $ids[] = $realtyObject->getId();

$stats = [];
$prevStats = [];
//\COption::SetOptionString("kimet",  "prev_start_stat_date", "28.02.2026");
$startStatDate = \COption::GetOptionString("kimet",  "start_stat_date", "");
$prevStartStatDate = \COption::GetOptionString("kimet",  "prev_start_stat_date", "");
if(empty($startStatDate)) {

    $startStat = RealtyObjectsStatTable::getList([
            "select" => ["UF_DATE"],
            "filter" => ["UF_BLOCK" => "sales"],
            "order" => ["UF_DATE" => "DESC"],
            "limit" => 1
    ])->fetchObject();
    if($startStatDate = $startStat->getUfDate()->format("d.m.Y"))
        \COption::SetOptionString("kimet",  "start_stat_date", $startStatDate);
}

if($startStatDate) {

    $statObjects = RealtyObjectsStatTable::getList([
            "filter" => ["UF_DATE" => $startStatDate, "UF_BLOCK" => "sales", "UF_OBJECT" => $ids],
    ])->fetchCollection();
    foreach ($statObjects as $statObject) {

        $stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
    }

    $statObjects = RealtyObjectsStatTable::getList([
            "filter" => ["UF_DATE" => $prevStartStatDate, "UF_BLOCK" => "sales", "UF_OBJECT" => $ids]
    ])->fetchCollection();
    foreach ($statObjects as $statObject) {

        $prevStats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
    }
}

/*$totalApartmentsAggRealised = 0;
foreach($realtyObjectsCollection as $realtyObject) {

    $stat = $stats[$realtyObject->getId()];
    $prevStat = $prevStats[$realtyObject->getId()];
    if($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"]) $totalApartmentsAggRealised += ($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"]);
}*/

// $ids
$photosByObjects = [];
$photosCollection = RealtyObjectsPhotosTable::getList([
        "filter" => ["UF_OBJECT_ID" => $ids]
])->fetchCollection();
foreach($photosCollection as $photo) {

    $photosByObjects[$photo->getUfObjectId()][] = $photo;
}

$arStats = json_decode($cityObject->getUfStats(), true);
$arPrevStats = json_decode($cityObject->getUfPrevStats(), true);

if(count($ids)) {
    $commentStatData = [];
    $commentStat = \Kimet\Trade\Entities\Content\CommentsStatTable::getList([
            "filter" => [
                    "UF_ENTITY_TYPE" => "iblock-element",
                    "UF_ENTITY_ID" => $ids
            ]
    ])->fetchCollection();

    foreach ($commentStat as $itemStat) {

        $commentStatData[$itemStat->getUfEntityId()] = $itemStat->getUfCntComments();
    }
}

$nav = $realtyObjectsListUseCase->getNav();

$APPLICATION->SetTitle("Квартиры новостройки ".implode(", ", $arTitles).". Цены, динамика рынка, анализ продаж.".($nav->getCurrentPage() > 1 ? " Страница ".$nav->getCurrentPage()."." : ""));
$APPLICATION->SetPageProperty("h1", "Новостройки ".implode(", ", $arTitles));
$APPLICATION->SetPageProperty("keywords", "статистика продаж новостроек, новостройки ".implode(", ", $arTitles).", рынок недвижимости ".implode(", ", $arTitles).", цены на квартиры в новостройках, аналитика новостроек, процент проданных квартир, динамика продаж ЖК, средняя цена квадратного метра, рейтинг ЖК ".implode(", ", $arTitles).", данные по новостройкам, ЖК ".implode(", ", $arTitles)." ".date("Y"));
$APPLICATION->SetPageProperty("description", "Актуальная статистика продаж новостроек ".implode(", ", $arTitles).": средняя цена ".number_format($arStats["avgPrice"], 0, '.', ' ')." руб., % проданных квартир - ".$arStats["apartmentsAggPerc"]."%, данные по ".Application::plural($arStats["cntObjects"], ['дому', 'домам', 'домам'], true)." и динамика по каждому ЖК. Подробный анализ рынка.".($nav->getCurrentPage() > 1 ? " Страница ".$nav->getCurrentPage()."." : ""));

?>
        <?php if(!$isAjax) { ?>
        <div class="workspace-realty">
            <div class="d-flex justify-content-between">
            <div class="row row-cols-auto">
                <div class="col" style="margin-bottom: 4px;">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            <?=$regionObject->getName()?>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="max-height:200px; overflow-y:auto;">
                            <?php foreach ($regionObjects as $item) {

                                if($item->getId() == $regionObject->getId()) continue;

                                ?>
                            <li><a class="dropdown-item" href="<?=$item->getUfUrl()?>"><?=$item->getName()?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php if(count($cityObjects) > 0) { ?>
                <div class="col">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle mb-3" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            <?=$cityObject->getName()?>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="max-height:200px; overflow-y:auto;">
                            <?php foreach ($cityObjects as $item) {

                                if($item->getId() == $cityObject->getId()) continue;

                                ?>
                                <li><a class="dropdown-item" href="<?=$item->getUfUrl()?>"><?=$item->getName()?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php } ?>
                <div class="col">
                    <button class="btn btn-outline-success mb-2 ajax-objects-map" data-ajax-url="/realty/sales/ajax/map.objects.php?CID=<?=$cityObject->getId()?>" data-bs-toggle="modal" data-bs-target="#mapObjectsModal"><i class="bi bi-geo-alt-fill"></i> Объекты на карте</button>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-end">
                <button class="btn btn-sm btn-outline-success mb-3 text-nowrap d-flex align-items-center position-relative" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <?php if($activeFilterCnt > 0) { ?><div class="status-block" role="status">
                        <i class="bi bi-filter"></i>
                        <span class="status-block-count position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger"><?=$activeFilterCnt?></span>
                    </div><?php } else { ?><i class="bi bi-filter"></i><?php } ?>
                    <span class="ms-1">Фильтр</span>
                </button>
                <?php if($USER->IsAdmin()) { ?><button class="btn btn-sm btn-outline-success ms-2 mb-3 text-nowrap" data-bs-toggle="modal" data-bs-target="#sortModal"><i class="bi bi-sort-down"></i> Сортировка</button><?php } ?>
                <div class="d-flex ms-4">
                    <div style="margin-right: 12px; line-height: 15px; font-size: 0.9rem;"><small>Просмотры<br>за месяц</small></div>
                    <?php
                    $views = \Kimet\Trade\Repository\Realty\ViewsRepository::views($cityObject->getId());
                    ?>
                    <div style="padding-top: 3px;"><span class="btn btn-sm btn-outline-secondary mb-3" target="_blank"><?=($views ? $views->getUfViews() : 0)?></span></div>
                </div>
            </div>
        </div>
            <?php if(empty($filterData)) { ?>
            <div class="container p-0 mt-2 mb-3">
            <div class="row gy-4">
                <div class="col-12 col-md-4">
                    <div class="card widget-card realty-stat realty-stat-sales">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title d-flex justify-content-between mb-3">
                                        <span>В продаже</span>
                                        <button class="btn btn-sm btn-outline-success pt-0 pb-0 btn-ajax-highcharts-modal" data-id="<?= $cityObject->getId() ?>" data-type="city-sales" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" title="Показать график изменения за период" aria-label="Показать график"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></button>
                                    </h5>
                                    <h4 class="card-subtitle text-body-secondary m-0">
                                        <?php
                                        $rate = 0;
                                        if($arStats["cntObjects"] > 0) $rate = (1 - $arPrevStats["cntObjects"] / $arStats["cntObjects"]) * 100; ?>
                                        <?php if($arPrevStats && $rate != 0) { ?>
                                        <sup class="rate-badge <?=($rate > 0 ? 'is-up' : 'is-down')?>"><?=sprintf("%+.1f", $rate)?>%</sup><?=$arStats["cntObjects"]?>
                                        <?php } else { ?><?=$arStats["cntObjects"]?><?php } ?>
                                    домов</h4>
                                </div>
                                <div class="col-4">
                                    <div class="d-flex justify-content-end">
                                        <div class="lh-1 text-white bg-info rounded-circle p-3 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-buildings fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex align-items-center mt-3">
                                        <span class="lh-1 me-3 bg-success-subtle text-success rounded-circle p-1 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-arrow-right-short bsb-rotate-45"></i>
                                        </span>
                                        <div>
                                            <p class="fs-7 mb-0"><?=number_format($arStats["squareLiving"], 0, '.', ' ')?> кв. м.</p>
                                            <p class="fs-7 mb-0 text-secondary">общей площади</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card widget-card realty-stat realty-stat-avg">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title d-flex justify-content-between mb-3">
                                        <span>Средняя цена</span>
                                        <button class="btn btn-sm btn-outline-success pt-0 pb-0 btn-ajax-highcharts-modal" data-id="<?= $cityObject->getId() ?>" data-type="city-avg-prices" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" title="Показать график изменения за период" aria-label="Показать график"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></button>
                                    </h5>
                                    <h4 class="card-subtitle text-body-secondary m-0">
                                    <?php
                                    $rate = 0;
                                    if($arStats["avgPrice"] > 0) $rate = (1 - $arPrevStats["avgPrice"] / $arStats["avgPrice"]) * 100;
                                    ?>
                                    <?php if($arPrevStats && $rate != 0) { ?>
                                        <sup class="rate-badge <?=($rate > 0 ? 'is-up' : 'is-down')?>"><?=sprintf("%+.1f", $rate)?>%</sup><?=number_format($arStats["avgPrice"], 0, '.', ' ')?>
                                    <?php } else { ?><?=number_format($arStats["avgPrice"], 0, '.', ' ')?><?php } ?>
                                        &#8381;</h4>
                                </div>
                                <div class="col-4">
                                    <div class="d-flex justify-content-end">
                                        <div class="lh-1 text-white bg-info rounded-circle p-3 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-currency-dollar fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex align-items-center mt-3">
                                        <span class="lh-1 me-3 bg-success-subtle text-success rounded-circle p-1 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-arrow-right-short bsb-rotate-n45"></i>
                                        </span>
                                        <div>
                                            <?php
                                            $totalApartmentsAggRealised = ($arStats["apartmentsAggRealised"] - $arPrevStats["apartmentsAggRealised"]);
                                            ?>
                                            <p class="fs-7 mb-0"><?=number_format($arStats["apartmentsAggRealised"], 0, ',', ' ')?>
                                                <?php if(false && $totalApartmentsAggRealised != 0) { ?>
                                                <sup class="<?=($totalApartmentsAggRealised > 0 ? "text-success" : "text-danger")?>">&nbsp<?=($totalApartmentsAggRealised > 0 ? "+" : "")?><?=number_format($totalApartmentsAggRealised, 0, ',', ' ')?></sup>
                                                <?php } ?>
                                            </p>
                                            <p class="fs-7 mb-0 text-secondary">проданных квартир</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card widget-card realty-stat realty-stat-sold">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title d-flex justify-content-between mb-3">
                                        <span>Уже продано</span>
                                        <button class="btn btn-sm btn-outline-success pt-0 pb-0 btn-ajax-highcharts-modal" data-id="<?= $cityObject->getId() ?>" data-type="city-agg-perc" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" title="Показать график изменения за период" aria-label="Показать график"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></button>
                                    </h5>
                                    <h4 class="card-subtitle text-body-secondary m-0"><?=$arStats["apartmentsAggPerc"]?>%</h4>
                                </div>
                                <div class="col-4">
                                    <div class="d-flex justify-content-end">
                                        <div class="lh-1 text-white bg-info rounded-circle p-3 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-cart-check fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex align-items-center mt-3">
                                        <span class="lh-1 me-3 bg-success-subtle text-success rounded-circle p-1 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-arrow-right-short bsb-rotate-n45"></i>
                                        </span>
                                        <?php
                                        $apartmentsAggTotal = ($arStats["apartmentsAggTotal"] - $arPrevStats["apartmentsAggTotal"]);
                                        ?>
                                        <div>
                                            <p class="fs-7 mb-0"><?=number_format($arStats["apartmentsAggTotal"], 0, '.', ' ')?>
                                                <?php if(false && $apartmentsAggTotal != 0) { ?>
                                                    <sup class="<?=($apartmentsAggTotal > 0 ? "text-success" : "text-danger")?>">&nbsp<?=($apartmentsAggTotal > 0 ? "+" : "")?><?=number_format($apartmentsAggTotal, 0, ',', ' ')?></sup>
                                                <?php } ?>
                                            </p>
                                            <p class="fs-7 mb-0 text-secondary">из общего числа квартир</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <?php } ?>
            <div class="realty-objects">
        <?php } ?>
        <?php
        $step = 0;
        $structuredItems = [];
        foreach($realtyObjectsCollection as $realtyObject) {

            $stat = $stats[$realtyObject->getId()];
            $prevStat = $prevStats[$realtyObject->getId()];
            $photos = $photosByObjects[$realtyObject->getId()];

            $cntComments = intval($commentStatData[$realtyObject->getId()]);
        ?>
            <?php if($step == 1 && !$isAjax) { ?>
            <div class="mb-3 adv-yandex">
                <!-- Yandex.RTB R-A-20292804-1 -->
                <div id="yandex_rtb_R-A-20292804-1"></div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.Context.AdvManager.render({
                            "blockId": "R-A-20292804-1",
                            "renderTo": "yandex_rtb_R-A-20292804-1"
                        })
                    })
                </script>
            </div>
            <?php  } ?>
            <div class="card widget-card border-1 mb-3 realty-card<?= (($nav->getCurrentPage() - 1) * $nav->getPageSize() + $step) % 2 ? ' realty-card-alt' : '' ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-12 col-sm-5 col-md-4 col-lg-3 col-xl-3">
                        <?php if($photos && count($photos) > 0) { ?>
                        <div class="realty-slider-outer">
                            <div class="realty-slider" data-id="<?=$realtyObject->getId()?>">
                                <div class="slider-with-zones">
                                    <!-- Swiper -->
                                    <div class="swiper">
                                        <div class="swiper-wrapper">
                            <?php
                            $cnt = 0;
                            foreach ($photos as $photo) {

                                if($cnt > 4) break;
                                $renderImage = CFile::ResizeImageGet($photo->getUfFile(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
                                ?><div class="swiper-slide"><img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" alt="<?=$realtyObject->getName()?>"></div><?php
                                $cnt++;
                            }

                            if($realtyObject->getPreviewPicture() > 0) {

                                $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
                                $cnt++;
                                ?>
                                <div class="swiper-slide"><img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" alt="<?=$realtyObject->getName()?>"></div>
                                <?php
                            }

                            ?>
                                        </div>
                                        <!-- Счетчик -->
                                        <div class="slider-counter">
                                            <span class="slider-current-slide">1</span> / <span calss="slider-total-slides"><?=$cnt?></span>
                                        </div>
                                    </div>
                                    <!-- Зоны для наведения (полоски) -->
                                    <div class="slider-hover-zones"></div>
                                </div>

                                <!-- Индикаторы -->
                                <div class="slider-custom-dots"></div>
                            </div>
                            <div class="slider-gallery-link p-2 pb-0 text-center"><button class="btn btn-sm btn-outline-secondary">Весь процесс строительства</button></div>
                        </div>
                        <?php } else if($realtyObject->getPreviewPicture() > 0) {

                            $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

                            ?>
                            <img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" class="img-fluid rounded" alt="<?=$realtyObject->getName()?>">
                        <?php } ?>
                        </div>
                        <div class="col-12 col-sm-7 col-md-8 col-lg-9 col-xl-9">
                            <div class="row justify-content-between mb-3 mt-3 mt-sm-0">
                                <div class="col-auto mt-1">
                                    <h5 class="card-title border-0 mt-0 mb-0 pb-0"><a href="<?=$cityObject->getUfUrl()?>object/<?=$realtyObject->getCode()?>/"><?php if(false && $USER->IsAdmin()) { ?>#<?=$realtyObject->getId()?>, <?php } ?><?=($realtyObject->getTitle()->getValue() ? $realtyObject->getTitle()->getValue() : $realtyObject->getName())?></a></h5>
                                    <?php if($realtyObject->getShortAddr()->getValue()) { ?>
                                    <div class="card-address mb-2 text-secondary"><small><?=$realtyObject->getShortAddr()->getValue()?></small></div>
                                    <?php } ?>
                                </div>
                                <div class="col-auto d-flex gap-2">
                                    <div>
                                        <a href="<?=$cityObject->getUfUrl()?>object/<?=$realtyObject->getCode()?>/#block-comments-anchor" class="realty-comments" title="Комментарии" aria-label="Комментарии: <?=(int)$cntComments?>"><i class="bi bi-chat-dots" aria-hidden="true"></i><span><?=(int)$cntComments?></span></a>
                                    </div>
                                    <div>
                                    <?php $hasPrice = (bool)$realtyObject->getAvgPrice()->getValue(); $hasAi = (bool)$realtyObject->getAiRateMin()->getValue(); ?>
                                    <?php if($hasPrice || $hasAi) { ?>
                                    <div class="realty-price-card">
                                    <?php if($hasPrice) { ?>
                                    <div class="rpc-head">
                                    <span>Средняя цена, руб.</span>
                                    <button class="btn btn-ajax-highcharts-modal rpc-chart" data-id="<?= $realtyObject->getId() ?>" data-type="object-avg-prices" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" title="Показать график изменения цены"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> График</button>
                                    </div>
                                    <div class="rpc-value"><?=number_format($realtyObject->getAvgPrice()->getValue(), 0, '.', ' ')?></div>
                                    <?php } ?>
                                    <?php if($hasAi) { ?>
                                    <a href="<?=$cityObject->getUfUrl()?>object/<?=$realtyObject->getCode()?>/" class="rpc-ai"><span><i class="bi bi-openai" aria-hidden="true"></i> Есть AI оценка</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                    <?php } ?>
                                    </div>
                                    <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <div class="card-text">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                        <?php if($realtyObject->getDateReady()->getValue()) {

                                            $dateReady = new \Bitrix\Main\Type\DateTime($realtyObject->getDateReady()->getValue(), "Y-m-d");
                                            ?>
                                            <div class="card-property"><p><span>Ожидаемая готовность</span><span><strong><?=$dateReady->format("d.m.Y")?></strong></span></p></div>
                                        <?php } ?>
                                        <?php if($stat) { ?>
                                            <?php if($stat["apartmentsAggTotal"] > 0) { ?>
                                                <div class="card-property"><p><span>Квартир в доме</span><span><strong><?=$stat["apartmentsAggTotal"]?></strong>  шт.</span></p></div>
                                            <?php } ?>
                                            <?php if($stat["apartmentsAggRealised"] > 0) { ?>
                                            <div class="card-property"><p><span>Квартир реализовано</span><span><strong><?=$stat["apartmentsAggRealised"]?></strong><?php if($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"]) { ?><sup class="text-success">&nbsp;+<?=($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"])?></sup><?php } ?></strong>  шт.</span></p></div>
                                            <?php } ?>
                                        <?php } ?>
                                        <?php if($realtyObject->getSquareLiving()->getValue()) { ?>
                                            <div class="card-property"><p><span>Общая площадь</span><span><strong><?=number_format($realtyObject->getSquareLiving()->getValue(), 0, '.', ' ')?></strong>  кв. м.</span></p></div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <?php if($realtyObject->getInvestMerge()->getValue()) { ?>
                                        <div class="row row-cols-auto">
                                            <div class="col"><div class="border border-1 rounded p-3 pb-2 pt-2 <?=($realtyObject->getInvestMerge()->getValue() > 0 ? "border-success text-success" : "border-danger text-danger")?> fs-6"><?=sprintf("%+d", $realtyObject->getInvestMerge()->getValue())?> %</div></div>
                                            <div class="col" style="line-height: 18px"><a href="https://mercadoor.ru/realty/investment/">Инвестиция<br />против вклада</a></div>
                                        </div>
                                        <?php } ?>
                                        <?php if($realtyObject->getIpotekaMerge()->getValue()) { ?>
                                        <div class="row row-cols-auto mt-2">
                                            <div class="col"><div class="border border-1 rounded p-3 pb-2 pt-2 <?=($realtyObject->getIpotekaMerge()->getValue() > 0 ? "border-success text-success" : "border-danger text-danger")?> fs-6"><?=sprintf("%+d", $realtyObject->getIpotekaMerge()->getValue())?> %</div></div>
                                            <div class="col" style="line-height: 18px"><a href="https://mercadoor.ru/realty/ipoteka/">Льготная ипотека 6%<br />против вклада</a></div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <div class="realty-footer">
                            <div class="realty-dev-name"><?=$realtyObject->getDeveloper()->getElement()->getName()?></div>
                            <div class="realty-actions">
                            <?php if($USER->IsAdmin()) { ?>
                            <button class="btn btn-outline-success btn-sm rb-admin"><i class="bi bi-key"></i> Квартиры в продаже</button>
                            <?php } ?>
                            <button class="btn btn-outline-success btn-sm rb-map ajax-map" data-ajax-url="/realty/sales/ajax/map.php?ID=<?=$realtyObject->getId()?>" data-bs-toggle="modal" data-bs-target="#mapModal"><i class="bi bi-geo-alt-fill"></i> На карте</button>
                            <button data-ajax-url="/realty/sales/ajax/developer.php?OID=<?=$realtyObject->getId()?>&ID=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-outline-success btn-sm rb-contacts ajax-modal" data-bs-toggle="modal" data-bs-target="#developerModal"><i class="bi bi-telephone"></i> Контакты</button>
                            <button class="btn btn-success btn-sm rb-request object-ajax-request-form" data-id="<?=$realtyObject->getId()?>" data-bs-toggle="modal" data-bs-target="#requestFormModal"><i class="bi bi-send"></i> Оставить заявку</button>
                            <a href="<?=$cityObject->getUfUrl()?>object/<?=$realtyObject->getCode()?>/" class="btn btn-outline-success btn-sm rb-main">Подробнее <i class="bi bi-arrow-right"></i></a>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
            $structuredItems[] = [
                'name' => ($realtyObject->getTitle()->getValue() ? $realtyObject->getTitle()->getValue() : $realtyObject->getName()),
                'url' => $cityObject->getUfUrl() . 'object/' . $realtyObject->getCode() . '/',
            ];
            $step++;
        }
        if (!$isAjax && $structuredItems) {
            echo \Kimet\Trade\Helpers\System\StructuredData::itemList($APPLICATION->GetTitle(), $structuredItems);
        }
        ?>
        <?php if(!$isAjax) { ?></div><?php } ?>
        <?php
        $APPLICATION->IncludeComponent(
                "bitrix:main.pagenavigation",
                "",
                array(
                        "NAV_OBJECT" => $nav,
                        "SEF_MODE" => "Y",
                        "LIST_SELECTOR" => ".realty-objects"
                ),
                false
        );
        ?>
        <?php if($nav->getCurrentPage() == 1 && !$isAjax) { ?>
            <br /><br /><br />
            <p><strong>Актуальная статистика продаж новостроек <?=implode(", ", $arTitles)?></strong> — это главный инструмент для анализа рынка недвижимости, позволяющий оценить реальный спрос, динамику реализации квартир и ценовые тренды. На этой странице собраны данные по <strong><?=Application::plural($arStats["cntObjects"], ['дому', 'домам', 'домам'], true)?></strong> в различных районах города, включая ключевые показатели: среднюю цену, общую площадь объектов, количество проданных и оставшихся квартир, а также сроки ожидаемой готовности.</p>
            <p>Согласно нашим данным, <strong>средняя цена</strong> на рынке новостроек <?=implode(", ", $arTitles)?> сегодня составляет <strong><?=number_format($arStats["avgPrice"], 0, '.', ' ')?> <?=Application::plural($arStats["avgPrice"], ['рубль', 'рубля', 'рублей'], false)?></strong>. Общая реализация достигла <strong><?=$arStats["apartmentsAggPerc"]?>%</strong> от общего числа квартир — это значит, что из <strong><?=number_format($arStats["apartmentsAggTotal"], 0, '.', ' ')?> <?=Application::plural($arStats["apartmentsAggTotal"], ['квартира', 'квартиры', 'квартир'], false)?></strong> в представленных домах уже продано <strong><?=number_format($arStats["apartmentsAggRealised"], 0, ',', ' ')?></strong>. Динамика продаж фиксируется ежемесячно, что позволяет отслеживать темпы выхода новых корпусов и интерес покупателей к конкретным жилым комплексам.</p>
        </div>

        <div id="developerModal" class="modal fade right">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" data-code="name"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="info-icon p-2"><i class="bi bi-telephone-fill"></i></div>
                            <div class="info-text p-2" data-code="phone"></div>
                        </div>
                        <div class="d-flex">
                            <div class="info-icon p-2"><i class="bi bi-envelope-fill"></i></div>
                            <div class="info-text p-2" data-code="email"></div>
                        </div>
                        <div class="d-flex">
                            <div class="info-icon p-2"><i class="bi bi-newspaper"></i></div>
                            <div class="info-text p-2" data-code="www"></div>
                        </div>
                        <div class="d-flex">
                            <div class="info-icon p-2"><i class="bi bi-people-fill"></i></div>
                            <div class="info-text p-2" data-code="contact"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript" src="https://api-maps.yandex.ru/v3/?apikey=3cf93975-17de-480a-b410-1057666e176f&lang=ru_RU"></script>
        <div id="mapModal" class="modal fade right wide">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Расположение объекта</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="objectMap" style="width: 100%; height: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="mapObjectsModal" class="modal fade right wide">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Объекты на карте</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="objectsMap" style="width: 100%; height: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="requestFormModal" class="modal fade right">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Запрос информации</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                        <p>Ваш запрос будет направлен в отдел продаж застройщика. Пожалуйста, укажите ваши контактные данные, чтобы менеджер мог с вами связаться.</p>
                        <form class="ajax-form" method="post" action="/realty/sales/ajax/request.php">
                            <input type="hidden" name="oid" value="0">
                            <div class="form-result d-none"></div>
                            <div class="form-body">
                                <div class="form-inputs">
                                <div class="form-input">
                                    <div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="name"></div>
                                    <div class="mb-3 rounded-bottom" data-input="name">
                                        <input required type="text" data-name="name" class="form-control" id="name" name="name" value="<?= $_SESSION["REALTY_REQUEST_NAME"] ?? '' ?>" placeholder="Введите ваше имя">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="phone"></div>
                                    <div class="mb-3 rounded-bottom" data-input="phone">
                                        <input required type="text" data-name="phone" class="form-control" id="phone" name="phone" value="<?= $_SESSION["REALTY_REQUEST_PHONE"] ?? '' ?>" placeholder="Введите ваш телефон">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="email"></div>
                                    <div class="mb-3 rounded-bottom" data-input="email">
                                        <input type="text" data-name="email" class="form-control" id="email" name="email" value="<?= $_SESSION["REALTY_REQUEST_EMAIL"] ?? '' ?>" placeholder="Введите ваш email">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="comment"></div>
                                    <div class="mb-3 rounded-bottom" data-input="comment">
                                        <label for="comment" class="form-label">Комментарий</label>
                                        <textarea type="text" data-reset="Y" data-name="comment" class="form-control" id="comment" name="comment" placeholder="Введите ваш комментарий"></textarea>
                                    </div>
                                </div>
                            </div>
                                <button type="submit" class="btn btn-outline-success mt-3">Отправить заявку</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="filterModal" class="modal fade right">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Фильтр недвижимости</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                        <form class="ajax-filter-form" method="post" action="<?=$APPLICATION->GetCurDir()?>">
                            <input type="hidden" name="filter" value="Y">
                            <input type="hidden" name="cityId" value="<?=$cityObject->getId()?>">
                            <div class="form-result d-none"></div>
                            <div class="form-body">
                                <div class="form-inputs">
                                    <div class="form-input mb-4">
                                        <label class="form-label">
                                            Название жилого комплекса
                                        </label>
                                        <input type="text" class="form-control" name="nameObject" value="<?=$filterData["nameObject"] ? htmlspecialcharsbx($filterData["nameObject"]) : ''?>">
                                    </div>

                                    <div class="form-input mb-4">
                                        <label class="form-label">
                                            Название застройщика
                                        </label>
                                        <input type="text" class="form-control" name="nameDeveloper" value="<?=$filterData["nameDeveloper"] ? htmlspecialcharsbx($filterData["nameDeveloper"]) : ''?>">
                                    </div>

                                    <div class="form-input form-input-slider mb-4" data-min="<?=intval($cityObject->getUfMinPrice())?>" data-max="<?=intval($cityObject->getUfMaxPrice())?>">
                                        <input type="hidden" class="slider-input-min" name="avgPriceMin" value="<?=($filterData["avgPriceMin"] ? intval($filterData["avgPriceMin"]) : intval($cityObject->getUfMinPrice()))?>">
                                        <input type="hidden" class="slider-input-max" name="avgPriceMax" value="<?=($filterData["avgPriceMax"] ? intval($filterData["avgPriceMax"]) : intval($cityObject->getUfMaxPrice()))?>">
                                        <label class="form-label d-flex justify-content-between">
                                            <div>Средняя цена</div>
                                            <div class="text-secondary"><span class="slider-value-min"><?=($filterData["avgPriceMin"] ? intval($filterData["avgPriceMin"]) : intval($cityObject->getUfMinPrice()))?></span> ₽ — <span class="slider-value-max"><?=($filterData["avgPriceMax"] ? intval($filterData["avgPriceMax"]) : intval($cityObject->getUfMaxPrice()))?></span> ₽</div>
                                        </label>
                                        <div class="slider-block" class="mt-2"></div>
                                    </div>

                                    <div class="form-input mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checkSaleObjects" value="Y" id="checkSaleObjects">
                                            <label class="form-check-label" for="checkSaleObjects">
                                                Есть квартиры в продаже
                                            </label>
                                        </div>
                                    </div>

                                </div>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-outline-success me-3 mt-3 position-relative d-flex">
                                        <div class="status-block d-none" role="status">
                                            <i class="bi bi-bell me-1"></i>
                                            <span class="status-block-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                                        </div>
                                        <span>Фильтровать</span>
                                    </button>
                                    <button class="btn btn-outline-secondary mt-3" type="reset">Сбросить</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="ajaxHighchartsModal" class="modal fade bottom">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Статистика</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="highcharts-modal-statistics-container">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript">

            var RECAPTCHA_SITE_KEY = '<?=Application::getEnvConfigParam('google.captcha.siteKey')?>';

            $(document).ready(function () {

                const workspace = new WorkspaceRealty('.workspace-realty');
                workspace.init();
            });
        </script>

        <?php } ?>
<?php
    $error404 = false;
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

if($isAjax) die();

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");