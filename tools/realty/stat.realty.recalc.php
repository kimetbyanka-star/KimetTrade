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

    $statObjects = RealtyObjectsStatTable::getList([
        "filter" => ["UF_DATE" => $startStat->getUfDate(), "UF_BLOCK" => "sales"]
    ])->fetchCollection();
    foreach($statObjects as $statObject) {

        $stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
    }

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY'],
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
                "avgPrice" => count($arAvgPrices) ? round(array_sum($arAvgPrices) / count($arAvgPrices), 0) : 0,
                "squareLiving" => $fSquareLiving,
                "cntObjects" => count($realtyObjectBySections[$city->getId()]),
                "cntSaleObjects" => count($arApartmentsAggPerc),
                "apartmentsAggTotal" => $fApartmentsAggTotal,
                "apartmentsAggRealised" => $fApartmentsAggRealised,
                "apartmentsAggPerc" => count($arApartmentsAggPerc) ? round(array_sum($arApartmentsAggPerc) / count($arApartmentsAggPerc), 0) : 0
            ];

            $city->setUfVisible(true);
            $city->setUfStats(json_encode($arStatData));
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

    $regions = $entity::getList([
        "select" => ["*", "UF_FBS_REGION"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "DEPTH_LEVEL" => true
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    foreach($regions as $region) {

        $regionRealtyObjects = [];

        if(array_key_exists($region->getId(), $realtyObjectBySections)) {

            $regionRealtyObjects = $realtyObjectBySections[$region->getId()];

        } else if(array_key_exists($region->getId(), $existRegionIds)) {

            foreach ($existRegionIds[$region->getId()] as $cityId) {

                $regionRealtyObjects = array_merge($regionRealtyObjects, $realtyObjectBySections[$cityId]);
            }
        }

        if(count($regionRealtyObjects)) {

            echo $region->getName()." - ".count($regionRealtyObjects)."<br />";

            foreach($regionRealtyObjects as $regionRealtyObject) {

                $stat = $stats[$regionRealtyObject->getId()];

                if($regionRealtyObject->getAvgPrice()->getValue() > 0 && !empty($regionRealtyObject->getDateReady()->getValue()) && $stat["apartmentsAggTotal"] > 0 && $stat["apartmentsAggPerc"] < 100) {

                    echo $regionRealtyObject->getId()." | ".$regionRealtyObject->getName()." = ".$regionRealtyObject->getDateReady()->getValue()." | ".$regionRealtyObject->getAvgPrice()->getValue()."<br />";

                    $enumRegion = $fbsRegions[$region->getUfFbsRegion()];
                    $enumMarket = $fbsMarkets["MARKET1"];
                    $enumType = $fbsTypes["1TYPE"];

                    $startDate = new \Bitrix\Main\Type\Date();
                    $startDate->add("- ".(12 * 10 + 1)." months");

                    $readyDate = new \Bitrix\Main\Type\Date($regionRealtyObject->getDateReady()->getValue(), "Y-m-d");
                    $readyDate->add("- ".(12 * 10 + 1)." months");

                    $calculator = new \Kimet\Trade\Helpers\Realty\InvestmentRealtyAgainstDepositCalculate($enumRegion, $enumMarket, $enumType, $regionRealtyObject->getAvgPrice()->getValue(), 10, $startDate, true, $readyDate);
                    $result = $calculator->calculate();

                    if($result["finishDateRealtyPrice"] > 0) {

                        $rate = round((($result["finishDateRealtyPrice"] + $result["totalRentSum"]) / $result["accumulateDepositSum"] - 1) * 100, 0);

                        $regionRealtyObject->setInvestMerge($rate);
                        $regionRealtyObject->save();
                    }
                }
            }
        }
    }
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
