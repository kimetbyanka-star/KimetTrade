<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

if($APPLICATION->GetCurDir() == "/realty/sales/") {
    LocalRedirect("/realty/sales/moskva-gorod/moskva/");
    die();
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
        "select" => ["*", "UF_IS_CITY", "UF_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "CODE" => $region
        ],
    ])->fetchObject();
}

if($regionObject->getUfIsCity()) {

    $cityObject = $regionObject;

} else if($city) {

    $cityObject = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "CODE" => $city
        ],
    ])->fetchObject();
}

if($regionObject && $cityObject) {

    $arTitles = [];
    /*if(!$regionObject->getUfIsCity()) $arTitles = [$regionObject->getName(), $cityObject->getName()];
    else */$arTitles[] = "г. ". $cityObject->getName();

    $APPLICATION->SetTitle("Статистика продаж новостроек в ".implode(", ", $arTitles));
    $APPLICATION->SetPageProperty("description", "Анализ недвижимости. Статистика продаж новостроек в ".implode(", ", $arTitles).".");
    $APPLICATION->SetPageProperty("keywords", implode(", ", $arTitles).", статистика, недвижимость, анализ");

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
        <div class="row row-cols-auto">
            <div class="col">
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
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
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
        </div>
        <?php
        $arStats = json_decode($cityObject->getUfStats(), true);
        ?>
        <div class="container p-0 mt-4 mb-4">
            <div class="row gy-4">
                <div class="col-12 col-md-4">
                    <div class="card widget-card border-light shadow-sm bg-light">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title mb-3 rounded">В продаже</h5>
                                    <h4 class="card-subtitle text-body-secondary m-0"><?=$arStats["cntObjects"]?> домов</h4>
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
                    <div class="card widget-card border-light shadow-sm bg-light">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title mb-3 rounded">Средняя цена</h5>
                                    <h4 class="card-subtitle text-body-secondary m-0"><?=number_format($arStats["avgPrice"], 0, '.', ' ')?> руб.</h4>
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
                                            <p class="fs-7 mb-0"><?=number_format($arStats["apartmentsAggRealised"], 0, ',', ' ')?></p>
                                            <p class="fs-7 mb-0 text-secondary">проданных квартир</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card widget-card border-light shadow-sm bg-light">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-8">
                                    <h5 class="card-title widget-card-title mb-3 rounded">Уже продано</h5>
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
                                        <div>
                                            <p class="fs-7 mb-0"><?=number_format($arStats["apartmentsAggTotal"], 0, '.', ' ')?></p>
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
        <?php
        $ids = [];
        $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE'],
                'filter' => [
                    'STATUS.VALUE' => 2056,
                    'IBLOCK_SECTION_ID' => $cityObject->getId()
                ]
        ])->fetchCollection();
        foreach($realtyObjects as $realtyObject) $ids[] = $realtyObject->getId();

        $stats = [];
        if($startStat = RealtyObjectsStatTable::getList([
                "select" => ["UF_DATE"],
                "filter" => ["UF_BLOCK" => "sales"],
                "order" => ["UF_DATE" => "DESC"],
                "limit" => 1
        ])->fetchObject()) {

            $statObjects = RealtyObjectsStatTable::getList([
                    "filter" => ["UF_DATE" => $startStat->getUfDate(), "UF_BLOCK" => "sales"]
            ])->fetchCollection();
            foreach ($statObjects as $statObject) {

                $stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
            }
        }

        ?>
        <?php
        foreach($realtyObjects as $realtyObject) {

            $stat = $stats[$realtyObject->getId()];
        ?>
            <div class="card widget-card border-light shadow-sm mb-2">
                <div class="card-body p-2">
                    <div class="row">
                        <div class="col-12 col-sm-5 col-md-4 col-lg-3 col-xl-2">
                        <?php if($realtyObject->getPreviewPicture() > 0) {

                            $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

                            ?>
                            <img src="<?=$renderImage["src"]?>" class="img-fluid" alt="<?=$realtyObject->getName()?>">
                        <?php } ?>
                        </div>
                        <div class="col-12 col-sm-7 col-md-8 col-lg-9 col-xl-10">
                            <h5 class="card-title rounded mt-0"><?=$realtyObject->getName()?></h5>
                            <p class="card-text">
                                <div class="row">
                                    <div class="col">
                                        <?php if($realtyObject->getShortAddr()->getValue()) { ?>
                                            <div><strong><?=$realtyObject->getShortAddr()->getValue()?></strong></div>
                                        <?php } ?>
                                        <?php if($realtyObject->getDateReady()->getValue()) {

                                            $dateReady = new \Bitrix\Main\Type\DateTime($realtyObject->getDateReady()->getValue(), "Y-m-d");
                                            ?>
                                            <div>Ожидаемая готовность - <strong><?=$dateReady->format("d.m.Y")?></strong></div>
                                        <?php } ?>
                                        <?php if($stat) { ?>
                                        <div>Квартир в доме - <strong><?=$stat["apartmentsAggTotal"]?></strong> шт.</div>
                                        <div>Квартир реализовано - <strong><?=$stat["apartmentsAggRealised"]?></strong> шт.</div>
                                        <?php } ?>
                                        <?php if($realtyObject->getSquareLiving()->getValue()) { ?>
                                            <div>Общая площадь - <strong><?=number_format($realtyObject->getSquareLiving()->getValue(), 0, '.', ' ')?></strong> кв. м.</div>
                                        <?php } ?>
                                    </div>
                                    <div class="col">
                                        <?php if($realtyObject->getAvgPrice()->getValue()) { ?><div class="mb-3">Средняя цена - <strong><?=number_format($realtyObject->getAvgPrice()->getValue(), 0, '.', ' ')?></strong> руб.</div><?php } ?>
                                        <?php if($realtyObject->getInvestMerge()->getValue()) { ?>
                                        <div class="row row-cols-auto">
                                            <div class="col"><div class="badge <?=($realtyObject->getInvestMerge()->getValue() > 0 ? "bg-success" : "bg-danger")?> fs-4"><?=($realtyObject->getInvestMerge()->getValue())?> %</div></div>
                                            <div class="col" style="line-height: 18px"><a href="https://mercadoor.ru/realty/investment/">Инвестиционная привлекательность<br />против вклада</a></div>
                                        </div>
                                        <div class="mt-3"><a href="https://mercadoor.ru/realty/ipoteka/">Ипотека против вклада?</a></div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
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