<?php

namespace Kimet\Trade\Tasks\Estimations;

use Bitrix\Main\Entity\ExpressionField;
use Kimet\Trade\Tasks\BaseTask;
use \Kimet\Trade\Application;
use CloudDark\OpenRouter\OpenRouter;

class TickerRateTask extends BaseTask
{
    protected static $halfLiveDays = 7;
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

    public function execute(): bool
    {
        $tickerId = $this->getParam('ticker');
        $lyabdaRate = log(2) / self::$halfLiveDays;

        $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getById($tickerId)->fetchObject();

        if($ticker) {

            $news = $this->getNews($ticker, "-90 days");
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

                $rateObject = \Kimet\Trade\Entities\Tickers\IndicatorEstimationsTable::getList([
                    'filter' => [
                        'UF_TICKER' => $ticker->getId()
                    ]
                ])->fetchObject();

                if (!$rateObject || $rateObject->getUfRate() != $averageRate) {

                    if (!$rateObject) {

                        $rateObject = new \Kimet\Trade\Entities\Tickers\EO_TickerEstimations();
                        $rateObject->setUfTicker($ticker->getId());
                    }

                    $rateObject->setUfRate($averageRate);
                    $rateObject->setUfDatetime(new \Bitrix\Main\Type\DateTime());
                    $rateObject->save();

                    $rateHistoryObject = new \Kimet\Trade\Entities\Tickers\EO_TickerEstimationsHistory();
                    $rateHistoryObject->setUfTicker($ticker->getId());
                    $rateHistoryObject->setUfRate($averageRate);
                    $rateHistoryObject->setUfDatetime(new \Bitrix\Main\Type\DateTime());
                    $rateHistoryObject->save();
                }
            }
        }

        return true;
    }
}