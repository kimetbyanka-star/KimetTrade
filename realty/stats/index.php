<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Kimet\Trade\Entities\Helpers\IBlock;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Статистика реализации квартир за месяц");
$APPLICATION->SetPageProperty("description", "Статистика продаж новостроек по регионам России в 2026 году. Количество проданных квартир, средняя цена.");
$APPLICATION->SetPageProperty("keywords", "средняя цена, проданные квартиры, статистика, недвижимость, анализ");


if($_REQUEST["recalc"] == "Y") {

    $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

    $codeRegions = [];
    $regions = $entity::getList([
        "select" => ["ID", "CODE"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => false
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();
    foreach($regions as $region) $codeRegions[$region->getId()] = $region->getCode();

    $cities = $entity::getList([
        "select" => ["*", "UF_STATS", "UF_PREV_STATS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "UF_IS_CITY" => true,
            //"ID" => 4662
        ],
        'order' => ['NAME' => 'ASC']
    ])->fetchCollection();

    $startStatDate = \COption::GetOptionString("kimet", "start_stat_date", "");
    $prevStartStatDate = \COption::GetOptionString("kimet", "prev_start_stat_date", "");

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

    $realtyObjectBySections = [];
    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY', 'UPDATE_DATE', 'INVEST_MERGE', 'IPOTEKA_MERGE'],
        'filter' => [
            'STATUS.VALUE' => 2056
        ]
    ])->fetchCollection();
    foreach ($realtyObjects as $realtyObject) {

        $realtyObjectBySections[$realtyObject->getIblockSectionId()][$realtyObject->getId()] = $realtyObject;
    }

    $data = [];
    foreach ($cities as $city) {

        $apartmentsAggRealised = 0;
        $apartmentsAggTotal = 0;

        if (array_key_exists($city->getId(), $realtyObjectBySections)) {

            foreach ($realtyObjectBySections[$city->getId()] as $realtyObject) {

                if(array_key_exists($realtyObject->getId(), $stats)) {

                    $apartmentsAggTotal += floatval($stats[$realtyObject->getId()]["apartmentsAggTotal"] - $stats[$realtyObject->getId()]["apartmentsAggRealised"]);
                    if(array_key_exists($realtyObject->getId(), $prevStats)) $apartmentsAggRealised += floatval($stats[$realtyObject->getId()]["apartmentsAggRealised"] - $prevStats[$realtyObject->getId()]["apartmentsAggRealised"]);
                }
                //echo "<br />".$realtyObject->getName().": ".$apartmentsAggTotal." - ".$apartmentsAggRealised."<br />";
                //var_dump($stats[$realtyObject->getId()]);
                //var_dump($prevStats[$realtyObject->getId()]);
            }

            $data[] = [
                'id' => $city->getId(),
                'url' => $city->getIblockSectionId() ? '/realty/sales/'.$codeRegions[$city->getIblockSectionId()].'/'.$city->getCode().'/' : '/realty/sales/'.$city->getCode().'/'.preg_replace("/-gorod/iu", "", $city->getCode()).'/',
                'sectionId' => $city->getIblockSectionId(),
                'name' => $city->getName(),
                'apartmentsAggRealised' => $apartmentsAggRealised,
                'apartmentsAggTotal' => $apartmentsAggTotal,
                'months' => $apartmentsAggRealised > 0 ? round($apartmentsAggTotal / $apartmentsAggRealised, 1) : "-",
                'years' => $apartmentsAggRealised > 0 ? round(($apartmentsAggTotal / $apartmentsAggRealised) / 12, 1) : "-",
            ];
        }
    }

    file_put_contents($_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/data.'.date("m.Y").'.months.json', json_encode($data));

} else {

    $filename = $_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/data.'.date("m.Y").'.months.json';
    if(!file_exists($filename)) $filename = $_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/data.'.(date("m") - 1).".".date("Y").'.months.json';
    $content = json_decode(file_get_contents($filename), true);

    $data = [];
    foreach($content as $item) {

        if($item["name"] == "им Свердлова") continue;

        if(!$item["sectionId"]) $data[1000000 + $item["id"]] = $item;
        else if(!array_key_exists($item["sectionId"], $data)) $data[$item["sectionId"]] = $item;
        else {

            if($data[$item["sectionId"]]["apartmentsAggTotal"] < $item["apartmentsAggTotal"])
                $data[$item["sectionId"]] = $item;
        }
    }

    $years = array_column($data, 'years');
    array_multisort($years, SORT_DESC, $data);

    ?>
    <table class="table table-responsive">
        <thead>
        <tr>
            <th>Город</th>
            <th>Реализовано квартир</th>
            <th>Всего квартир</th>
            <th>Навес, лет</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($data as $item) {

            if($item["apartmentsAggTotal"] > 1000 && $item["apartmentsAggRealised"] >= 0) {

                ?>
                <tr>
                    <td><a href="<?=$item["url"]?>" target="_blank"><?=$item["name"]?></a></td>
                    <td><?=$item["apartmentsAggRealised"]?></td>
                    <td><?=$item["apartmentsAggTotal"]?></td>
                    <td><?=$item["years"]?></td>
                </tr>
                <?php
            }
        } ?>
        </tbody>
    </table>
    <?php
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
