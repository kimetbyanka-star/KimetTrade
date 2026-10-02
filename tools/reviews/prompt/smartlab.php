<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$id = intval($_REQUEST["id"]);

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

$arFilter = Array(
    "IBLOCK_ID" => 15,
    "ACTIVE" => "Y",
    "ID" => $id
);

$rsReview = CIBlockElement::GetList([], $arFilter, false, false,  ["ID", "NAME", "PREVIEW_TEXT", "DETAIL_TEXT", "DETAIL_PAGE_URL", "PROPERTY_*"]);
if($obReview = $rsReview->GetNextElement()) {

    $arReview = $obReview->GetFields();
    $arReview["PROPERTIES"] = $obReview->GetProperties();

    echo "Напиши зажигательный пост для сайта smartlab.ru. Учти, что аудитория ресурса - частные инвесторы, чтобы он как можно больше цеплял аудиторию, используй красноречие, НЛП и шутки. <br />";
    echo "Соблюдая оптимальный размер поста, чтобы люди могли его без напряга дочитывать.<br />";
    echo "Делай усиливающую разметку. 200 слов.<br /><br />";
    echo "Далее текст обзора из которого надо сделать пост.<br /><br />";
    echo "<h1>".$arReview["NAME"]."</h1>";
    echo $arReview["DETAIL_TEXT"];
    echo "<br /><hr /><br />";
    echo "Еще больше информации за неделю: <a href=\"https://mercadoor.ru".$arReview["DETAIL_PAGE_URL"]."\">https://mercadoor.ru".$arReview["DETAIL_PAGE_URL"]."</a>";
    echo "<br /><br />Telegram: <a href=\"https://t.me/Mercadoor\">@Mercadoor</a> | Max: <a href=\"https://max.ru/id760213133605_biz\">Mercadoor.Инвест</a> | <a href=\"https://mercadoor.ru/\">https://mercadoor.ru/</a>";

    if($arReview["PROPERTIES"]["NEWS"]["VALUE"]) {

        $arReview["NEWS"] = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
            [
                'filter' => [
                    '=ACTIVE' => 'Y',
                    'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                    'ID' => $arReview["PROPERTIES"]["NEWS"]["VALUE"]
                ],
                'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
                'order' => ['ACTIVE_FROM' => 'DESC']
            ]
        )->fetchCollection();

        $newsIds = [];
        $arReview["TICKERS"] = [];
        foreach ($arReview["NEWS"] as $newsItem) {

            $newsIds[] = $newsItem->getId();
            $ticker = $newsItem->getTicker()?->getElementList()[0];
            if(!array_key_exists($ticker->getId(), $arReview["TICKERS"])) $arReview["TICKERS"][$ticker->getId()] = $ticker;
        }

        $estimationNews = \Kimet\Trade\Entities\Content\AiEstimationNewsTable::getList([
            'filter' => [
                'UF_NEWS' => $newsIds
            ],
            'select' => ['ID', 'UF_NEWS', 'UF_RATE', 'UF_RATE_POWER']
        ])->fetchCollection();

        $arReview["ESTIMATION_NEWS_RATES"] = [];
        $arReview["ESTIMATION_NEWS_POWERS"] = [];
        foreach ($estimationNews as $estimation) {
            $arReview["ESTIMATION_NEWS_RATES"][$estimation->getUfNews()][] = $estimation->getUfRate();
            $arReview["ESTIMATION_NEWS_POWERS"][$estimation->getUfNews()][] = $estimation->getUfRatePower();
        }
    }

    if($arReview["PROPERTIES"]["JSON_DATA"]["VALUE"]["TEXT"]) {

        $arReview["JSON_DATA"] = json_decode(htmlspecialcharsBack($arReview["PROPERTIES"]["JSON_DATA"]["VALUE"]["TEXT"]), true);

        if($arReview["JSON_DATA"]) { ?>
                <h2>Влияние на новостной фон</h2>
                    <?php foreach ($arReview["JSON_DATA"] as $dataItem) {

                        $ticker = $arReview["TICKERS"][$dataItem["TICKER"]];
                        if($ticker) {

                            $startValue = getRateType($dataItem["START_RATE"]["VALUE"]);
                            $finishValue = getRateType($dataItem["FINISH_RATE"]["VALUE"]);
                        ?>
                        <div style="margin-bottom: 20px;">
                            <a class="btn btn-sm btn-outline-secondary" href="/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getName()?></a>: <span style="font-weight: bold; <?=$startValue["style"]?>"><?=$startValue["title"]?></span> <span>→</span>  <span style="font-weight: bold; <?=$finishValue["style"]?>"><?=$finishValue["title"]?></span>
                        </div>
                        <?php } ?>
                    <?php } ?>
        <?php }
    }
}