<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>
<div class="workspace-crypto-ticker">
<?php

use \Kimet\Trade\Application;

$asset = \Bitrix\Main\Page\Asset::getInstance();

$asset->addJs("/crypto/ticker/workspace.js");

$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/series-label.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/stock.js", true);
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);

$code = trim($_REQUEST['code']);
$periodCode = !empty($_REQUEST['period'])?$_REQUEST['period']:'M15';
$error404 = true;

if($code) {

    $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList(
        [
            'filter' => ['CODE' => $code, 'ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y'],
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PREVIEW_TEXT', 'PERIODS.ITEM'],
            'order' => ["SORT" => "ASC"]
        ]
    )->fetchObject();

    if($ticker) {

        $name = ($ticker->getShortname() ? $ticker->getShortname()->getValue() : $ticker->getName());
        $APPLICATION->SetTitle("Вероятности максимумов и минимумов криптовалюты &laquo;".$name."&raquo;");
        $APPLICATION->SetPageProperty("description", "Глубокий технический анализ криптовалюты ".$name.". Метрики в связке с классическим ТА. Инструменты для принятия взвешенных решений.");
        $APPLICATION->SetPageProperty("keywords", $name."технический анализ криптовалют, анализ графиков, индикаторы для трейдинга");
        ?>
        <p>Данные предоставлены криптобиржей <a href="<?=Application::getEnvConfigParam("exmo.partnerLink")?>" target="_blank">EXMO.me</a></p>
        <?php

        $periods = $ticker->getPeriods();
        $arPeriodSort = ["M1" => null, "M5" => null, "M15" => null, "M30" => null, "M45" => null, "M60" => null, "M120" => null, "M240" => null, "D" => null, "W" => null, "M" => null];
        foreach($periods as $period) $arPeriodSort[$period->getItem()->getXmlId()] = $period;
        ?>
        <div class="d-flex flex-row-reverse mb-3 indicator-actions">
            <div class="page-actions"></div>
            <div class="d-flex flex-wrap indicator-values"></div>
        </div>
        <form id="updateChart" class="update-chart-form" action="/crypto/ticker/ajax/series.php" method="post">
            <input type="hidden" name="code" value="<?=$code?>">
            <div class="btn-group mb-4" role="group" aria-label="">
                <?php foreach($arPeriodSort as $period) {
                    if($period) {  ?>
                <input type="radio" class="btn-check" name="period" id="period<?=$period->getItem()->getValue()?>" value="<?=$period->getItem()->getXmlId()?>"<?=(($period->getItem()->getXmlId() === $periodCode) ? " checked" : "")?> autocomplete="off">
                <label class="btn btn-outline-secondary" for="period<?=$period->getItem()->getValue()?>"><?=$period->getItem()->getValue()?></label>
                <?php
                    }
                } ?>
            </div>
        </form>
        <figure class="highcharts-figure">
            <div id="highcharts-container" class="highcharts-container" style="height: 70vh"></div>
        </figure>
        <div class="ticker-description">
            <?=$ticker->getPreviewText()?>
            <div class="dynamic"></div>
        </div>
        <script type="text/javascript">

            $(document).ready(function() {

                const workspace = new WorkspaceCryptoTicker('.workspace-crypto-ticker');
                workspace.init();
                workspace.start();
            });

        </script>
        <?php
        $error404 = false;
    }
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

?>
</div>
<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>