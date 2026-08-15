<?php

namespace Kimet\Trade\Indicators\Moex;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/indicators/moex/Extremum.php";

class  MaximumValue extends \Kimet\Trade\Indicators\Moex\Extremum
{
    public static function generateCode(string $tickerCode, string $periodCode, int $cntCandles): string
    {
        return mb_strtolower("moex_maximum_value_".$tickerCode."_".$periodCode."_".$cntCandles."cc");
    }

    protected function calc(): ?float
    {
        $candlesCount = (int)$this->getParamValue('CANDLES');
        $chart = $this->getChart();
        $chart->recalcExtremums($candlesCount);

        $frames = [];
        $previousExtremumCandle = null;
        $lastExtremum = null;
        $lastCandle = null;
        foreach ($chart as $index => $candle) {

            if($candle->isMaximum()) {

                if($previousExtremumCandle) {
                    $frames[] = abs($candle->getValue() - $previousExtremumCandle->getValue());
                }

                $lastExtremum = $candle;

            } elseif($candle->isMinimum()) {

                $previousExtremumCandle = $candle;
                $lastExtremum = $candle;
            }

            $lastCandle = $candle;
        }

        $return = 0;
        if(!$lastExtremum || $lastExtremum->isMaximum()) $return = 0;
        else if($lastCandle->getValue() > $lastExtremum->getValue()) {

            if(count($frames) == 0) return 0;

            $currentFrame = abs($lastCandle->getValue() - $lastExtremum->getValue());
            $mean = \Kimet\Trade\Helpers\Algoritm\StatisticsCalculator::mean($frames);

            if ($currentFrame > $mean) {

                $delta = $currentFrame - $mean;
                $deviation = \Kimet\Trade\Helpers\Algoritm\StatisticsCalculator::standardDeviation($frames);

                if ($delta > $deviation) $return = 1;
                else {
                    $return = round(1 - exp(-round($delta / $deviation, 3) * 10), 2);
                }
            }
        }

        return $return;
    }
}