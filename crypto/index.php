<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Технический анализ криптовалют");
$APPLICATION->SetPageProperty("description", "Глубокий технический анализ крипторынка. Метрики в связке с классическим ТА. Инструменты для принятия взвешенных решений.");
$APPLICATION->SetPageProperty("keywords", "технический анализ криптовалют, анализ графиков, индикаторы для трейдинга");

use \Kimet\Trade\Application;

?>
<?php
$periods = [
    //'M1' => "1 minutes",
    //'M5' => "5 minutes",
    'M15' => "15 мин",
    'M30' => "30 мин",
    'M60' => "1 час",
    'M120' => "2 часа",
    'M240' => "4 часа",
    'D' => "1 день",
    //'W' => "7 days",
    //'M' => "1 months"
];
?>
<p>Данные предоставлены криптобиржей <a href="<?=Application::getEnvConfigParam("exmo.partnerLink")?>" target="_blank">EXMO.me</a></p>
<div class="table-responsive">
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th rowspan="2">Криптовалюта</th>
                <th colspan="<?=count($periods)?>" style="text-align: center;">Вероятность</th>
                <th rowspan="2"></th>
            </tr>
            <tr>
                <?php foreach($periods as $code => $period) { ?>
                    <th><?=$period?></th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php


            $ticketIds = [];
            $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
                    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
                    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y'],
                    'order' => ['SORT' => 'ASC']
            ])->fetchCollection();

            foreach ($tickers as $ticker) $ticketIds[] = $ticker->getId();
            ?>
            <?php foreach ($tickers as $ticker) { ?>
            <tr class="rate-row">
                <td scope="row"><?=$ticker->getShortname()->getValue()?></td>
                <?php foreach($periods as $code => $period) { ?>
                <td>
                    <?php
                    $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("exmo_maximum_value");
                    $indicator->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);
                    $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                            'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                            'filter' => [
                                    'UF_TICKER' => $ticker->getId(),
                                    'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId()
                            ]
                    ])->fetchObject();

                    ?>
                    <?php if($estimation?->getUfRate() > 0) { ?><div class="rate-cell" style="background-color: #ddf2d3;">Max: <?=$estimation->getUfRate()?></div><?php } ?>
                    <?php
                    $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("exmo_minimum_value");
                    $indicator->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);
                    $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                            'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                            'filter' => [
                                    'UF_TICKER' => $ticker->getId(),
                                    'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId()
                            ]
                    ])->fetchObject();

                    ?>
                    <?php if($estimation?->getUfRate() > 0) { ?><div class="rate-cell" style="background-color: #ff0000; color: white;">Min: <?=$estimation->getUfRate()?></div><?php } ?>
                </td>
                <?php } ?>
                <td><a href="/crypto/ticker/<?=$ticker->getCode()?>/" class="btn btn-sm btn-outline-secondary">Подробнее</a></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>