<?php

namespace Kimet\Trade\Indicators\Tickers;

class  IIFTickerIndicator extends \Kimet\Trade\Indicators\CoreIndicator
{
    function __construct()
    {
        parent::__construct([
            'LIFE_DAYS' => [
                'NAME' => 'Время жизни новости (в днях)',
                'UNIT' => 'дн.',
                'CODE' => 'LIFE_DAYS',
                'VALUE' => 90
            ],
            'HALF_LIFE_DAYS' => [
                'NAME' => 'Период полузатухания (в днях)',
                'UNIT' => 'дн.',
                'CODE' => 'HALF_LIFE_DAYS',
                'VALUE' => 7
            ],
        ]);
    }

    protected function getNews($ticker, $timeFrame)
    {
        $rsNews = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
            'select' => ['ID', 'IBLOCK_ID', 'XML_ID', 'NAME', 'ACTIVE_FROM', 'NEED_ESTIMATION', 'CNT_ESTIMATIONS_' => 'CNT_ESTIMATIONS'],
            'filter' => [
                'ACTIVE' => 'Y',
                'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                '>CNT_ESTIMATIONS_VALUE' => 0,
                'TICKER.ELEMENT.ID' => $ticker->getId(),
                '>=ACTIVE_FROM' => (new \Bitrix\Main\Type\DateTime())->add($timeFrame)
            ],
            'order' => [
                'ACTIVE_FROM' => 'DESC'
            ]
        ]);

        return $rsNews->fetchCollection();
    }

    protected function getEstimations($news) {

        $result = [];

        $ids = [];
        foreach ($news as $newObject) $ids[] = $newObject->getId();

        $rsEstimations = \Kimet\Trade\Entities\Content\AiEstimationNewsTable::getList([
            'select' => ['ID', 'UF_RATE', 'UF_RATE_POWER', 'UF_NEWS'],
            'filter' => [
                'UF_NEWS' => $ids
            ]
        ]);

        foreach($rsEstimations->fetchCollection() as $estimation) {

            $result[$estimation->getUfNews()][] = [
                "RATE" => $estimation->getUfRate(),
                "RATE_POWER" => $estimation->getUfRatePower()
            ];
        }

        return $result;
    }

    protected function calc(): ?float
    {
        $indicator = $this->getIndicator();
        $indicatorVariant = $this->getIndicatorVariant();
        $ticker = $indicatorVariant->getTicker()->getElement();

        $lyabdaRate = log(2) / intval($this->getParamValue('HALF_LIFE_DAYS'));

        if($ticker) {

            $news = $this->getNews($ticker, "-".$this->getParamValue('LIFE_DAYS')." days");
            $estimations = $this->getEstimations($news);

            $totalRate = 0;
            $totalPower = 0;

            foreach ($news as $newObject) {

                $deltaDays = (new \Bitrix\Main\Type\DateTime())->getTimestamp() - $newObject->getActiveFrom()->getTimestamp();
                $deltaDays = round($deltaDays / (60 * 60 * 24));

                $tickerEstimations = $estimations[$newObject->getId()] ?? [];
                if(count($tickerEstimations) > 0) {

                    foreach ($tickerEstimations as $estimation) {

                        $totalRate += $estimation["RATE"] * $estimation["RATE_POWER"] * exp(-$lyabdaRate * $deltaDays);
                        $totalPower += $estimation["RATE_POWER"] * exp(-$lyabdaRate * $deltaDays);
                    }
                }
            }

            if($totalPower > 0) {

                $averageRate = round($totalRate / $totalPower, 1);
                return $averageRate;
            }
        }

        return null;
    }
}