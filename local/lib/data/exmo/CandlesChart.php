<?php

namespace Kimet\Trade\Data\Exmo;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/exmo/CandlesCollection.php";

use Kimet\Trade\Data\Exmo\Candle;
use Kimet\Trade\Data\Exmo\CandlesCollection;

class CandlesChart extends CandlesCollection
{

    public function recalcExtremums(int $candles = 7): bool
    {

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
                if ($this->items[$i]->getValue() >= $item->getValue()) {
                    $isMaximum = false;
                }
                if ($this->items[$i]->getValue() <= $item->getValue()) {
                    $isMinimum = false;
                }
            }

            if ($isMaximum) {
                $extremum = 1;
            } elseif ($isMinimum) {
                $extremum = -1;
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
    }
}