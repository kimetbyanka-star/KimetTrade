<?php

namespace Kimet\Trade\Tasks\WWW\Magnit;

use Kimet\Trade\Application;
use Kimet\Trade\Tasks\BaseTask;
use Bitrix\Iblock\ORM\PropertyValue;

class MagnitParserDetailTask extends BaseTask
{
    static protected $type = "products.detail";

    public  function execute(): bool
    {
        $app = Application::getInstance();

        $productObject = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'URL', 'PRICE', 'PRICE_TOTAL', 'QUANTITY', 'UNIT.ITEM', 'MULTIPLICITY', 'PARSER.ELEMENT', 'DATE_UPDATED', 'COUNT_ERRORS'],
            'filter' => [
                '=ACTIVE' => 'Y',
                [
                    'LOGIC' => 'OR',
                    'DATE_UPDATED.VALUE' => false,
                    '!DATE_UPDATED.VALUE' => (new \Bitrix\Main\Type\DateTime())->format('Y-m-d'),
                    //'ID' => 1488
                ]
            ],
            'order' => [
                'DATE_UPDATED.VALUE' => 'ASC'
            ],
            'limit' => 1
        ])->fetchObject();

        if($productObject) {

            $productUnit = $productObject->getUnit()->getItem()->getValue();

            $parserClass = $productObject->getParser()->getElement()->getCode();
            if($parserClass) {

                $parser = new $parserClass($productObject->getUrl()->getValue());
                $data = $parser->execute();

                if($productUnit == "шт." && $productUnit != $data["unit"]) {

                    $data["multiplicity"] = $productObject->getMultiplicity()->getValue();
                    $data["unit"] = 'шт.';

                } else if($data["multiplicity"] > 0 && $data["unit"] == 'л') {

                    $data["multiplicity"] = 1000 * $data["multiplicity"];
                    $data["unit"] = 'мл';

                } else if($data["multiplicity"] > 0 && $data["unit"] == 'кг') {

                    $data["multiplicity"] = 1000 * $data["multiplicity"];
                    $data["unit"] = 'г';
                }

                $productObject->setTimestampX(new \Bitrix\Main\Type\DateTime());

                if($data["price"] > 0 && $data["multiplicity"] > 0 &&
                    ($productObject->getPrice()->getValue() != $data["price"] || $productObject->getMultiplicity()->getValue() != $data["multiplicity"])) {

                    if($productUnit == $data["unit"]) {

                        $totalPrice = round(($productObject->getQuantity()->getValue() / $data["multiplicity"]) * $data["price"], 2);

                        \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::add([
                            'UF_PRODUCT' => $productObject->getId(),
                            'UF_PRICE' => $data["price"],
                            'UF_MULTIPLICITY' => $data["multiplicity"],
                            'UF_DATETIME' => new \Bitrix\Main\Type\DateTime()
                        ]);

                        $productObject->setPrice($data["price"]);
                        $productObject->setPriceTotal($totalPrice);
                        $productObject->setMultiplicity($data["multiplicity"]);
                        $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                        //$productObject->save();
                    }

                    $productObject->setCountErrors(0);
                    $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                    $this->recalcInflation($productObject);
                    $productObject->save();

                } else if($data["price"] > 0 || $data["multiplicity"] > 0) {

                    $productObject->setCountErrors(0);
                    $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                    $this->recalcInflation($productObject);
                    $productObject->save();

                } else {

                    $productObject->setCountErrors(intval($productObject->getCountErrors()->getValue()) + 1);
                    $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                    $this->recalcInflation($productObject);
                    $productObject->save();

                    $app->getLogger()->warning("Empty Magnit product data", [
                        'url' => $productObject->getUrl()->getValue(),
                        'parserClass' => $parserClass,
                        'response' => $data
                    ]);
                }


            }
        }

        return true;
    }

    private function recalcInflation($productObject) {

        $currentMonth1DayDatetime = $this->getDatetime1Day();

        $previousMonth1DayDatetime = clone $currentMonth1DayDatetime;
        $previousMonth1DayDatetime->add('-1 month');

        $previous2Month1DayDatetime = clone $currentMonth1DayDatetime;
        $previous2Month1DayDatetime->add('-2 month');

        $avgRate2Month = $this->getAvgRateByDates($productObject, $previous2Month1DayDatetime, $previousMonth1DayDatetime, false);
        $avgRate1Month = $this->getAvgRateByDates($productObject, $previousMonth1DayDatetime, $currentMonth1DayDatetime, true);

        if($avgRate2Month > 0) $inflationRate = round((($avgRate1Month - $avgRate2Month) / $avgRate2Month) * 100, 2);
        else $inflationRate = 0;

        $productObject->setInflationMM($inflationRate);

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

        $avgRate1Month = $this->getAvgRateByDates($productObject, $previousMonth1DayDatetime, $currentMonth1DayDatetime, false);
        $avgRate2Month = $this->getAvgRateByDates($productObject, $previousMonthYear1DayDatetime, $currentYear1DayDatetime, true);

        if($avgRate2Month > 0) $inflationRate = round((($avgRate1Month - $avgRate2Month) / $avgRate2Month) * 100, 2);
        else $inflationRate = 0;

        $productObject->setInflationSumy($inflationRate);
    }

    private function getAvgRateByDates($productObject, \Bitrix\Main\Type\DateTime $startDate, \Bitrix\Main\Type\DateTime $finishDate, $top = true): float
    {
        $avgRate2Month = 0;

        $rates = [];
        $estimations = \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::getList([
            'select' => ['ID', 'UF_MULTIPLICITY', 'UF_PRICE', 'UF_DATETIME'],
            'filter' => [
                'UF_PRODUCT' => $productObject->getId(),
                '>=UF_DATETIME' => $startDate,
                '<UF_DATETIME' => $finishDate
            ],
            'order' => ['UF_DATETIME' => 'ASC']
        ])->fetchCollection();

        if($estimations->count() > 0) {

            foreach ($estimations as $estimation) $rates[$estimation->getUfDatetime()->format('d.m.Y')] = $estimation->getUfPrice();
            $avgRate2Month = round(count($rates) > 0 ? array_sum($rates) / count($rates) : 0, 2);
        } else {

            if($top) {

                $estimation = \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::getList([
                    'filter' => [
                        'UF_PRODUCT' => $productObject->getId(),
                        '>UF_DATETIME' => $finishDate
                    ],
                    'order' => ['UF_DATETIME' => 'ASC'],
                    'limit' => 1
                ])->fetchObject();

            } else {

                $estimation = \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::getList([
                    'filter' => [
                        'UF_PRODUCT' => $productObject->getId(),
                        '<UF_DATETIME' => $startDate
                    ],
                    'order' => ['UF_DATETIME' => 'DESC'],
                    'limit' => 1
                ])->fetchObject();
            }

            if($estimation) $avgRate2Month = $estimation->getUfPrice();
        }

        return $avgRate2Month;
    }

    private function getDatetime1Day(): \Bitrix\Main\Type\DateTime
    {
        $currentMonth1DayDatetime = new \Bitrix\Main\Type\DateTime();
        $currentMonth1DayDatetime->setTime(0, 0, 0);
        $currentMonth1DayDatetime->setDate($currentMonth1DayDatetime->format('Y'), $currentMonth1DayDatetime->format('m'), 1);

        return $currentMonth1DayDatetime;
    }

    private function getDatetimeYear1Day(): \Bitrix\Main\Type\DateTime
    {
        $currentMonth1DayDatetime = new \Bitrix\Main\Type\DateTime();
        $currentMonth1DayDatetime->setTime(0, 0, 0);
        $currentMonth1DayDatetime->setDate($currentMonth1DayDatetime->format('Y'), 1, 1);

        return $currentMonth1DayDatetime;
    }
}