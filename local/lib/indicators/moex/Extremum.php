<?php

namespace Kimet\Trade\Indicators\Moex;

use \Kimet\Trade\Application;

abstract class  Extremum extends \Kimet\Trade\Indicators\CoreIndicator
{
    function __construct()
    {
        parent::__construct([
            'PERIOD' => [
                'NAME' => 'Период',
                'UNIT' => '',
                'CODE' => 'PERIOD',
                'VALUE' => 'M60'
            ],
            'CANDLES' => [
                'NAME' => 'Кол-во свечей для анализа справа и слева',
                'UNIT' => 'шт.',
                'CODE' => 'CANDLES',
                'VALUE' => 7
            ],
        ]);
    }

    public static function getTimeRefresh(string $period): array
    {
        $return = match($period) {
            'M1' => [0, 1],
            'M5' => [0, 1],
            'M15' => [0, 5],
            'M30' => [0, 10],
            'M60' => [0, 15],
            'M120' => [0, 20],
            'M240' => [0, 40],
            'D' => [0, 60],
            'W' => [0, 60],
            'M' => [0, 60]
        };

        return $return;
    }

    protected function getChart(): \Kimet\Trade\Data\Moex\CandlesChart
    {
        $indicatorVariant = $this->getIndicatorVariant();
        $ticker = $indicatorVariant->getTicker()->getElement();

        $period = $this->getParamValue('PERIOD');
        $candlesCount = (int)$this->getParamValue('CANDLES');

        $pathToFile = $_SERVER["DOCUMENT_ROOT"].'/data/moex/candles/candles.'.strtolower($ticker->getCode()).'.'.strtolower($period).'.3000.0.json';
        if(file_exists($pathToFile)) $candles = \Kimet\Trade\Data\Moex\CandlesChart::fromFile($pathToFile);
        else {

            $connector = \Kimet\Trade\Connectors\TBankHttpConnector::getInstance();
            $connector->setToken(Application::getEnvConfigParam('tbank.token'));

            $endTime = time();
            $cntNeededCandles = 50 * ($candlesCount * 2 + 1);
            if ($cntNeededCandles > 3000) $cntNeededCandles = 3000;
            $startTime = $endTime - $cntNeededCandles * match ($period) {
                    'M1' => 60,
                    'M5' => 60 * 5,
                    'M15' => 60 * 15,
                    'M30' => 60 * 30,
                    'M60' => 60 * 60,
                    'M120' => 60 * 60 * 2,
                    'M240' => 60 * 60 * 4,
                    'D' => 60 * 60 * 24,
                    'W' => 60 * 60 * 24 * 7,
                    'M' => 60 * 60 * 24 * 30,
                    default => 60 * 60
                };

            $moexPeriod = $connector->innerPeriodCode2OExternal($period);
            $candles = $connector->getWideCandles($ticker->getCode() . "_TQBR", $moexPeriod, $startTime, $endTime);
            $connector->clearCache();
        }

        $currentCandle = json_decode($ticker->getCurrentCandle()->getDescription(), true);
        if($currentCandle) $candles->add(\Kimet\Trade\Data\Moex\Candle::fromArray($currentCandle));

        return $candles;
    }
}