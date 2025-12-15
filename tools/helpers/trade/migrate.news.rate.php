<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
exit;
$collectionVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
    [
        'filter' => ['=IBLOCK_SECTION_ID' => 3],
        'select' => ['ID', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS']
    ]
);

foreach($collectionVariants->fetchCollection() as $variant) {

    $history = \Kimet\Trade\Entities\Tickers\TickerEstimationsHistoryTable::getList([
        'filter' => [
            'UF_TICKER' => $variant->getTicker()->getElement()->getId()
        ],
        'order' => ['ID' => 'ASC']
    ])->fetchCollection();

    foreach ($history as $historyItem) {

        $rateHistoryObject = new \Kimet\Trade\Entities\Indicators\EO_IndicatorEstimationsHistory();
        $rateHistoryObject->setUfIndicator($variant->getIndicator()->getElement()->getId());
        $rateHistoryObject->setUfIndicatorVariant($variant->getId());
        $rateHistoryObject->setUfTicker($variant->getTicker()->getElement()->getId());
        $rateHistoryObject->setUfRate($historyItem->getUfRate());
        $rateHistoryObject->setUfDatetime($historyItem->getUfDatetime());
        $rateHistoryObject->save();
    }
}

?>