<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Mercadoor.Ru - анализ новостей, котировок. Индикаторы ММВБ и крипты.");
$APPLICATION->SetPageProperty("description", "Индекс информационного фона акций. Показатель, который оценивает тональность и насыщенность публикаций в СМИ и социальных сетях об определенной компании.");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");
$APPLICATION->SetPageProperty("not_show_h1", "Y");
\Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/home-moex.css");
?>
<div class="row mb-4">
    <div class="col-12 col-lg-12">
    </div>
    <div class="col-12 col-lg-12">
<?$APPLICATION->IncludeComponent(
        "bitrix:news.line",
        "reviews.index",
        Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => "300",
                "CACHE_TYPE" => "A",
                "DETAIL_URL" => "",
                "FIELD_CODE" => array("DETAIL_TEXT", "PREVIEW_TEXT", "IBLOCK_SECTION_ID", "PROPERTY_DATE_FROM_ANALYZE", "PROPERTY_DATE_TO_ANALYZE"),
                "IBLOCKS" => array("15"),
                "IBLOCK_TYPE" => "content",
                "NEWS_COUNT" => "11",
                "SORT_BY1" => "ACTIVE_FROM",
                "SORT_BY2" => "SORT",
                "SORT_ORDER1" => "DESC",
                "SORT_ORDER2" => "ASC"
        )
);?>
    </div>
</div>
<div class="row">
    <div class="col-12 col-lg-8">
        <?php
        $news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
            [
                'filter' => [
                    '=ACTIVE' => 'Y',
                    'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                ],
                'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
                'order' => ['ACTIVE_FROM' => 'DESC'],
                'limit' => 15
            ]
        )->fetchCollection();

        $newsIds = [];
        foreach ($news as $newsItem) $newsIds[] = $newsItem->getId();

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

        ?>
        <h2>Последние новости</h2>
        <div class="ticker-news-block"><?php
            foreach ($news as $newsItem) {

                $standartPreviewText = false;
                $previewText = trim($newsItem->getPreviewText());
                if(preg_match_all('/<ul>/iu', $previewText, $matches)) {

                    if(count($matches[0]) == 3) $standartPreviewText = true;
                }

                $ticker = $newsItem->getTicker()?->getElementList()[0];

                ?>
                <div class="ticker-news-item">
                    <div class="ticker-news-row">
                        <div class="ticker-news-ticker">
                            <a class="ticker-news-code" href="/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getName()?></a>
                        </div>
                        <div class="ticker-news-main">
                            <div class="ticker-news-date"><?=$newsItem->getActiveFrom()->format("d.m.Y H:i")?>, <strong><?=$newsItem->getContentPlatform()->getSection()->getName()?></strong></div>
                            <div class="ticker-news-title"><a href="<?=$newsItem->getUrl()->getValue()?>" target="_blank" rel="noopener"><?=$newsItem->getName()?></a></div>
                        </div>
                        <div class="ticker-news-actions">
                            <div class="ticker-news-tools">
                                <?php if($estimationNewsRates[$newsItem->getId()]) {

                                    $rate = round(array_sum($estimationNewsRates[$newsItem->getId()]) / count($estimationNewsRates[$newsItem->getId()]), 2);
                                    $power = round(array_sum($estimationNewsPowers[$newsItem->getId()]) / count($estimationNewsPowers[$newsItem->getId()]), 2);

                                    ?>
                                    <div class="ticker-news-rates">
                                        <div class="ticker-news-rate <?=($rate > 0 ? "is-up" : "is-down")?>" title="Оценка новости"><i class="bi bi-bar-chart-line"></i>&nbsp;<?=sprintf("%+.1f", $rate)?></div>
                                        <div class="ticker-news-rate" title="Сила влияния"><i class="bi bi-fuel-pump"></i>&nbsp;<?=sprintf("%.1f", abs($power))?></div>
                                    </div>
                                <?php } ?>
                                <div><a data-bs-toggle="collapse" href="#collapseNews<?=$newsItem->getId()?>" role="button" aria-expanded="false" aria-controls="collapseNews<?=$newsItem->getId()?>" class="ticker-news-more">Подробнее</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="ticker-news-preview<?=($standartPreviewText ? ' ticker-news-preview-normal' : '')?> collapse" id="collapseNews<?=$newsItem->getId()?>"><?=$previewText?></div>
                </div>
                <?php
            }
            ?></div>
        <p style="text-align: right;"><a class="btn btn-secondary" href="/fonds/">Все акции</a></p>
    </div>
    <div class="col-12 col-lg-4">
        <div class="mt-4 mb-4" data-ajax-component="true" data-entity="portfolio" data-params="{id: 181287}">
        </div>
        <?php
        $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER', 'UF_INDICATOR', 'UF_INDICATOR_VARIANT'],
                'filter' => [
                        'UF_INDICATOR' => [790, 2178, 2179, 82361, 82362, 82954, 83508]
                ],
            'order' => ['UF_DATETIME' => 'DESC'],
            'limit' => 25
        ])->fetchCollection();

        $tickerIds = [];
        $indicatorIds = [];
        $indicatorVariantIds = [];
        foreach($estimations as $estimation) {

            $tickerIds[$estimation->getUfTicker()] = $estimation->getUfTicker();
            $indicatorIds[$estimation->getUfIndicator()] = $estimation->getUfIndicator();
            $indicatorVariantIds[$estimation->getUfIndicatorVariant()] = $estimation->getUfIndicatorVariant();
        }

        $ticketObjects = [];
        $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'IBLOCK_SECTION_ID'],
                'filter' => ['=ACTIVE' => 'Y', 'ID' => $tickerIds],
                'order' => ['SORT' => 'ASC']
        ])->fetchCollection();

        foreach ($tickers as $ticker) $ticketObjects[$ticker->getIblockSectionId()][$ticker->getId()] = $ticker;

        $indicatorObjects = [];
        $indicators = \Bitrix\Iblock\Elements\ElementIndicatorsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
                'filter' => ['=ACTIVE' => 'Y', 'ID' => $indicatorIds],
                'order' => ['SORT' => 'ASC']
        ])->fetchCollection();

        foreach ($indicators as $indicator) $indicatorObjects[$indicator->getId()] = $indicator;

        $indicatorVariantObjects = [];
        $indicatorVariants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'PARAMS'],
                'filter' => ['=ACTIVE' => 'Y', 'ID' => $indicatorVariantIds],
                'order' => ['SORT' => 'ASC']
        ])->fetchCollection();

        foreach ($indicatorVariants as $indicatorVariant) $indicatorVariantObjects[$indicatorVariant->getId()] = $indicatorVariant;

        ?>
        <h3>ММВБ</h3>
        <div class="ticker-estimations-block moex-board">
            <?php foreach($estimations as $estimation) {

                $ticker = $ticketObjects[4][$estimation->getUfTicker()];
                $indicator = $indicatorObjects[$estimation->getUfIndicator()];
                $indicatorVariant = $indicatorVariantObjects[$estimation->getUfIndicatorVariant()];
                if(!$ticker) continue;

                ?>
            <div class="ticker-news-item p-2">
                <div class="row">
                    <div class="col">
                        <a class="btn btn-sm btn-outline-secondary" href="/fonds/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getShortname()->getValue()?></a>
                        <div class="mt-1 text-nowrap" style="line-height: 18px"><small><?=$estimation->getUfDatetime()->format("d.m.Y H:i")?></small></div>
                    </div>
                    <div class="col">
                        <div class="badge p-2 bg-secondary text-start">
                            <div class="pb-1"><?=$indicator->getShortname()->getValue()?></div>
                            <div><?=$indicatorVariant->getParam("PERIOD")?></div>
                        </div>
                    </div>
                    <div class="col">
                        <?php
                        $class = 'bg-secondary';
                        if($indicator->getCode() == "iif") {

                            if($estimation->getUfRate() > 0) $class = 'bg-success';
                            else if($estimation->getUfRate() > 0) $class = 'bg-danger';

                        } else if(preg_match("/minimum/iu", $indicator->getCode()) && $estimation->getUfRate() > 0) {

                            $class = 'bg-danger';

                        } else if(preg_match("/maximum/iu", $indicator->getCode()) && $estimation->getUfRate() > 0) {

                            $class = 'bg-success';
                        }
                        ?>
                        <div class="badge p-2 <?=$class?>"><i class="bi bi-bar-chart-line"></i>&nbsp;<?=sprintf("%+.2f", $estimation->getUfRate())?></div>
                    </div>
                </div>
            </div>
            <?php } ?>
            <div class="m-2"><a class="btn btn-outline-secondary" href="/fonds/">Все акции</a></div>
        </div>
        <?php if(false) { ?>
        <h3>Криптовалюта</h3>
        <div class="ticker-estimations-block bg-light p-2">
            <?php foreach($estimations as $estimation) {

                $ticker = $ticketObjects[9][$estimation->getUfTicker()];
                $indicator = $indicatorObjects[$estimation->getUfIndicator()];
                $indicatorVariant = $indicatorVariantObjects[$estimation->getUfIndicatorVariant()];
                if(!$ticker) continue;

                ?>
                <div class="ticker-news-item p-2">
                    <div class="row">
                        <div class="col">
                            <a class="btn btn-sm btn-outline-secondary" href="/crypto/ticker/<?=$ticker->getCode()?>/"><?=$ticker->getShortname()->getValue()?></a>
                            <div class="mt-1 text-nowrap" style="line-height: 18px"><small><?=$estimation->getUfDatetime()->format("d.m.Y H:i")?></small></div>
                        </div>
                        <div class="col">
                            <div class="badge p-2 bg-secondary text-start">
                                <div class="pb-1"><?=$indicator->getShortname()->getValue()?></div>
                                <div><?=$indicatorVariant->getParam("PERIOD")?></div>
                            </div>
                        </div>
                        <div class="col">
                            <?php
                            $class = 'bg-secondary';
                            if($indicator->getCode() == "iif") {

                                if($estimation->getUfRate() > 0) $class = 'bg-success';
                                else if($estimation->getUfRate() > 0) $class = 'bg-danger';

                            } else if(preg_match("/minimum/iu", $indicator->getCode()) && $estimation->getUfRate() > 0) {

                                $class = 'bg-danger';

                            } else if(preg_match("/maximum/iu", $indicator->getCode()) && $estimation->getUfRate() > 0) {

                                $class = 'bg-success';
                            }
                            ?>
                            <div class="badge p-2 <?=$class?>"><i class="bi bi-bar-chart-line"></i>&nbsp;<?=sprintf("%+.2f", $estimation->getUfRate())?></div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="m-2"><a class="btn btn-outline-secondary" href="/crypto/">Все криптовалюты</a></div>
        </div>
        <?php } ?>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>