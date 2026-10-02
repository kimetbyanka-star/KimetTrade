<?php

namespace Kimet\Trade\Indicators\Products;

class  InflationSumYBasketIndicator extends \Kimet\Trade\Indicators\CoreIndicator
{
    private $needSave = true;

    function __construct()
    {
        parent::__construct([
            'BASKET' => [
                'NAME' => 'Идентификатор корзины',
                'UNIT' => '',
                'CODE' => 'BASKET',
                'VALUE' => 0
            ],
        ]);
    }

    protected function calc(): ?float
    {
        $variantId = $this->getParamValue('BASKET');

        $variant = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
            [
                'filter' => ['ID' => $variantId],
                'select' => ['ID', 'CODE', 'NAME']
            ]
        )->fetchObject();

        if($variant) {

            if(intval(date("d")) <= 20) {

                $currentMonth1DayDatetime = $this->getDatetime1Day();

                $previousMonth1DayDatetime = clone $currentMonth1DayDatetime;
                $previousMonth1DayDatetime->add('-1 month');

            } else {

                $currentMonth1DayDatetime = new \Bitrix\Main\Type\DateTime();
                $previousMonth1DayDatetime = $this->getDatetime1Day();
            }

            $currentYear1DayDatetime = $this->getDatetimeYear1Day();

            $previousMonthYear1DayDatetime = clone $currentYear1DayDatetime;
            $previousMonthYear1DayDatetime->add('-1 month');

            $currentEstimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                'filter' => [
                    'UF_INDICATOR_VARIANT' => $variantId,
                    'UF_DATETIME' => $currentMonth1DayDatetime
                ]
            ])->fetchObject();

            if (!$currentEstimation) {

                $avgRate1Month = $this->getAvgRateByDates($previousMonth1DayDatetime, $currentMonth1DayDatetime, false);
                $avgRate2Month = $this->getAvgRateByDates($previousMonthYear1DayDatetime, $currentYear1DayDatetime, true);

                if($avgRate2Month > 0) $inflationRate = round((($avgRate1Month - $avgRate2Month) / $avgRate2Month) * 100, 2);
                else $inflationRate = 0;

                return $inflationRate;

            } else $this->needSave = false;

        } else  $this->needSave = false;

        return null;
    }

    private function getAvgRateByDates(\Bitrix\Main\Type\DateTime $startDate, \Bitrix\Main\Type\DateTime $finishDate, $top = true): float
    {
        $variantId = $this->getParamValue('BASKET');

        $rates = [];
        $historyEstimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
            'filter' => [
                'UF_INDICATOR_VARIANT' => $variantId,
                '>=UF_DATETIME' => $startDate,
                '<UF_DATETIME' => $finishDate
            ]
        ])->fetchCollection();
        if($historyEstimations->count() > 0) {

            foreach ($historyEstimations as $estimation) $rates[$estimation->getUfDatetime()->format('d.m.Y')] = $estimation->getUfRate();
            $avgRate2Month = round(count($rates) > 0 ? array_sum($rates) / count($rates) : 0, 2);
        } else {

            if($top) {

                $historyEstimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
                    'filter' => [
                        'UF_INDICATOR_VARIANT' => $variantId,
                        '>UF_DATETIME' => $finishDate
                    ],
                    'order' => ['UF_DATETIME' => 'ASC'],
                    'limit' => 1
                ])->fetchObject();

            } else {

                $historyEstimation = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
                    'filter' => [
                        'UF_INDICATOR_VARIANT' => $variantId,
                        '<UF_DATETIME' => $startDate
                    ],
                    'order' => ['UF_DATETIME' => 'DESC'],
                    'limit' => 1
                ])->fetchObject();
            }

            if($historyEstimation) $avgRate2Month = $historyEstimation->getUfRate();
        }

        return $avgRate2Month;
    }

    public function getDatetime1Day(): \Bitrix\Main\Type\DateTime
    {
        $currentMonth1DayDatetime = new \Bitrix\Main\Type\DateTime();
        $currentMonth1DayDatetime->setTime(0, 0, 0);
        $currentMonth1DayDatetime->setDate($currentMonth1DayDatetime->format('Y'), $currentMonth1DayDatetime->format('m'), 1);

        return $currentMonth1DayDatetime;
    }

    public function getDatetimeYear1Day(): \Bitrix\Main\Type\DateTime
    {
        $currentMonth1DayDatetime = new \Bitrix\Main\Type\DateTime();
        $currentMonth1DayDatetime->setTime(0, 0, 0);
        $currentMonth1DayDatetime->setDate($currentMonth1DayDatetime->format('Y'), 1, 1);

        return $currentMonth1DayDatetime;
    }

    public function needSave(): bool
    {
        return $this->needSave;
    }
}