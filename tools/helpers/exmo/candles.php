<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

/*$connector = new \Kimet\Trade\Connectors\ExmoHttpConnector();
$candles = $connector->getCandles('BTC_USDT', '60',  time() - 60 * 60 * 24, time());

foreach($candles as $candle) {
    echo date('Y-m-d H:i:s', $candle->getTimestamp()) . ' O:' . $candle->getOpen() . ' H:' . $candle->getHigh() . ' L:' . $candle->getLow() . ' C:' . $candle->getClose() . ' V:' . $candle->getVolume() . "<br />";
}*/

$indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance("exmo_maximum_value");
$indicator->initIndicatorVariant(2366);

$indicator->execute();