<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Вероятность максимума или минимума в криптовалютах");
$APPLICATION->SetPageProperty("description", "Вероятность максимума или минимума в криптовалютах. Глубокий технический анализ крипторынка. Метрики в связке с классическим ТА. Инструменты для принятия взвешенных решений.");
$APPLICATION->SetPageProperty("keywords", "вероятность минимума, вероятность максимума, технический анализ криптовалют, анализ графиков, индикаторы для трейдинга");

use \Kimet\Trade\Application;

?>
<?php
$periods = [
    //'M1' => "1 minutes",
    //'M5' => "5 minutes",
    'M15' => "15M",
    'M30' => "30M",
    'M60' => "1H",
    'M120' => "2H",
    'M240' => "4H",
    'D' => "D",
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
                <th>Криптовалюта</th>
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
                <td scope="row">
                    <a href="/crypto/ticker/<?=$ticker->getCode()?>/" class="link"><?=$ticker->getShortname()->getValue()?></a>
                </td>
                <?php foreach($periods as $code => $period) { ?>
                <td>
                    <?php
                    $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("exmo_maximum_value");
                    $indicator->initIndicatorVariantByParams($ticker->getCode(), ['PERIOD' => $code, 'CANDLES' => 15]);

                    if($indicator->initializedIndicatorVariant()) {

                        $estimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
                                'filter' => [
                                        'UF_TICKER' => $ticker->getId(),
                                        'UF_INDICATOR_VARIANT' => $indicator->getIndicatorVariant()->getId()
                                ]
                        ])->fetchObject();

                    ?>
                    <?php if($estimation?->getUfRate() > 0) { ?><div class="badge bg-success p-2""><?=sprintf("%0.2f", $estimation->getUfRate())?></div><?php } ?>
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
                    <?php if($estimation?->getUfRate() > 0) { ?><div class="badge bg-danger p-2"><?=sprintf("%0.2f", $estimation->getUfRate())?></div><?php } ?>
                    <?php } ?>
                </td>
                <?php } ?>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<p>Индикатор показывает вероятность появления максимума или минимума в текущеее время.<br />1 - это самая высокая вероятность, но это не значит, что она стопроцентная. Принимать решения только Вам!</p>
<p>
    <div class="badge p-2 m-1 mt-0 bg-success">1.00</div> - вероятность максимума на графике.<br />
    <div class="badge p-2 m-1 mt-0 bg-danger">1.00</div> - вероятность минимума на графике.
</p>
<h2>Интервалы</h2>
<p>
    <div class="badge p-2 m-1 bg-secondary">M15</div> - 15-минутные интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">M30</div> - 30-минутные интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">H</div> - часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">2H</div> - 2-ух часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">4H</div> - 4-ух часовые интервалы<br />
    <div class="badge p-2 m-1 bg-secondary">D</div> - дневные интервалы<br />
</p>
<script type="text/javascript">
    $(document).ready(function() {

        $(".rate-row").each(function() {
            $(this).click(function() {
                location.href = $(this).find(".link").attr("href");
            });
        });
    });
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>