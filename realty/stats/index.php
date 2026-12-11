<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Kimet\Trade\Entities\Helpers\IBlock;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Статистика реализации квартир");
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
    foreach ($regions as $region) $codeRegions[$region->getId()] = $region->getCode();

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
    $statsCities = [];
    $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_OBJECT", "UF_SECTION", "UF_PARAM", "UF_VALUE"],
            "filter" => ["UF_DATE" => $startStatDate, "UF_BLOCK" => "sales"]
    ])->fetchAll();
    foreach ($statObjects as $statObject) {

        //$stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
        if($statObject["UF_OBJECT"]) $stats[$statObject["UF_OBJECT"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
        if($statObject["UF_SECTION"]) $statsCities[$statObject["UF_SECTION"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
    }
    unset($statObjects);

    $prevStats = [];
    $prevStatsCities = [];
    $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_OBJECT", "UF_SECTION", "UF_PARAM", "UF_VALUE"],
            "filter" => ["UF_DATE" => $prevStartStatDate, "UF_BLOCK" => "sales"]
    ])->fetchAll();
    foreach ($statObjects as $statObject) {

        //$prevStats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
        if($statObject["UF_OBJECT"]) $prevStats[$statObject["UF_OBJECT"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
        if($statObject["UF_SECTION"]) $prevStatsCities[$statObject["UF_SECTION"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
    }
    unset($statObjects);

    $realtyObjectBySections = [];
    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID'/*, 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY', 'UPDATE_DATE', 'INVEST_MERGE', 'IPOTEKA_MERGE'*/],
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

                if (array_key_exists($realtyObject->getId(), $stats)) {

                    $apartmentsAggTotal += floatval($stats[$realtyObject->getId()]["apartmentsAggTotal"] - $stats[$realtyObject->getId()]["apartmentsAggRealised"]);
                    if (array_key_exists($realtyObject->getId(), $prevStats)) $apartmentsAggRealised += floatval($stats[$realtyObject->getId()]["apartmentsAggRealised"] - $prevStats[$realtyObject->getId()]["apartmentsAggRealised"]);
                }
                //echo "<br />".$realtyObject->getName().": ".$apartmentsAggTotal." - ".$apartmentsAggRealised."<br />";
                //var_dump($stats[$realtyObject->getId()]);
                //var_dump($prevStats[$realtyObject->getId()]);
            }

            $data[] = [
                    'id' => $city->getId(),
                    'url' => $city->getIblockSectionId() ? '/realty/sales/' . $codeRegions[$city->getIblockSectionId()] . '/' . $city->getCode() . '/' : '/realty/sales/' . $city->getCode() . '/' . preg_replace("/-gorod/iu", "", $city->getCode()) . '/',
                    'sectionId' => $city->getIblockSectionId(),
                    'name' => $city->getName(),
                    'apartmentsAggRealised' => $apartmentsAggRealised,
                    'apartmentsAggTotal' => $apartmentsAggTotal,
                    'avgPrice' => $statsCities[$city->getId()]["avgPrice"] ?? "-",
                    'months' => $apartmentsAggRealised > 0 ? round($apartmentsAggTotal / $apartmentsAggRealised, 1) : "-",
                    'years' => $apartmentsAggRealised > 0 ? round(($apartmentsAggTotal / $apartmentsAggRealised) / 12, 1) : "-",
            ];
        }
    }

    file_put_contents($_SERVER["DOCUMENT_ROOT"] . '/tools/realty/stats/data.' . date("m.Y") . '.months.json', json_encode($data));

    $dirPath = $_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/';
    $cdir = scandir($dirPath);
    $allData = [];
    foreach ($cdir as $key => $value) {

        if (!is_dir($dirPath . $value) && preg_match("/^data\.([0-9]{2}\.[0-9]{4})\.months\.json$/iu", $value, $regs)) {

            $stats = [
                "apartmentsAggRealised" =>  0,
                "apartmentsAggTotal" => 0,
                "years" => 0
            ];

            $cnt = 0;
            $content = json_decode(file_get_contents($dirPath . $value), true);
            foreach ($content as $param => $value) {

                if($value["years"] != "-") {

                    $stats["apartmentsAggRealised"] += $value["apartmentsAggRealised"];
                    $stats["apartmentsAggTotal"] += $value["apartmentsAggTotal"];
                    //$stats["years"] += $value["years"];
                    $cnt++;
                }
            }

            $stats["years"] = round(($stats["apartmentsAggTotal"] / $stats["apartmentsAggRealised"]) / 12, 1);

            $datetime = DateTime::createFromFormat('d.m.Y', '01.'.$regs[1]);
            $timestamp = $datetime->getTimestamp();

            $stats["timestamp"] = $timestamp;

            $allData[$regs[1]] = $stats;
        }
    }

    file_put_contents($_SERVER["DOCUMENT_ROOT"] . '/tools/realty/stats/data.all.json', json_encode($allData));

} else {

    $asset = \Bitrix\Main\Page\Asset::getInstance();

    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/stock.js", true);
    $asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

    $date = new \Bitrix\Main\Type\Date();
    $filename = $_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/data.'.$date->format("m.Y").'.months.json';
    while(!file_exists($filename)) {

        $date->add('-1M');
        $filename = $_SERVER["DOCUMENT_ROOT"].'/tools/realty/stats/data.'.$date->format("m.Y").'.months.json';
    }

    $prevData = clone $date;
    do {
        $prevData->add('-1M');
        $filenamePrev = $_SERVER["DOCUMENT_ROOT"] . '/tools/realty/stats/data.' . $prevData->format("m.Y") . '.months.json';
    } while (!file_exists($filenamePrev));

    $content = json_decode(file_get_contents($filename), true);
    $contentPrev = json_decode(file_get_contents($filenamePrev), true);

    $filenameAll = $_SERVER["DOCUMENT_ROOT"] . '/tools/realty/stats/data.all.json';
    $contentAll = json_decode(file_get_contents($filenameAll), true);

    $stats = [];
    $statObjects = RealtyObjectsStatTable::getList([
            "select" => ["UF_OBJECT", "UF_PARAM", "UF_VALUE"],
            "filter" => ["UF_DATE" => $startStatDate, "UF_BLOCK" => "sales"]
    ])->fetchAll();
    foreach ($statObjects as $statObject) {

        //$stats[$statObject->getUfObject()][$statObject->getUfParam()] = $statObject->getUfValue();
        $stats[$statObject["UF_OBJECT"]][$statObject["UF_PARAM"]] = $statObject["UF_VALUE"];
    }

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

    $dataPrev = [];
    foreach($contentPrev as $item) {

        if($item["name"] == "им Свердлова") continue;

        if(!$item["sectionId"]) $dataPrev[1000000 + $item["id"]] = $item;
        else if(!array_key_exists($item["sectionId"], $data)) $dataPrev[$item["sectionId"]] = $item;
        else {

            if($dataPrev[$item["sectionId"]]["apartmentsAggTotal"] < $item["apartmentsAggTotal"])
                $dataPrev[$item["sectionId"]] = $item;
        }
    }

    $years = array_column($data, 'years');
    array_multisort($years, SORT_DESC, $data);

    ?>
    <figure class="highcharts-figure">
        <div id="highcharts-container" style="height: 300px;"></div>
    </figure>
    <h2>Данные на 12.<?=$date->format("m.Y")?> по регионам</h2>
    <table class="table table-responsive">
        <thead>
        <tr>
            <th>Город</th>
            <th>Средняя цена, руб.</th>
            <th>Реализовано квартир за мес.</th>
            <th>Всего квартир в продаже</th>
            <th>Навес, лет</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($data as $key => $item) {

            if($item["sectionId"] > 0) $itemPrev = $dataPrev[$item["sectionId"]];
            else $itemPrev = $dataPrev[1000000 + $item["id"]];

            if($item["apartmentsAggTotal"] > 1000 && $item["apartmentsAggRealised"] >= 0) {

                ?>
                <tr>
                    <td><a href="<?=$item["url"]?>" target="_blank"><?=$item["name"]?></a></td>
                    <?php $delta = ($item["avgPrice"] - $itemPrev["avgPrice"]); ?>
                    <td>
                        <?=number_format($item["avgPrice"], 0, '.', ' ')?>
                        <?php if($delta != 0 && $delta != $item["avgPrice"]) { ?>
                            <sup class="<?=$delta > 0 ? "text-success" : "text-danger"?>">&nbsp;<?=sprintf("%+d", $delta)?></sup>
                        <?php } ?>
                    </td>
                    <?php $delta = ($item["apartmentsAggRealised"] - $itemPrev["apartmentsAggRealised"]); ?>
                    <td><?=$item["apartmentsAggRealised"]?><sup class="<?=$delta > 0 ? "text-success" : "text-danger"?>">&nbsp;<?=sprintf("%+d", $delta)?></sup></td>
                    <?php $delta = ($item["apartmentsAggTotal"] - $itemPrev["apartmentsAggTotal"]); ?>
                    <td><?=$item["apartmentsAggTotal"]?><sup class="<?=$delta > 0 ? "text-success" : "text-danger"?>">&nbsp;<?=sprintf("%+d", $delta)?></sup></td>
                    <?php $delta = (floatval($item["years"]) - floatval($itemPrev["years"])); ?>
                    <td><?=$item["years"]?><sup class="<?=$delta > 0 ? "text-success" : "text-danger"?>">&nbsp;<?=sprintf("%+.1f", $delta)?></sup></td>
                </tr>
                <?php
            }
        } ?>
        </tbody>
    </table>
    <script type="text/javascript">

        $(document).ready(function() {

            var chart = Highcharts.chart('highcharts-container', {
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
                yAxis: [
                    {
                        labels: {
                            format: '{value}'
                        },
                        title: {
                            text: 'Квартир, шт.',
                        },
                        opposite: false
                    }, {
                        labels: {
                            enabled: false
                        },
                        title: {
                            enabled: false
                        },
                        opposite: false
                    },
                    {
                        labels: {
                            format: '{value}',
                            enabled: false
                        },
                        title: {
                            text: 'Навес, лет',
                        },
                        opposite: true
                    }
                ],
                tooltip: {
                    shared: true,
                    formatter: function () {
                        var s = [];

                        $.each(this.points, function(i, point) {
                            s.push('<div>'+ point.series.name +' : '+
                                point.y +'</div>');
                        });

                        return s.join('<br />');
                    }
                },
                scrollbar: {
                    enabled: false,
                },
                series: [
                    {
                        name: 'Квартир в продаже',
                        type: 'spline',
                        yAxis: 0,
                        <?php
                            $data = [];
                            foreach ($contentAll as $item) $data[] = '['.$item["timestamp"].'000,'.$item["apartmentsAggTotal"].']';
                        ?>
                        data: [<?=implode(", ", $data)?>],
                        marker: {
                            enabled: false
                        },
                        dashStyle: 'shortdot',
                        tooltip: {
                            valueSuffix: ''
                        },
                        zIndex: 2
                    },
                    {
                        name: 'Реализовано квартир за мес.',
                        type: 'spline',
                        yAxis: 1,
                        <?php
                        $data = [];
                        foreach ($contentAll as $item) $data[] = '['.$item["timestamp"].'000,'.$item["apartmentsAggRealised"].']';
                        ?>
                        data: [<?=implode(", ", $data)?>],
                        marker: {
                            enabled: false
                        },
                        dashStyle: 'line',
                        tooltip: {
                            valueSuffix: ''
                        },
                        zIndex: 1
                    },
                    {
                        name: 'Навес, лет',
                        type: 'column',
                        yAxis: 2,
                        <?php
                        $data = [];
                        foreach ($contentAll as $item) $data[] = '['.$item["timestamp"].'000,'.$item["years"].']';
                        ?>
                        data: [<?=implode(", ", $data)?>],
                        marker: {
                            enabled: true
                        },
                        dashStyle: 'shortdot',
                        tooltip: {
                            valueSuffix: ''
                        },
                        zIndex: 0,
                        opacity: 0.7,
                        pointWidth: 30
                    }
                ],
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
                                labels: {
                                    align: 'left',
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
        });

    </script>
    <?php
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
