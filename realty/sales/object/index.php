<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;
use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use \Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.js");
Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.css");

Asset::getInstance()->addJs("/local/templates/mercadoor/js/zoneslider.js");

Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/lightgallery/css/lightgallery-bundle.css");
//Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.umd.js");
Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.min.js");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/imask/imask.js");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/plugins/thumbnail/lg-thumbnail.min.js");
Asset::getInstance()->addJs("https://www.google.com/recaptcha/api.js?render=".Application::getEnvConfigParam('google.captcha.siteKey'));

$region = trim($_REQUEST["region"]);
$city = trim($_REQUEST["city"]);
$object = trim($_REQUEST["object"]);

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

$error404 = true;
$regionObject = null;
$cityObject = null;
$realtyObject = null;

$timer = new \Kimet\Trade\Helpers\System\Timer();

$timer->start('Получение региона');
if($region) {

    $regionObject = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL"],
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
        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "CODE" => $city
        ],
    ])->fetchObject();
}
$timer->stop('Получение региона');

$timer->start('Получение объекта недвижимости');
$realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'SHORT_ADDR', 'LATITUDE', 'LONGITUDE', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT', 'DEVELOPER.ELEMENT.CONTACT', 'DEVELOPER.ELEMENT.PHONE', 'DEVELOPER.ELEMENT.EMAIL', 'DEVELOPER.ELEMENT.WWW', 'TITLE', 'AI_RATE_MIN', 'AI_RATE_MAX', 'AI_RATE_DESCRIPTION', 'SIMILAR_OBJECTS'],
    'filter' => [
        'CODE' => $object,
        'IBLOCK_SECTION_ID' => $cityObject->getId()
    ],
])->fetchObject();
$timer->stop('Получение объекта недвижимости');

if($regionObject && $cityObject && $realtyObject) {

    if($realtyObject->getTitle()->getValue()) $name = $realtyObject->getTitle()->getValue();
    else $name = str_replace('"', '', $realtyObject->getName());

    $prefix = '';

    if($realtyObject->getName() != $realtyObject->getShortAddr()->getValue()) {

        if (preg_match('/Жилой квартал /iu', $name)) {
            $name = str_replace("Жилой квартал ", "", $name);
            $prefix = " Жилой квартал ";
        } else if (!preg_match('/ЖК /iu', $name)) $prefix = " ЖК";
        else {
            $name = str_replace("ЖК ", "", $name);
            $prefix = " ЖК ";
        }

        $APPLICATION->SetTitle($prefix." &laquo;".$name."&raquo;");
        $APPLICATION->SetPageProperty("title", $prefix.(!str_contains($realtyObject->getName(), $cityObject->getName()) ? "&laquo;".$name."&raquo;. Новостройки в жилых комплексах ".$cityObject->get("UF_R_NAME")."." : "&laquo;".$name."&raquo;"));
        $APPLICATION->SetPageProperty("description", "Квартиры в ".$prefix.(!str_contains($realtyObject->getName(), $cityObject->getName()) ? "&laquo;".$name."&raquo;, ".$cityObject->getName() : "&laquo;".$name."&raquo;").". Цены, планировки, фото, отзывы. Узнайте всё о новостройке &laquo;".$name."&raquo; на Mercadoor.");
        $APPLICATION->SetPageProperty("keywords", "новостройка, ".(!str_contains($realtyObject->getName(), $cityObject->getName()) ? $name.", ".$cityObject->getName() : $name).", квартиры, цены, планировки, фото, отзывы");

    } else {

        $APPLICATION->SetTitle($name);
        $APPLICATION->SetPageProperty("title", (!str_contains($realtyObject->getName(), $cityObject->getName()) ? $name.". Новostройки в жилых комплексах ".$cityObject->get("UF_R_NAME")."." : $name));
        $APPLICATION->SetPageProperty("description", "Квартиры в ".$prefix.(!str_contains($realtyObject->getName(), $cityObject->getName()) ? $name.", ".$cityObject->getName() : $name).". Цены, планировки, фото, отзывы. Узнайте всё о новostройке ".$name." на Mercadoor.");
        $APPLICATION->SetPageProperty("keywords", "новostройка, ".(!str_contains($realtyObject->getName(), $cityObject->getName()) ? $name.", ".$cityObject->getName() : $name).", квартиры, цены, планировки, фото, отзывы");
    }


    $APPLICATION->AddChainItem(
        $cityObject->getName(),
        $cityObject->getUfUrl()
    );

    $timer->start('Получение статистики');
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
    $stat = [];
    $prevStat = [];
    if($startStatDate) {

        $statObjects = RealtyObjectsStatTable::getList([
            "filter" => ["UF_DATE" => $startStatDate, "UF_BLOCK" => "sales", "UF_OBJECT" => $realtyObject->getId()],
        ])->fetchCollection();
        foreach ($statObjects as $statObject) {

            $stat[$statObject->getUfParam()] = $statObject->getUfValue();
        }
        //var_dump($realtyObject->getId());
        $statObjects = RealtyObjectsStatTable::getList([
            "filter" => ["UF_DATE" => $prevStartStatDate, "UF_BLOCK" => "sales", "UF_OBJECT" => $realtyObject->getId()]
        ])->fetchCollection();
        foreach ($statObjects as $statObject) {

            $prevStat[$statObject->getUfParam()] = $statObject->getUfValue();
        }
    }
    $timer->stop('Получение статистики');

    $timer->start('Получение фото');
    $photosByObjects = [];
    $photosCollection = RealtyObjectsPhotosTable::getList([
        "filter" => ["UF_OBJECT_ID" => $realtyObject->getId()]
    ])->fetchCollection();
    foreach($photosCollection as $photo) {

        $photos[] = $photo;
    }
    $timer->stop('Получение фото');

    if(!$USER->IsAdmin()) \Kimet\Trade\Repository\Realty\ViewsRepository::touch(false, $realtyObject->getId(), true, true, true, true, true);

    $timer->start('Получение кол-во комментариев');
    $cntComments = 0;
    $commentStat = \Kimet\Trade\Entities\Content\CommentsStatTable::getList([
        "filter" => [
            "UF_ENTITY_TYPE" => "iblock-element",
            "UF_ENTITY_ID" => $realtyObject->getId()
        ]
    ])->fetchObject();
    if($commentStat) $cntComments = $commentStat->getUfCntComments();
    $timer->stop('Получение кол-во комментариев');

    ?>
    <script type="text/javascript" src="https://api-maps.yandex.ru/v3/?apikey=3cf93975-17de-480a-b410-1057666e176f&lang=ru_RU"></script>
    <div class="d-flex justify-content-between mb-2">
        <div><a href="<?=$cityObject->getUfUrl()?>" class="btn btn-sm btn-outline-success">Другие объекты <?=$cityObject->get("UF_R_NAME")?></a></div>
        <div>
            <a href="#block-comments-anchor" class="btn btn-sm btn-outline-secondary">Комментарии (<?=$cntComments?>)</a>
            <button class="btn btn-sm btn-success ms-2 object-ajax-request-form" data-id="<?=$realtyObject->getId()?>" data-bs-toggle="modal" data-bs-target="#requestFormModal">Оставить заявку</button>
        </div>
    </div>
    <div class="workspace-object-realty">
        <div class="card widget-card border-1 mb-3">
        <div class="card-body p-3">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-5 col-lg-4 col-xl-4">
                <?php if($photos && count($photos) > 0) { ?>
                <div class="realty-slider-outer">
                    <div class="realty-slider" data-id="<?=$realtyObject->getId()?>">
                        <div class="slider-with-zones">
                            <!-- Swiper -->
                            <div class="swiper">
                                <div class="swiper-wrapper">
                    <?php
                    $timer->start('Генерация галлереи');
                    $cnt = 0;
                    foreach ($photos as $photo) {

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

                    $timer->stop('Генерация галлереи');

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

                    <div class="mt-3 adv-yandex" style="max-height: 200px;">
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

                </div>
                <div class="col-12 col-sm-6 col-md-7 col-lg-8 col-xl-8">
                    <div class="row mb-3 mt-3 mt-sm-0">
                        <div class="col-12 col-md-auto mt-1">
                            <h5 class="card-title border-0 mt-0 mb-0 pb-0"><?php if(false) { ?>#<?=$realtyObject->getId()?>, <?php } ?><?=$realtyObject->getName()?></h5>
                            <?php if($realtyObject->getShortAddr()->getValue()) { ?>
                            <div class="card-address text-secondary"><small><?=$realtyObject->getShortAddr()->getValue()?></small></div>
                            <?php } ?>
                            <div class="developer-contacts mb-2 "><a href="#developer-contacts" class="text-secondary"><small>Контакты застройщика</small></a></div>
                        </div>
                        <div class="col-12 col-md ms-auto text-end">
                            <div class="d-flex">
                            <?php if($realtyObject->getAvgPrice()->getValue()) { ?>
                            <div class="p-3 pb-1 pt-1 bg-light rounded fs-6" style="line-height: 20px">
                                <div><small>Средняя цена,  руб./кв. м.</small></div>
                                <div style="text-align: center">
                                    <strong><?=number_format($realtyObject->getAvgPrice()->getValue(), 0, '.', ' ')?></strong>
                                </div>
                            </div>
                            <button class="btn btn-warning ms-2 btn-ajax-highcharts-modal d-flex align-items-center text-start" data-id="<?= $realtyObject->getId() ?>" data-type="object-avg-prices" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" style="line-height: 20px">
                                <i class="bi bi-activity fs-6"></i>
                                <div class="ms-2"><small>График<br />изменения цены</small></div>
                            </button>
                            <?php } ?>
                            </div>
                        </div>
                    </div>

                    <?php if($realtyObject->getAiRateMax()->getValue()) { ?>
                    <div class="text-end p-3 mb-3 border border-warning rounded" style="line-height: 20px">
                        <div class="d-inline-block rounded fs-6">
                            <div><small>AI оценка, руб./кв. м.</small></div>
                            <div style="text-align: center">
                                <strong><?=number_format($realtyObject->getAiRateMin()->getValue(), 0, '.', ' ')?> - <?=number_format($realtyObject->getAiRateMax()->getValue(), 0, '.', ' ')?></strong>
                            </div>
                        </div>
                        <div class="d-block mt-1" style="font-size: 80%;">
                            <?=$realtyObject->getAiRateDescription()->getValue()?>
                        </div>
                    </div>
                    <?php } ?>

                    <div id="objectMap" style="width: 100%; height: 120px; margin-bottom: 20px"></div>

                    <div class="card-text">
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                <?php if($realtyObject->getDateReady()->getValue()) {

                                    $dateReady = new \Bitrix\Main\Type\DateTime($realtyObject->getDateReady()->getValue(), "Y-m-d");
                                    ?>
                                    <div class="card-property"><p><span>Ожидаемая готовность</span><span><strong><?=$dateReady->format("d.m.Y")?></strong></span></p></div>
                                <?php } ?>
                                <?php if($stat) { ?>
                                    <?php if($stat["apartmentsAggTotal"]) { ?><div class="card-property"><p><span>Квартир в доме</span><span><strong><?=$stat["apartmentsAggTotal"]?></strong>  шт.</span></p></div><?php } ?>
                                    <?php if($stat["apartmentsAggRealised"]) { ?>
                                    <div class="card-property d-flex align-items-center"><p><span>Квартир реализовано</span><span><strong><?=$stat["apartmentsAggRealised"]?></strong><?php if($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"]) { ?><sup class="text-success">&nbsp;+<?=($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"])?></sup><?php } ?></strong>  шт.</span></p>
                                        <button class="btn btn-warning ms-2 btn-ajax-highcharts-modal d-flex align-items-center text-start" data-id="<?= $realtyObject->getId() ?>" data-type="object-realised" data-bs-toggle="modal" data-bs-target="#ajaxHighchartsModal" style="line-height: 20px">
                                            <i class="bi bi-activity fs-6"></i>
                                        </button>
                                    </div>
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
                </div>
            </div>
        </div>
    </div>

    <?php
    $timer->start('Получение квартир в продаже');
    $plansData = [];
    $pricesData = [];
    $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
            "filter" => [
                "UF_OBJECT_ID" => $realtyObject->getId(),
                "UF_FOR_SALE" => true
            ],
            "order" => ["UF_ENTRANCE_NUMBER" => "ASC", "UF_FLOOR_NUMBER" => "ASC", "UF_ROOMS" => "ASC"]
    ])->fetchCollection();

    foreach ($flats as $flat) {

        if($flat->getUfPlan()) $plansData[$flat->getUfPlan()] = null;
        if($flat->getUfPrice()) $pricesData[$flat->getUfPrice()] = null;
    }

    if(count($plansData) > 0) {

        $realtyObjectPlans = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::getList([
                'select' => ['ID', 'NAME', 'PREVIEW_PICTURE', 'CODE', 'ROOMS', 'SQUARE'],
                'filter' => [
                        'ID' => array_keys($plansData)
                ]
        ])->fetchCollection();
        foreach ($realtyObjectPlans as $plan) $plansData[$plan->getId()] = $plan;
    }

    if(count($pricesData) > 0) {

        $pricePlans = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
                "select" => ["ID", "NAME", "ROOMS", "FLOORS", "PRICE"],
                "filter" => [
                        "ID" => array_keys($pricesData)
                ],
        ])->fetchCollection();
        foreach ($pricePlans as $pricePlan) $pricesData[$pricePlan->getId()] = $pricePlan;
    }

    foreach ($flats as $flat) {

        $price = $pricesData[$flat->getUfPrice()]?->getPrice()?->getValue();
        $plan = $plansData[$flat->getUfPlan()];

        $arPreviewPicture = false;
        if($plan && $plan->getPreviewPicture()) {

            $arPreviewPicture = \CFile::ResizeImageGet(
                    $plan->getPreviewPicture(),
                    array(
                            "width" => 170,
                            "height" => 170
                    ),
                    BX_RESIZE_IMAGE_PROPORTIONAL
            );
        }

        $arDetailPicture = false;
        if($plan && $plan->getDetailPicture()) {

            $arDetailPicture = \CFile::ResizeImageGet(
                    $plan->getDetailPicture(),
                    array(
                            "width" => 170,
                            "height" => 170
                    ),
                    BX_RESIZE_IMAGE_PROPORTIONAL
            );
        }

        $flatsData[] = [
            "id" => $flat->getId(),
            "flatPicture" => $arPreviewPicture ? $arPreviewPicture["src"] : false,
            //"flatPictureDetail" => $plan?->getPreviewPicture() ? \CFile::GetPath($plan->getPreviewPicture()) : false,
            "floorPicture" => $arDetailPicture ? $arDetailPicture["src"] : false,
            //"floorPictureDetail" => $plan?->getDetailPicture() ? \CFile::GetPath($plan->getDetailPicture()) : false,
            "price" => $price,
            "entranceNumber" => $flat->getUfEntranceNumber(),
            "floorNumber" => $flat->getUfFloorNumber(),
            "rooms" => $flat->getUfRooms(),
            "square" => $flat->getUfTotalArea()
        ];
    }
    $timer->stop('Получение квартир в продаже');
    ?>
    <?php if($flatsData) { ?>
    <div class="widjet-flats-payed">
        <h2 class="widjet-name">Квартиры в продаже</h2>
        <div class="d-flex flex-wrap gap-3">
            <?php foreach ($flatsData as $flat) { ?>
            <div class="card">
                <div class="card-image bg-light d-flex justify-content-center align-items-center">
                    <?php if($flat["flatPicture"] || $flat["floorPicture"]) {
                        $cnt = 0;
                        ?>
                    <div data-flat-id="<?=$flat["id"]?>" class="realty-slider d-flex justify-content-center align-items-center">
                        <div class="slider-with-zones">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    <?php if($flat["flatPicture"]) { $cnt++; ?><div class="swiper-slide"><img src="<?=$flat["flatPicture"]?>" alt="<?=$realtyObject->getName()?>. Планировка  <?=$flat["rooms"]?>-комн. квартиры, <?=$flat["square"]?> м²" class="img-fluid"></div><?php } ?>
                                    <?php if($flat["floorPicture"]) { $cnt++; ?><div class="swiper-slide"><img src="<?=$flat["floorPicture"]?>" alt="<?=$realtyObject->getName()?>. Планировка этажа,  <?=$flat["rooms"]?>-комн. квартира, <?=$flat["square"]?> м²" class="img-fluid"></div><?php } ?>
                                </div>
                            </div>
                            <div class="slider-hover-zones"></div>
                        </div>
                        <div class="slider-custom-dots"></div>
                    </div>
                    <?php } else { ?>
                            <span class="bi fa-3x bi-image-alt text-dark"></span>
                    <?php } ?>
                </div>
                <div class="card-body">
                    <div class="card-title d-flex justify-content-between fs-6">
                        <div><?=$flat["rooms"]?>-комн.</div>
                        <div><?=$flat["square"]?> м²</div>
                    </div>
                    <div class="card-text">
                        <div class="card-property"><p><span>Подъезд</span><span><strong><?=$flat["entranceNumber"]?></strong></span></p></div>
                        <div class="card-property"><p><span>Этаж</span><span><strong><?=$flat["floorNumber"]?></strong></span></p></div>
                    </div>
                    <div class="card-subtitle text-muted bg-light text-dark mt-3 p-1 ps-2 pe-2">Цена: <?php if($flat["price"] && $flat["square"]) { ?><strong><?=number_format($flat["price"] * $flat["square"], 0, '.', ' ')?></strong> руб.<?php } else { ?><strong>договорная</strong><?php } ?></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
        <?php
        $timer->start('Получение контактов застройщика');
        $contactObject = \Bitrix\Iblock\Elements\ElementRealtyDeveloperContactsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'PHONE', 'EMAIL', 'WWW', 'CONTACT'],
                'filter' => [
                        'DEVELOPER.VALUE' => $realtyObject->getDeveloper()->getElement()->getId(),
                        'OBJECT.VALUE' => $realtyObject->getId()
                ],
                'limit' => 1
        ])->fetchObject();

        $phone = ($contactObject ? $contactObject->getPhone()->getValue() : $realtyObject->getDeveloper()->getElement()->getPhone()->getValue());
        $email = ($contactObject ? $contactObject->getEmail()->getValue() : $realtyObject->getDeveloper()->getElement()->getEmail()->getValue());
        $www = ($contactObject ? $contactObject->getWww()->getValue() : $realtyObject->getDeveloper()->getElement()->getWww()->getValue());
        $contact = ($contactObject ? $contactObject->getContact()->getValue() : $realtyObject->getDeveloper()->getElement()->getContact()->getValue());

        $url = $www;
        if (!preg_match("/^http/iu", $url)) $url = "https://" . $url;

        $timer->stop('Получение контактов застройщика');

        ?>

        <div class="widjet-developer">
            <a name="developer-contacts"></a>
            <h2 class="widjet-name"><?=$realtyObject->getDeveloper()->getElement()->getName()?></h2>
            <div class="row mb-4">
                <div class="col">
                    <div class="d-flex">
                        <div class="info-icon p-2"><i class="bi bi-telephone-fill"></i></div>
                        <div class="info-text p-2" data-code="phone"><?=$phone?></div>
                    </div>
                    <div class="d-flex">
                        <div class="info-icon p-2"><i class="bi bi-envelope-fill"></i></div>
                        <div class="info-text p-2" data-code="email"><a href="mailto: <?=$email?>>"><?=$email?></a></div>
                    </div>
                </div>
                <div class="col">
                    <div class="d-flex">
                        <div class="info-icon p-2"><i class="bi bi-newspaper"></i></div>
                        <div class="info-text p-2" data-code="www"><a href="<?=$url?>" target="_blank"><?=$www?></a></div>
                    </div>
                    <div class="d-flex">
                        <div class="info-icon p-2"><i class="bi bi-people-fill"></i></div>
                        <div class="info-text p-2" data-code="contact"><?=$contact?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $timer->start('Получение квартир');
        $flatsData = [];
        $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
            "filter" => [
                    "UF_OBJECT_ID" => $realtyObject->getId()
            ]
        ])->fetchCollection();
        foreach ($flats as $flat) {

            $data = [];
            if(array_key_exists($flat->getUfRooms(), $flatsData)) {

                $data = $flatsData[$flat->getUfRooms()];

                if($data["MAX"] < $flat->getUfTotalArea()) $data["MAX"] = $flat->getUfTotalArea();
                if($data["MIN"] > $flat->getUfTotalArea()) $data["MIN"] = $flat->getUfTotalArea();
                $data["CNT"]++;

            } else $data = [
                "MAX" => $flat->getUfTotalArea(),
                "MIN" => $flat->getUfTotalArea(),
                "CNT" => 1
            ];

            $flatsData[$flat->getUfRooms()] = $data;
        }
        $timer->stop('Получение квартир');
        ?>
        <div class="widjet-flats">
            <h2 class="widjet-name">Квартиры в строящемся доме</h2>
            <table class="table">
            <?php
            foreach ($flatsData as $rooms => $data) {

                ?>
                <tr>
                    <td><?=$rooms?> - комнатные квартиры</td>
                    <td><?=$data["CNT"]?> шт.</td>
                    <td>от <?=$data["MIN"]?> до <?=$data["MAX"]?> кв. м.</td>
                </tr>
                <?php
            }
            ?>
            </table>
        </div>
        <?php if(false && $realtyObject->getSimilarObjects()->count() > 0) { ?>
        <div class="widjet-similar-objects">
            <h2 class="widjet-name">Похожие объекты</h2>
            <?php
            $similarObjectIds = [];
            foreach ($realtyObject->getSimilarObjects() as $similarObject)
                $similarObjectIds[] = $similarObject->getValue();

            $similarObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                "select" => ["ID", "NAME", "CODE", "PREVIEW_PICTURE", "SHORT_ADDR", "AVG_PRICE", "DATE_READY"],
                "filter" => [
                    "ID" => $similarObjectIds,
                    "ACTIVE" => 'Y'
                ]
            ])->fetchCollection();

            foreach ($similarObjects as $similarObject) { ?>
                <div class="similar-object-item mb-2">

                </div>
            <?php } ?>
        </div>
        <?php } ?>

        <!--<div class="widjet-views">
            <h2 class="widjet-name">Статистика</h2>
        </div>-->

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
    <?php
    $APPLICATION->IncludeFile("/ajax/comments/include/block-comments.inc.php", [
            "ID" => $realtyObject->getId(),
    ]);
    ?>
    <script>
        const comments = new Comments({
            entityType: 'iblock-element',
            entityId: <?=$realtyObject->getId()?>,
            container: $(".block-comments")[0],
            isAuthorized: <?=($USER->IsAuthorized() ? "true" : "false")?>
        });
    </script>
    <script type="text/javascript">

        var RECAPTCHA_SITE_KEY = '<?=Application::getEnvConfigParam('google.captcha.siteKey')?>';

        async function initMap() {

            await ymaps3.ready;
            const {YMap, YMapDefaultSchemeLayer, YMapDefaultFeaturesLayer, YMapMarker, YMapControls, YMapControlButton} = ymaps3;

            let initialContainerStyles = {};

            const map = new YMap(
                document.getElementById('objectMap'),
                {
                    location: {
                        center: [<?=$realtyObject->getLongitude()->getValue()?>, <?=$realtyObject->getLatitude()->getValue()?>],
                        zoom: 14
                    },
                    showCopyright: true
                }
            );

            map.addChild(new YMapDefaultSchemeLayer());
            map.addChild(new YMapDefaultFeaturesLayer());

            const container = document.getElementById('objectMap');

            // --- Создание кнопки полноэкранного режима ---
            const fullscreenElement = document.createElement('div');
            fullscreenElement.className = 'fullscreen';

            // Функция переключения полноэкранного режима
            function toggleFullscreen() {
                if (!document.fullscreenElement) {
                    // Запоминаем исходные стили контейнера
                    initialContainerStyles = {
                        width: container.style.width,
                        height: container.style.height,
                        position: container.style.position,
                        top: container.style.top,
                        left: container.style.left,
                        zIndex: container.style.zIndex
                    };

                    // Растягиваем контейнер на весь экран
                    container.style.position = 'fixed';
                    container.style.top = '0';
                    container.style.left = '0';
                    container.style.width = '100vw';
                    container.style.height = '100vh';
                    container.style.zIndex = '10000';

                    // Запрашиваем полноэкранный режим
                    container.requestFullscreen().catch(err => {
                        console.error(`Ошибка при переходе в полноэкранный режим: ${err.message}`);
                        // Возвращаем стили обратно при ошибке
                        Object.assign(container.style, initialContainerStyles);
                    });
                } else {
                    // Выходим из полноэкранного режима
                    document.exitFullscreen();
                }
            }

            // Обработчик изменения полноэкранного режима
            function onFullscreenChange() {
                if (!document.fullscreenElement) {
                    // Восстанавливаем исходные стили контейнера
                    Object.assign(container.style, initialContainerStyles);
                    fullscreenElement.classList.remove('exit-fullscreen');

                    // Принудительно обновляем карту после изменения размера
                    setTimeout(() => {
                        if (map && typeof map.update === 'function') {
                            map.update();
                        }
                    }, 100);
                } else {
                    fullscreenElement.classList.add('exit-fullscreen');
                    // Обновляем карту после входа в полноэкранный режим
                    setTimeout(() => {
                        if (map && typeof map.update === 'function') {
                            map.update();
                        }
                    }, 100);
                }
            }

            document.addEventListener('fullscreenchange', onFullscreenChange);

            const fullscreenButton = new YMapControlButton({
                element: fullscreenElement,
                onClick: toggleFullscreen
            });

            // Добавляем кнопку полноэкранного режима
            const controls = new YMapControls({ position: 'right' });
            controls.addChild(fullscreenButton);
            map.addChild(controls);

            // 1. Создаем HTML-элемент для нашей иконки
            const markerElement = document.createElement('div');
            markerElement.className = 'custom-house-marker';
            // Можно добавить всплывающую подсказку
            //markerElement.title = data.name;
            //markerElement.innerHTML = '<div class="marker-info"><div class="info"><div class="title"><?=$realtyObject->getName()?></div><div class="description"><?=$realtyObject->getShortAddr()->getValue()?></div></div></div>';

            // 2. Создаем маркер, связывая элемент с координатами
            const customMarker = new YMapMarker(
                {
                    coordinates: [<?=$realtyObject->getLongitude()->getValue()?>, <?=$realtyObject->getLatitude()->getValue()?>],
                    draggable: false  // Можно включить перетаскивание, если нужно
                },
                markerElement
            );

            map.addChild(customMarker);
        }

        function initHighchartsContainer(id, yAxis, series) {

            Highcharts.chart(id, {
                chart: {
                    zooming: {
                        type: 'xy'
                    }
                },
                title: {
                    text: '',
                    align: 'left',
                },
                xAxis: {
                    type: 'datetime'
                },
                yAxis: yAxis,
                tooltip: {
                    shared: true,
                    formatter: function () {
                        var s = [];

                        $.each(this.points, function(i, point) {
                            s.push('<div>'+ point.series.name +' : '+
                                point.y +'</div>');
                        });

                        return '<strong>' + Highcharts.dateFormat('%e.%m.%Y', new Date(this.x)) + '</strong><br />' + s.join('<br />');
                    }
                },
                scrollbar: {
                    enabled: false,
                },
                series: series,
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
                                visible: false
                            }]
                        }
                    }]
                },
                credits: {
                    enabled: false
                }
            }, function(chart) {
                var arr = chart.options.exporting.buttons.contextButton.menuItems;
                var index = arr.indexOf("viewData");
                if (index !== -1) arr.splice(index, 1);
            });
        }

        $(document).ready(function () {

            $(".realty-slider").each(function () {

                if ($(this).data("init") != true) new ZoneSlider(this);
                $(this).data("init", true);
            });


            initMap();

            $(document).on('click', '.object-ajax-request-form', function() {

                const objectId = $(this).data('id');
                $('#requestFormModal input[name="oid"]').val(objectId);
                $('#requestFormModal form .form-body').show();
                $('#requestFormModal form').find(".form-result").addClass('d-none').html('');

            });

            $(".ajax-form").on('submit', function(e) {

                e.preventDefault();

                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                var originalText = $btn.text();

                $btn.prop('disabled', true).text('Отправка...');
                $form.find(".alert").addClass('d-none');

                grecaptcha.ready(function() {

                    grecaptcha.execute(RECAPTCHA_SITE_KEY, {action: 'submit'})
                        .then(function (token) {

                            $.ajax({
                                url: $form.attr('action'),
                                type: $form.attr('method') || 'POST',
                                data: $form.serialize() + '&g-recaptcha-response=' + token,
                                dataType: 'json',
                                success: function (response) {

                                    if(response.success) {

                                        $form.find(".form-result").removeClass('d-none').addClass("alert alert-success").html(response.message);
                                        $form.find("[data-reset='Y']").val('');
                                        $form.find(".form-body").hide();

                                    } else {

                                        Object.entries(response.errors).forEach(([key, error]) => {

                                            const $input = $form.find("[data-errors=" + key + "]");
                                            if($input.length > 0) $input.html(error).removeClass('d-none');
                                        });
                                    }

                                    $btn.prop('disabled', false).text(originalText);
                                },
                                error: function (xhr, status, error) {

                                    console.error('Ошибка:', error);
                                    $btn.prop('disabled', false).text(originalText);
                                }
                            });

                        });
                });
            });

            $("input[name=phone]").each(function() {
                IMask(
                    this,
                    {
                        mask: '+{7} (000) 000-00-00'/*,
                    lazy: false,
                    placeholderChar: '_'*/
                    }
                )
            });

            const date = new Date();
            const offset = date.getTimezoneOffset();

            Highcharts.setOptions({
                time: {
                    timezoneOffset: offset
                }
            });

            $(".btn-ajax-highcharts-modal").click(function() {

                $.ajax({
                    url: '/realty/sales/ajax/statistics/?id=' + $(this).data("id") + '&type=' + $(this).data("type"),
                    success: function (response) {

                        if(response.success) {

                            $("#ajaxHighchartsModal .modal-title").html(response.title);

                            let yAxis = [];
                            response.data.yAxis.forEach((item, index) => {
                                yAxis.push({
                                    labels: {
                                        format: '{value}'
                                    },
                                    title: {
                                        text: item.title,
                                    },
                                    opposite: (index % 2 === 0 ? false : true)
                                });
                            });

                            let series = [];
                            response.data.series.forEach((item, index) => {
                                series.push({
                                    name: item.title,
                                    type: 'spline',
                                    yAxis: item.yAxis,
                                    data: item.data,
                                    marker: {
                                        enabled: false
                                    },
                                    dashStyle: 'line',
                                    tooltip: {
                                        valueSuffix: ''
                                    }
                                });
                            });

                            initHighchartsContainer(
                                'highcharts-modal-statistics-container',
                                yAxis,
                                series
                            );
                        }
                    }
                });
            });
        });

    </script>
    <?php if(false && $USER->IsAdmin()) { ?>
    <pre style="font-family: monospace;"><?php $timer->printReport(); ?></pre>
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

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
