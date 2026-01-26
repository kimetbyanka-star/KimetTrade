<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("Индекс информационного фона акций");
$APPLICATION->SetPageProperty("description", "Индекс информационного фона акций. Показатель, который оценивает тональность и насыщенность публикаций в СМИ и социальных сетях об определенной компании.");
$APPLICATION->SetPageProperty("keywords", "ИИФ, акции, индекс, ММВБ");
?>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
    <tr>
        <th>#</th>
        <th>Название</th>
        <th>Дата обновления</th>
        <th>Новостной фон</th>
        <th>Новостной фон + Россия</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?
    function getRateType($rate)
    {

        $rateTypes = [
            -10 => [
                'NAME' => 'Крайне негативный',
                'COLOR' => '#ff0000'
            ],
            -5 => [
                'NAME' => 'Негативный',
                'COLOR' => '#ff8000'
            ],
            -3 => [
                'NAME' => 'Умеренно негативный',
                'COLOR' => '#ffff00'
            ],
            0 => [
                'NAME' => 'Нейтральный',
                'COLOR' => '#eeeeee'
            ],
            2 => [
                'NAME' => 'Умеренно позитивный',
                'COLOR' => '#ddf2d3'
            ],
            5 => [
                'NAME' => 'Позитивный',
                'COLOR' => '#aadf92'
            ],
            7 => [
                'NAME' => 'Крайне позитивный',
                'COLOR' => '#55bf24'
            ]
        ];

        $resultType = [];
        foreach ($rateTypes as $keyType => $rateType) {

            if ($rate >= $keyType) $resultType = $rateType;
            else break;
        }

        return $resultType;
    }
    $ticketIds = [];
    $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
        'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 4, 'VISIBLE.ITEM.XML_ID' => 'Y'],
        'order' => ['SORT' => 'ASC']
    ])->fetchCollection();

    foreach ($tickers as $ticker) $ticketIds[] = $ticker->getId();

    $indicatorVariants = [];

    $collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
        [
            'filter' => ['=IBLOCK_SECTION_ID' => 3, 'TICKER.ELEMENT.ID' => $ticketIds],
            'select' => ['ID', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS']
        ]
    );

    foreach($collectionVariants->fetchCollection() as $variant) $indicatorVariants[$variant->getId()] = $variant;

    $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
        'select' => ['ID', 'UF_RATE', 'UF_DATETIME', 'UF_TICKER'],
        'filter' => [
            'UF_TICKER' => $ticketIds,
            'UF_INDICATOR_VARIANT' => array_keys($indicatorVariants)
        ]
    ])->fetchCollection();

    $estimationByTicker = [];
    foreach ($estimations as $estimation) {

        $estimationByTicker[$estimation->getUfTicker()] = $estimation;
    }

    foreach ($tickers as $ticker) {

        if(!array_key_exists($ticker->getId(), $estimationByTicker)) continue;

        $rate = $estimationByTicker[$ticker->getId()] ? $estimationByTicker[$ticker->getId()]->getUfRate() : 0;
        $rateRussia = round(($rate + 2 * $estimationByTicker[361]?->getUfRate()) / 3, 1);

        $rateType = getRateType($rate);
        $rateRussiaType = getRateType($rateRussia);

        ?>
        <tr class="rate-row">
            <th scope="row"><?=$ticker->getCode()?></th>
            <td><?=$ticker->getShortname()->getValue()?></td>
            <td><?=$estimationByTicker[$ticker->getId()]?->getUfDatetime()?></td>
            <td><div class="rate-cell" style="background-color: <?=$rateType["COLOR"]?>;"><?=$rateType["NAME"]?> [<?=$rate?>]</div></td>
            <td><div class="rate-cell" style="background-color: <?=$rateRussiaType["COLOR"]?>;"><?=$rateRussiaType["NAME"]?> [<?=$rateRussia?>]</div></td>
            <td><a href="fonds/ticker/<?=$ticker->getCode()?>/" class="btn btn-sm btn-outline-secondary">Подробнее</a></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</div>
<p>Сейчас используется: время жизни новости - 90 дней, период полузатухания - 7 дней</p>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>