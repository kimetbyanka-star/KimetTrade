<?php

namespace Kimet\Trade\Data\Exmo;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/exmo/CandlesCollection.php";

use Kimet\Trade\Data\Exmo\Candle;
use Kimet\Trade\Data\Exmo\CandlesCollection;

class CandlesChart extends CandlesCollection
{
    public function getExtremumPoints(): CandlesCollection {

        $candles = new CandlesCollection();
        foreach ($this->items as $index => $item) {

            if($item->getExtremum() != 0) $candles->add($item);
        }

        return $candles;
    }

    public function getImportantPoints(): CandlesCollection {

        $candles = new CandlesCollection();
        foreach ($this->items as $index => $item) {

            if($item->getImportant()) $candles->add($item);
        }

        return $candles;
    }

    public function calculateImportantPoints(): bool {

        foreach ($this->items as $index => $item) $item->setImportant(false);
        $mean = $this->calculateMean();
        $extremumPoints = $this->getExtremumPoints();

        $previousImportantCandle = false;
        $previousExtremumCandle = false;
        foreach($extremumPoints as $candle) {

            $delta = 0;

            /*if($previousImportantCandle && (($previousImportantCandle->isMaximum() && $candle->isMaximum() && $candle->getValue() > $previousImportantCandle->getValue()) ||
                    ($previousImportantCandle->isMinimum() && $candle->isMinimum() && $candle->getValue() < $previousImportantCandle->getValue()))) {

                $previousImportantCandle->setImportant(false);
                $candle->setImportant(true);
                $previousImportantCandle = $candle;
            }*/

            if($previousExtremumCandle) {

                if($candle->isMaximum()) $delta = $candle->getValue() / $previousExtremumCandle->getValue() - 1;
                else if($candle->isMinimum()) $delta = 1 - $candle->getValue() / $previousExtremumCandle->getValue();
            }

            if($delta > $mean) {

                $previousExtremumCandle->setImportant(true);
                $candle->setImportant(true);
                $previousImportantCandle = $candle;
            }

            $previousExtremumCandle = $candle;
        }

        $prevCandle = false;
        $importantPoints = $this->getImportantPoints();
        foreach($importantPoints as $candle) {

            if($prevCandle) {

                if($prevCandle->isMaximum() && $candle->isMaximum()) {

                    if($prevCandle->getValue() > $candle->getValue()) $candle->setImportant(false);
                    else $prevCandle->setImportant(false);

                } else if($prevCandle->isMinimum() && $candle->isMinimum()) {

                    if($prevCandle->getValue() < $candle->getValue()) $candle->setImportant(false);
                    else $prevCandle->setImportant(false);
                }

            }

            $prevCandle = $candle;
        }

        return true;
    }

    public function calculateMean(): float {

        $extremumPoints = $this->getExtremumPoints();

        $previousExtremumCandle = false;
        $frames = [];
        foreach($extremumPoints as $candle) {


            if($previousExtremumCandle) {

                if($candle->isMaximum()) $frames[] = $candle->getValue() / $previousExtremumCandle->getValue() - 1;
                else if($candle->isMinimum()) $frames[] = 1 - $candle->getValue() / $previousExtremumCandle->getValue();
            }

            $previousExtremumCandle = $candle;
        }

        if(count($frames)) return \Kimet\Trade\Helpers\Algoritm\StatisticsCalculator::mean($frames);

        return 0;
    }

    private function resortItems() {

        $resortItems = [];
        foreach ($this->items as $index => $item) $resortItems[] = $item;
        $this->items = $resortItems;
    }

    public function recalcExtremums(int $candles = 7): bool
    {
        $this->resortItems();
        foreach ($this->items as $index => $item) $item->setExtremum(0);

        $deltas = [];
        $lastExtremumCandle = null;
        $lastExtremumIndex = 0;
        $windowSize = $candles * 2 + 1;
        foreach ($this->items as $index => $item) {

            if ($index < $candles || $index >= $this->count() - $candles) {
                continue; // Skip edges
            }

            $extremum = 0;
            $isMaximum = true;
            $isMinimum = true;
            for ($i = $index - $candles; $i <= $index + $candles; $i++) {
                if ($i === $index) {
                    continue; // Skip the center candle
                }
                if ($this->items[$i]->getValue() > $item->getValue()) {
                    $isMaximum = false;
                }
                if ($this->items[$i]->getValue() < $item->getValue()) {
                    $isMinimum = false;
                }
            }

            if($index - $lastExtremumIndex < $candles && (count($deltas) == 0 ||
                abs($lastExtremumCandle->getValue() - $item->getValue()) < (array_sum($deltas) / count($deltas)))) $isMaximum = $isMinimum = false;
            if($isMinimum && $lastExtremumCandle && $lastExtremumCandle->isMaximum() && $lastExtremumCandle->getValue() > $item->getValue()) $isMaximum = false;
            if($isMaximum && $lastExtremumCandle && $lastExtremumCandle->isMinimum() && $lastExtremumCandle->getValue() < $item->getValue()) $isMinimum = false;

            if ($isMaximum) {
                if($lastExtremumCandle) $deltas[] = abs($item->getValue() - $lastExtremumCandle->getValue());
                $extremum = 1;
                $lastExtremumCandle = $item;
                $lastExtremumIndex = $index;
            } elseif ($isMinimum) {
                if($lastExtremumCandle) $deltas[] = abs($item->getValue() - $lastExtremumCandle->getValue());
                $extremum = -1;
                $lastExtremumCandle = $item;
                $lastExtremumIndex = $index;
            }

            $item->setExtremum($extremum);
        }

        $this->deleteDoubleExtremums();

        return true;
    }

    protected function deleteDoubleExtremums(): void {

        $lastExtremumIndex = null;
        foreach ($this->items as $index => $item) {

            if ($item->getExtremum() !== 0) {

                if ($lastExtremumIndex !== null && $this->items[$lastExtremumIndex]->getExtremum() === $item->getExtremum()) {

                    if($item->isMaximum()) {

                        if($item->getValue() >= $this->items[$lastExtremumIndex]->getValue()) {

                            $this->items[$lastExtremumIndex]->setExtremum(0);
                            $lastExtremumIndex = $index;

                        } else $item->setExtremum(0);

                    } elseif($item->isMinimum()) {

                        if($item->getValue() <= $this->items[$lastExtremumIndex]->getValue()) {

                            $this->items[$lastExtremumIndex]->setExtremum(0);
                            $lastExtremumIndex = $index;

                        } else $item->setExtremum(0);
                    }

                } else $lastExtremumIndex = $index;
            }
        }

        $lastItem = $this->items[$index];
        $lastExtremumItem = $this->items[$lastExtremumIndex];

        if($lastExtremumItem) {

            if ($lastExtremumItem->isMaximum() && $lastItem->getValue() > $lastExtremumItem->getValue())
                $lastExtremumItem->setExtremum(0);
            elseif ($lastExtremumItem->isMinimum() && $lastItem->getValue() < $lastExtremumItem->getValue())
                $lastExtremumItem->setExtremum(0);
        }
    }


    public function merge(\Kimet\Trade\Data\Exmo\CandlesChart $chart): void {

        foreach($chart as $key => $item) $this->items[$key] = $item;
    }

    public function get2Points(): self {

        $lastExtremum = null;
        $lastPoint = null;
        foreach ($this->items as $item) {

            if ($item->getExtremum() !== 0) $lastExtremum = $item;
            $lastPoint = $item;
        }

        return new static([$lastExtremum, $lastPoint]);
    }
}