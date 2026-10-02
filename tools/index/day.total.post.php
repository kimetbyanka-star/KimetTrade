<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИТОГИ: ГЕНЕРАЦИЯ");

$target = trim($_REQUEST["target"]);
if(empty($target)) $target = "telegram";

function getRateType($rate)
{

    $rateTypes = [
        -10 => [
            'title' => 'Крайне негативный',
            'style' => 'color: red;'
        ],
        -5 => [
            'title' => 'Негативный',
            'style' => 'color: red;'
        ],
        -3 => [
            'title' => 'Умеренно негативный',
            'style' => 'color: red;'
        ],
        0 => [
            'title' => 'Нейтральный',
            'style' => 'color: black;'
        ],
        2 => [
            'title' => 'Умеренно позитивный',
            'style' => 'color: green;'
        ],
        5 => [
            'title' => 'Позитивный',
            'style' => 'color: green;'
        ],
        7 => [
            'title' => 'Крайне позитивный',
            'style' => 'color: green;'
        ]
    ];

    $resultType = [];
    foreach ($rateTypes as $keyType => $rateType) {

        if ($rate >= $keyType) $resultType = $rateType;
        else break;
    }

    $resultType["value"] = $rate;

    return $resultType;
}

$tickers = [];

$news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
    [
        'filter' => [
            '=ACTIVE' => 'Y',
            'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
            '>=ACTIVE_FROM' => date("d.m.Y")
        ],
        'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
        'order' => ['ACTIVE_FROM' => 'DESC']
    ]
)->fetchCollection();

$newsIds = [];
foreach ($news as $newsObject) {

    $ticker = $newsObject->getTicker()->getElementList()[0];
    $tickers[$ticker->getId()] = $ticker;
    $newsIds[] = $newsObject->getId();
}

$estimationNews = \Kimet\Trade\Entities\Content\AiEstimationNewsTable::getList([
    'filter' => [
        'UF_NEWS' => $newsIds
    ],
    'select' => ['ID', 'UF_NEWS', 'UF_RATE', 'UF_RATE_POWER']
])->fetchCollection();

$estimationNewsRates = [];
$estimationNewsPowers = [];
foreach ($estimationNews as $estimation) {
    $estimationNewsRates[$estimation->getUfNews()][] = $estimation->getUfRate();
    $estimationNewsPowers[$estimation->getUfNews()][] = $estimation->getUfRatePower();
}

$connection = \Bitrix\Main\Application::getConnection();
$helper     = $connection->getSqlHelper();

$startDate = new \Bitrix\Main\Type\Date();

$tickerIdsSql = implode(',', array_map('intval', array_keys($tickers)));
$startDateSql = "'" . $helper->forSql($startDate->format("Y-m-d")) . "'";

$sql = "SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER
            FROM (
                SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER,
                       ROW_NUMBER() OVER (
                           PARTITION BY UF_TICKER
                           ORDER BY UF_DATETIME DESC
                       ) AS RN
                FROM i_indicator_estimations_history
                WHERE UF_INDICATOR = 790
                  AND UF_DATETIME < {$startDateSql}
                  AND UF_TICKER IN ({$tickerIdsSql})
            ) AS ranked
            WHERE RN = 1
            ORDER BY UF_DATETIME DESC
        ";

$startRows = $connection->query($sql)->fetchAll();

$sql = "SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER
            FROM (
                SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER,
                       ROW_NUMBER() OVER (
                           PARTITION BY UF_TICKER
                           ORDER BY UF_DATETIME DESC
                       ) AS RN
                FROM i_indicator_estimations_history
                WHERE UF_INDICATOR = 790
                  AND UF_DATETIME > {$startDateSql}
                  AND UF_TICKER IN ({$tickerIdsSql})
            ) AS ranked
            WHERE RN = 1
            ORDER BY UF_DATETIME DESC
        ";

$finishRows = $connection->query($sql)->fetchAll();

?>
<div class="d-flex mb-3">
    <a href="/tools/index/day.total.post.php?target=telegram" class="btn btn-sm  <?=($target == "telegram" ? "btn-success" : "btn-outline-secondary")?>">Telegram</a>
</div>
<?php if($target == "telegram") { ?>
<table class="table">
    <caption>Изменения информационного фона фондового рынка за день</caption>
    <thead>
        <tr><th>#</th><th>Начало дня</th><th>Окончание дня</th></tr>
    </thead>
    <tbody>
    <?php foreach($tickers as $ticker) {

        $startRow = [];
        foreach ($startRows as $row) {

            if($row["UF_TICKER"] == $ticker->getId()) {

                $startRow = $row;
                break;
            }
        }

        $finishRow = [];
        foreach ($finishRows as $row) {

            if($row["UF_TICKER"] == $ticker->getId()) {

                $finishRow = $row;
                break;
            }
        }

        ?>
        <tr><td><a href="https://mercadoor.ru/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getName()?></a></td><td><strong><?=$startRow["UF_RATE"]?></strong> / <?=getRateType($startRow["UF_RATE"])["title"]?></td><td><strong><?=$finishRow["UF_RATE"]?></strong> / <?=getRateType($finishRow["UF_RATE"])["title"]?></td></tr>
    <?php } ?>
    </tbody>
</table>
    <?php
    foreach ($news as $newsObject) {

        $ticker = $newsObject->getTicker()->getElementList()[0];
        $rate = round(array_sum($estimationNewsRates[$newsObject->getId()]) / count($estimationNewsRates[$newsObject->getId()]), 2);
        $power = round(array_sum($estimationNewsPowers[$newsObject->getId()]) / count($estimationNewsPowers[$newsObject->getId()]), 2);

        $standartPreviewText = false;
        $previewText = trim($newsObject->getPreviewText());
        if(preg_match_all('/<ul>/iu', $previewText, $matches)) {

            if(count($matches[0]) == 3) $standartPreviewText = true;
        }

        ?>
        <strong>[ <?=$ticker->getName()?> ]</strong> <?=$newsObject->getName()?> [Оценка: <?=$rate?>, Сила: <?=$power?>] <br />
        <?=$previewText?>
        <br /><br />
        <?php
    }
    ?>
<br /><br />
    <strong>Обратите внимание:</strong> оценка и сила новости определены с помощью искусственного интеллекта. Возможны неточности в интерпретации фактов и степени важности материала.
<?php } ?>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");