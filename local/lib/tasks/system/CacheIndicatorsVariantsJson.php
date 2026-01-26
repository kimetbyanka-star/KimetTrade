<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\System;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;
use Monolog\Logger;

class CacheIndicatorsVariantsJson extends BaseTask
{
    static protected $type = "process";

    public function execute(): bool
    {
        $data = [];
        $filename = $_SERVER["DOCUMENT_ROOT"].'/data/system/cache/indicators.variants.json';

        $tickerVariants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
            [
                'filter' => ['ACTIVE' => "Y"],
                'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS'],
            ]
        )->fetchCollection();

        foreach ($tickerVariants as $variant) {

            if(!$variant->getTicker()->getElement()) continue;
            if(!$variant->getIndicator()->getElement()) continue;

            $tickerCode = $variant->getTicker()->getElement()->getCode();
            $indicatorCode = $variant->getIndicator()->getElement()->getCode();
            $paramsValue = $variant->getParams()->getValueList();
            $paramsName = $variant->getParams()->getDescriptionList();

            $variantData = [];
            foreach ($paramsName as $index => $code) {

                $value = $paramsValue[$index];
                $variantData[$code] = $value;
            }

            $data[$tickerCode][$indicatorCode][$variant->getId()] = $variantData;
        }

        file_put_contents($filename, json_encode($data));
        return true;
    }
}