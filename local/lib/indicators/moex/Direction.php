<?php

namespace Kimet\Trade\Indicators\Moex;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/indicators/moex/Extremum.php";

class Direction extends \Kimet\Trade\Indicators\Moex\Extremum
{
    public static function generateCode(string $tickerCode, string $periodCode, int $cntCandles): string
    {
        return mb_strtolower("moex_direction_".$tickerCode."_".$periodCode);
    }

    protected function calc(): ?float
    {
        $return = 0;
        $variant = $this->getIndicatorVariant();

        $candlesCount = (int)$this->getParamValue('CANDLES');
        $chart = $this->getChart();
        $chart->recalcExtremums($candlesCount);

        $chart->reverse();

        $maxPoint = false;
        $minPoint = false;
        $lastExtremumTimestamp = 0;
        $arMaxPoints = [];
        $arMinPoints = [];
        foreach($chart as $point) {

            if($point->isMaximum() && count($arMaxPoints) < 2) $arMaxPoints[] = $point;
            if($point->isMinimum() && count($arMinPoints) < 2) $arMinPoints[] = $point;

            if(count($arMaxPoints) == 0 && count($arMinPoints) == 0) {

                if($maxPoint == false || $maxPoint->getValue() < $point->getValue()) $maxPoint = $point;
                if($minPoint == false || $minPoint->getValue() > $point->getValue()) $minPoint = $point;
            }

            if($lastExtremumTimestamp == 0 && $point->getExtremum() != 0) $lastExtremumTimestamp = $point->getTimestamp();
            if(count($arMaxPoints) >= 2 && count($arMinPoints) >= 2) break;
        }

        if(count($arMaxPoints) == 2 && count($arMinPoints) == 2) {

            $arMaxPoints = array_reverse($arMaxPoints);
            $arMinPoints = array_reverse($arMinPoints);

            if($arMaxPoints[0]->getValue() < $arMaxPoints[1]->getValue() &&
                $arMinPoints[0]->getValue() < $arMinPoints[1]->getValue()) {

                if($minPoint && $minPoint->getValue() < $arMinPoints[1]->getValue()) $return = 0.9;
                else $return = 1;

            } else if($arMaxPoints[0]->getValue() > $arMaxPoints[1]->getValue() &&
                $arMinPoints[0]->getValue() > $arMinPoints[1]->getValue()) {

                if($maxPoint && $maxPoint->getValue() > $arMaxPoints[1]->getValue()) $return = -0.9;
                else $return = -1;

            } else {

                $actualRate = floatval($this->getActualRate());

                if($this->getIntermediateParam("lastExtremumTimestamp") == $lastExtremumTimestamp) $return = $actualRate;
                else {
                    if ($actualRate == 0) $return = 0;
                    else $return = $actualRate / 2;
                }
            }
        }

        $this->setIntermediateParam("lastExtremumTimestamp", $lastExtremumTimestamp);

        return round($return, 3);
    }

    public static function getTimeRefresh(string $period): array
    {
        $return = match($period) {
            'M1' => [0, 1],
            'M5' => [0, 5],
            'M15' => [0, 15],
            'M30' => [0, 30],
            'M60' => [1, 0],
            'M120' => [2, 0],
            'M240' => [4, 0],
            'D' => [24, 0],
            'W' => [24, 0],
            'M' => [24, 60]
        };

        return $return;
    }
}