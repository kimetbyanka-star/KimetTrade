<?php

namespace Kimet\Trade\Data\Moex;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/moex/CandlesCollection.php";

use Kimet\Trade\Data\Moex\Candle;
use Kimet\Trade\Data\Moex\CandlesCollection;

class CandlesChart extends CandlesCollection
{

    private function resortItems() {

        $resortItems = [];
        foreach ($this->items as $index => $item) $resortItems[] = $item;
        $this->items = $resortItems;
    }

    public function recalcExtremums(int $candles = 7): bool
    {
        $this->resortItems();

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

        if($this->count() > 0) {
            $lastExtremumIndex = null;
            foreach ($this->items as $index => $item) {

                if ($item->getExtremum() !== 0) {

                    if ($lastExtremumIndex !== null && $this->items[$lastExtremumIndex]->getExtremum() === $item->getExtremum()) {

                        if ($item->isMaximum()) {

                            if ($item->getValue() >= $this->items[$lastExtremumIndex]->getValue()) {

                                $this->items[$lastExtremumIndex]->setExtremum(0);
                                $lastExtremumIndex = $index;

                            } else $item->setExtremum(0);

                        } elseif ($item->isMinimum()) {

                            if ($item->getValue() <= $this->items[$lastExtremumIndex]->getValue()) {

                                $this->items[$lastExtremumIndex]->setExtremum(0);
                                $lastExtremumIndex = $index;

                            } else $item->setExtremum(0);
                        }

                    } else $lastExtremumIndex = $index;
                }
            }

            $lastItem = $this->items[$index];
            $lastExtremumItem = $this->items[$lastExtremumIndex];

            if ($lastExtremumItem && $lastExtremumItem->isMaximum() && $lastItem->getValue() > $lastExtremumItem->getValue())
                $lastExtremumItem->setExtremum(0);
            elseif ($lastExtremumItem && $lastExtremumItem->isMinimum() && $lastItem->getValue() < $lastExtremumItem->getValue())
                $lastExtremumItem->setExtremum(0);
        }
    }

    public function merge(\Kimet\Trade\Data\Moex\CandlesChart $chart): void {

        foreach($chart as $key => $item) $this->items[$key] = $item;
    }

    public function sliceLastItems(int $limit) {

        $this->items = array_slice($this->items, $this->count() - $limit, $limit, true);
    }
}