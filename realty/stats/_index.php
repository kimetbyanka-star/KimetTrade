<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

$APPLICATION->SetTitle("Статистика продаж новостроек по регионам России с 10 февраля по 10 марта 2026 года");
$APPLICATION->SetPageProperty("description", "Статистика продаж новостроек по регионам России с 10 февраля по 10 марта 2026 года. Количество проданных квартир, средняя цена.");
$APPLICATION->SetPageProperty("keywords", "средняя цена, проданные квартиры, статистика, недвижимость, анализ");

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$cacheFile = $_SERVER["DOCUMENT_ROOT"]."/data/realty/stats/stats.".date("Ym").".json";
$resultData = [];

if(file_exists($cacheFile)) {

    $resultData = json_decode(file_get_contents($cacheFile), true);

} else {

    $startStatDate = \COption::GetOptionString("kimet",  "start_stat_date", "");
    $prevStartStatDate = \COption::GetOptionString("kimet",  "prev_start_stat_date", "");

    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY', 'UPDATE_DATE'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            //'ID' => array_keys($stats)
        ]
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $realtyObjectBySections[$realtyObject->getIblockSectionId()][$realtyObject->getId()] = $realtyObject;
    }

    $stats = [];
    $statObjects = RealtyObjectsStatTable::getList([
        "filter" => ["UF_DATE" => $startStatDate, "UF_BLOCK" => "sales"]
    ])->fetchCollection();
    foreach ($statObjects as $statObject) {

        $stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
    }

    $prevStats = [];
    $statObjects = RealtyObjectsStatTable::getList([
        "filter" => ["UF_DATE" => $prevStartStatDate, "UF_BLOCK" => "sales"]
    ])->fetchCollection();
    foreach ($statObjects as $statObject) {

        $prevStats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
    }

    $regions = $entity::getList([
        "select" => ["*", "UF_STATS", "UF_PREV_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "DEPTH_LEVEL" => 1
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($regions as $region) {

        $resultData["REGIONS"][$region->getId()] = [
            'ID' => $region->getId(),
            'NAME' => $region->getName(),
            'CITIES' => []
        ];
    }

    $cities = $entity::getList([
        "select" => ["*", "UF_STATS", "UF_PREV_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => true
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($cities as $cityObject) {

        $arStats = json_decode($cityObject->getUfStats(), true);
        $arPrevStats = json_decode($cityObject->getUfPrevStats(), true);

        $cityData = [
            'ID' => $cityObject->getId(),
            'NAME' => $cityObject->getName(),
            'AVG_PRICE' => $arStats["avgPrice"],
            'REALISED' => 0
        ];

        foreach ($realtyObjectBySections[$cityObject->getId()] as $realtyObject) {

            $stat = $stats[$realtyObject->getId()];
            $prevStat = $prevStats[$realtyObject->getId()];

            if($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"] > 0)
                $cityData['REALISED'] += ($stat["apartmentsAggRealised"] - $prevStat["apartmentsAggRealised"]);
        }

        if(array_key_exists($cityObject->getIblockSectionId(), $resultData["REGIONS"])) {

            $resultData["REGIONS"][$cityObject->getIblockSectionId()]["CITIES"][$cityObject->getId()] = $cityData;

        } else if(array_key_exists($cityObject->getId(), $resultData["REGIONS"])) {

            $resultData["REGIONS"][$cityObject->getId()]["AVG_PRICE"] = $arStats["avgPrice"];
            $resultData["REGIONS"][$cityObject->getId()]["REALISED"] = $cityData["REALISED"];
        }
    }

    foreach($resultData["REGIONS"] as $regionKey => $region) {

        $totalRealised = 0;

        $totalAvgPrice = 0;
        $cntAvgPrice = 0;

        foreach($region["CITIES"] as $city) {

            if($city["AVG_PRICE"] > 0) {

                $totalAvgPrice += $city["AVG_PRICE"];
                $cntAvgPrice++;
            }

            if($city["REALISED"] > 0) $totalRealised += $city["REALISED"];
        }

        if($cntAvgPrice > 0) $resultData["REGIONS"][$regionKey]["AVG_PRICE"] = round($totalAvgPrice / $cntAvgPrice);
        if($totalRealised > 0) $resultData["REGIONS"][$regionKey]["REALISED"] = $totalRealised;
    }
}

?>
<table class="table table-responsive">
    <thead>
        <tr>
            <th>Регион</th>
            <th>Средняя цена кв.м., руб.</th>
            <th>Продано за месяц, шт.</th>
        </tr>
    </thead>
    <tbody>
<?php
$totalAvgPrice = 0;
$cntAvgPrice = 0;
$totalRealised = 0;
foreach($resultData["REGIONS"] as $region) {

    if($region["AVG_PRICE"] > 0) {

        $totalAvgPrice += $region["AVG_PRICE"];
        $cntAvgPrice++;
    }

    if($region["REALISED"] > 0) $totalRealised += $region["REALISED"];

    ?>
        <tr>
            <td><?=$region["NAME"]?></td>
            <td><?=($region["AVG_PRICE"] > 0 ? number_format($region["AVG_PRICE"], 0, '.', ' ') : 'нет данных')?></td>
            <td><?=($region["REALISED"] > 0 ? number_format($region["REALISED"], 0, '.', ' ') : 'нет данных')?></td>
        </tr>
<?php } ?>
    <tr>
        <th>Вся россия</th>
        <th><?=number_format($totalAvgPrice / $cntAvgPrice, 0, '.', ' ')?></th>
        <th><?=number_format($totalRealised, 0, '.', ' ')?></th>
    </tr>
    </tbody>
</table>
<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
