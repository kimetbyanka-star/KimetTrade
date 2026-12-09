<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Kimet\Trade\Entities\Helpers\IBlock;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ПЕРЕСЧЕТ СТАТИСТИКИ: НАШ.ДОМ.РФ");

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
$existRegionIds = [];

$fbsRegions = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'REGION', ['VALUE' => 'ASC'], false);

$fbsMarkets = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'MARKET');

$fbsTypes = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'TYPE');

if($startStat = RealtyObjectsStatTable::getList([
    "select" => ["UF_DATE"],
    "filter" => ["UF_BLOCK" => "sales"],
    "order" => ["UF_DATE" => "DESC"],
    "limit" => 1
])->fetchObject()) {

    $stats = [];
    $realtyObjectBySections = [];

    $startStatDate = \COption::GetOptionString("kimet",  "start_stat_date", "");
    if($startStat->getUfDate()->format("d.m.Y") != $startStatDate) {

        \COption::SetOptionString("kimet", "prev_start_stat_date", $startStatDate);
        \COption::SetOptionString("kimet", "start_stat_date", $startStat->getUfDate()->format("d.m.Y"));
    }

    $statObjects = RealtyObjectsStatTable::getList([
        "select" => ["UF_OBJECT", "UF_PARAM", "UF_VALUE"],
        "filter" => ["UF_DATE" => $startStat->getUfDate(), "UF_BLOCK" => "sales"]
    ])->fetchAll();
    foreach($statObjects as $statObject) {

        //$stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
        $stats[$statObject["UF_OBJECT"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
    }
    unset($statObjects);

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY', 'UPDATE_DATE', 'INVEST_MERGE', 'IPOTEKA_MERGE'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            //'ID' => array_keys($stats)
        ]
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $realtyObjectBySections[$realtyObject->getIblockSectionId()][$realtyObject->getId()] = $realtyObject;
    }

    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
    $cities = $entity::getList([
        "select" => ["*", "UF_STATS", "UF_PREV_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => true
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($cities as $city) {

        if(array_key_exists($city->getId(), $realtyObjectBySections)) {

            $arAvgPrices = [];
            $fSquareLiving = 0;
            $fApartmentsAggTotal = 0;
            $fApartmentsAggRealised = 0;
            $arApartmentsAggPerc = [];
            foreach($realtyObjectBySections[$city->getId()] as $realtyObject) {

                if($realtyObject->getAvgPrice()->getValue() > 0) $arAvgPrices[] = $realtyObject->getAvgPrice()->getValue();
                $fSquareLiving += floatval($realtyObject->getSquareLiving()->getValue());

                if(array_key_exists($realtyObject->getId(), $stats)) {

                    $fApartmentsAggTotal += floatval($stats[$realtyObject->getId()]["apartmentsAggTotal"]);
                    $fApartmentsAggRealised += floatval($stats[$realtyObject->getId()]["apartmentsAggRealised"]);
                    if(floatval($stats[$realtyObject->getId()]["apartmentsAggPerc"]) > 0) $arApartmentsAggPerc[] = floatval($stats[$realtyObject->getId()]["apartmentsAggPerc"]);
                }
            }

            $arStatData = [
                "minPrice" => $arAvgPrices ? min($arAvgPrices) : 0,
                "maxPrice" => $arAvgPrices ? max($arAvgPrices) : 0,
                "avgPrice" => count($arAvgPrices) ? round(array_sum($arAvgPrices) / count($arAvgPrices), 0) : 0,
                "squareLiving" => $fSquareLiving,
                "cntObjects" => count($realtyObjectBySections[$city->getId()]),
                "cntSaleObjects" => count($arApartmentsAggPerc),
                "apartmentsAggTotal" => $fApartmentsAggTotal,
                "apartmentsAggRealised" => $fApartmentsAggRealised,
                "apartmentsAggPerc" => count($arApartmentsAggPerc) ? round(array_sum($arApartmentsAggPerc) / count($arApartmentsAggPerc), 0) : 0
            ];

            $city->setUfVisible(true);

            if($city->getUfStats() != json_encode($arStatData)) {

                $city->setUfPrevStats($city->getUfStats());
                $city->setUfStats(json_encode($arStatData));
                $city->setUfMinPrice($arStatData["minPrice"]);
                $city->setUfMaxPrice($arStatData["maxPrice"]);
            }
            $city->save();

            $existRegionIds[$city->getIblockSectionId()][] = $city->getId();

        } else {

            $city->setUfVisible(false);
            $city->save();
        }

        echo $city->getId().": ".$city->getName()."<br />";
    }


    $regions = $entity::getList([
        "select" => ["*", "UF_FBS_REGION"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => false
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach ($regions as $region) {

        if(array_key_exists($region->getId(), $existRegionIds)) {

            $cityIds = $existRegionIds[$region->getId()];

            $region->setUfVisible(true);

        } else $region->setUfVisible(false);

        $region->save();
    }
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
