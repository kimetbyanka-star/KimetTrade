<?php

namespace Kimet\Trade\Indicators\Exmo;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/indicators/exmo/Extremum.php";

class  MinimumValue extends \Kimet\Trade\Indicators\Exmo\Extremum
{
    public static function generateCode(string $tickerCode, string $periodCode, int $cntCandles): string
    {
        return mb_strtolower("exmo_minimum_value_".$tickerCode."_".$periodCode."_".$cntCandles."cc");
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

            if($candle->isMinimum()) {

                if($previousExtremumCandle) {
                    $frames[] = abs($candle->getValue() - $previousExtremumCandle->getValue());
                }

                $lastExtremum = $candle;

            } elseif($candle->isMaximum()) {

                $previousExtremumCandle = $candle;
                $lastExtremum = $candle;
            }

            $lastCandle = $candle;
        }

        $return = 0;
        if(!$lastExtremum || $lastExtremum->isMinimum()) $return = 0;
        else if($lastCandle->getValue() < $lastExtremum->getValue()) {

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