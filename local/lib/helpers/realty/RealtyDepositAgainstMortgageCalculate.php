<?php

namespace Kimet\Trade\Helpers\Realty;

use \Kimet\Trade\Helpers\Algoritm\AdvancedFourierApproximation;
use \Kimet\Trade\Helpers\Algoritm\LoanCalculator;

class RealtyDepositAgainstMortgageCalculate
{

    private $historyProcStaves;
    private $forecastProcStaves;
    private $finishDate;
    private $historyRealtyPrices;
    private $forecastRealtyPrices;

    private $region;
    private $market;
    private $type;
    private $price;
    private $initialPayment;
    private $loanTerm;
    private $annuityPayment;
    private $startDate;
    private $realtyReadyDate;
    private $rent;

    public function __construct($region, $market, $type, $price, $initialPayment, $loanTerm, $annuityPayment, $startDate, $rent, $realtyReadyDate = false)
    {
        $this->region = $region;
        $this->market = $market;
        $this->type = $type;
        $this->price = $price;
        $this->initialPayment = $initialPayment;
        $this->loanTerm = $loanTerm;
        $this->annuityPayment = $annuityPayment;
        $this->startDate = $startDate;
        $this->realtyReadyDate = $realtyReadyDate;
        $this->rent = $rent;
        $this->finishDate = (clone $startDate)->add($loanTerm." years")->add("1 day");
        $this->init();
    }

    private function init()
    {
        $this->initProcStaves();
        $this->initRealtyPrices();
    }

    private function initRealtyPrices()
    {
        $currentDate = new \Bitrix\Main\Type\Date();

        $this->historyRealtyPrices = \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getList([
            'filter' => [
                'REGION.VALUE' => $this->region->getId(),
                'MARKET.VALUE' => $this->market->getId(),
                'TYPE.VALUE' => $this->type->getId(),
                '>=ACTIVE_FROM' => '01.01.2009'//$this->startDate
            ],
            'select' => ['ID', 'ACTIVE_FROM', 'ACTIVE_TO', 'PRICE'],
            'order' => ['ACTIVE_FROM' => 'ASC']
        ])->fetchCollection();

        $lastRealtyPrice = null;
        $signalPrices = [];
        foreach ($this->historyRealtyPrices as $realtyPrice) {

            $signalPrices[] = $realtyPrice->getPrice()->getValue();
            $lastRealtyPrice = $realtyPrice;
        }

        $dateFrom = $lastRealtyPrice->getActiveFrom();
        $dateFrom = new \Bitrix\Main\Type\Date($dateFrom);
        $dateFrom->add('3 month');

        if(count($this->historyRealtyPrices) >= 32 && ($this->finishDate > $dateFrom)) {

            while ($this->finishDate > $dateFrom) {

                $dateTo = clone $dateFrom;
                $dateTo->add('3 month')->add('-1 day');

                $this->forecastRealtyPrices[] = [
                    'dateFrom' => clone $dateFrom,
                    'dateTo' => $dateTo,
                    'price' => 0
                ];

                $dateFrom->add('3 month');
            }

            if(count($this->forecastRealtyPrices) > 0) {

                $signals = [];
                $lastPrice = 0;
                foreach($signalPrices as $signalPrice) {

                    if($lastPrice > 0) {

                        $rate = round((($signalPrice - $lastPrice) / $lastPrice) * 100, 3);
                        $signals[] = $rate;
                    }

                    $lastPrice = $signalPrice;
                }

                $advanced = new AdvancedFourierApproximation($signals, 8);
                $forecast = $advanced->forecast(count($this->forecastRealtyPrices) + 1);

                $lastPrice = $lastRealtyPrice->getPrice()->getValue();
                foreach ($this->forecastRealtyPrices as $key => $forecastRealtyPrice) {

                    //var_dump($forecast[$key]);
                    //if($forecast[$key] > 0) {
                        $this->forecastRealtyPrices[$key]["price"] = round($lastPrice * (1 + $forecast[$key] / 100), 2);
                        $lastPrice = $this->forecastRealtyPrices[$key]["price"];
                    //} else $this->forecastRealtyPrices[$key]["price"] = $lastPrice;

                    //var_dump($this->forecastRealtyPrices[$key]["price"]);
                }
            }
        }
    }

    private function initProcStaves()
    {
        $currentDate = new \Bitrix\Main\Type\Date();

        $lastProcStav = null;
        $this->historyProcStaves = \Kimet\Trade\Entities\Content\AvgProcStavTable::getList([
            'select' => ['*'],
            'order' => ['UF_DATE_FROM' => 'ASC']
        ])->fetchCollection();

        if($this->finishDate > $currentDate) {

            $signals = [];
            foreach ($this->historyProcStaves as $procStav) {

                $signals[] = $procStav->getUfRate();
                $lastProcStav = $procStav;
            }

            $code = $lastProcStav->getUfCode();
            $dateFrom = $lastProcStav->getUfDateFrom();

            while ($this->finishDate > $dateFrom) {

                $procStav = self::getNextProcStav($code);

                $code = $procStav["code"];
                $dateFrom = $procStav["dateFrom"];
                $this->forecastProcStaves[] = $procStav;
            }

            if(count($this->forecastProcStaves) > 0) {

                $advanced = new AdvancedFourierApproximation($signals, 8);
                $forecast = $advanced->forecast(count($this->forecastProcStaves));

                foreach ($this->forecastProcStaves as $key => $procStav)
                    $this->forecastProcStaves[$key]["rate"] = round($forecast[$key], 3);
            }
        }
    }

    private static function getNextProcStav($currentCodeProcStav)
    {
        $arrDate = explode(".", $currentCodeProcStav);
        $decade = $arrDate[0];

        $nextDecade = null;
        if($decade == 'I') $nextDecade = 'II';
        else if($decade == 'II') $nextDecade = 'III';
        else if($decade == 'III') $nextDecade = 'I';

        $dateFrom = new \Bitrix\Main\Type\Date("01.".$arrDate[1].".".$arrDate[2]);
        $dateTo = new \Bitrix\Main\Type\Date("01.".$arrDate[1].".".$arrDate[2]);
        if($nextDecade == 'I') {

            $dateFrom->add("1 month");
            $dateTo->add("1 month")->add("10 days");

        } else if($nextDecade == 'II') {

            $dateFrom->add("10 days");
            $dateTo->add("20 days");

        } else if($nextDecade == 'III') {

            $dateFrom->add("20 days");
            $dateTo->add("1 month")->add("-1 day");
        }

        return [
            "code" => $nextDecade.".".$dateFrom->format("m.Y"),
            "dateFrom" => $dateFrom,
            "dateTo" => $dateTo
        ];
    }

    public function getAccumulateDepositSum()
    {
        $totalSum = $this->initialPayment;
        $date = clone $this->startDate;
        $months = $this->loanTerm * 12;

        $startRentPrice = $this->getRealtyPriceByDate($date);

        for ($i = 0; $i < $months; $i++) {

            $rentingPrice = 0;
            if($this->rent == "renting") {

                if($this->realtyReadyDate == false || $this->realtyReadyDate > $date) {
                    $rentingPrice = $this->price * (1 + ($this->getRealtyPriceByDate($date) - $startRentPrice) / $startRentPrice) * 0.06 / 12;
                }
            };

            $procStav = self::getProcStavByDate($date);
            $totalSum += ($totalSum * $procStav / 100) / 12 + $this->annuityPayment - $rentingPrice;
            $date->add("1 month");
        }


        return $totalSum;
    }

    public function getProcStavByDate($date)
    {

        foreach ($this->historyProcStaves as $procStav) {

            if($date >= $procStav->getUfDateFrom() && $date <= $procStav->getUfDateTo())
                return $procStav->getUfRate();
        }

        foreach ($this->forecastProcStaves as $procStav) {
               if($date >= $procStav["dateFrom"] && $date <= $procStav["dateTo"])
                return $procStav["rate"];
        }

        return 0;
    }

    public function getRealtyPriceByDate($date)
    {
        foreach ($this->historyRealtyPrices as $realtyPrice) {

            $dateFrom = new \Bitrix\Main\Type\Date($realtyPrice->getActiveFrom());
            $dateTo = new \Bitrix\Main\Type\Date($realtyPrice->getActiveTo());

            if($date >= $dateFrom && $date <= $dateTo)
                return $realtyPrice->getPrice()->getValue();
        }

        foreach ($this->forecastRealtyPrices as $realtyPrice) {

            /*echo $date->format("d.m.Y")." ".$realtyPrice["dateFrom"]->format("d.m.Y")." ".$realtyPrice["dateTo"]->format("d.m.Y");
            var_dump($date <= $realtyPrice["dateTo"]);
            exit;*/

            if($date >= $realtyPrice["dateFrom"] && $date <= $realtyPrice["dateTo"]) {
                return $realtyPrice["price"];
            }
        }

        return $this->price;
    }

    public function calculate()
    {
        $startDate = $this->getStartDate();
        $finishDate = $this->getFinishDate();

        $startDatePrice = $this->getRealtyPriceByDate($startDate);
        $finishDatePrice = $this->getRealtyPriceByDate($finishDate);

        $calculator = new LoanCalculator($this->price - $this->initialPayment, $this->annuityPayment);
        $rateData = $calculator->calculateRate($this->loanTerm * 12);

        $totalRentSum = 0;
        $date = clone $this->startDate;
        $months = $this->loanTerm * 12;
        $startRentPrice = $this->getRealtyPriceByDate($date);

        if($finishDatePrice > 0 && $startRentPrice > 0) {

            if($this->rent == "rent") {

                for ($i = 0; $i < $months; $i++) {

                    if($this->realtyReadyDate == false || $this->realtyReadyDate <= $date) {

                        $rentPrice = $this->price * (1 + ($this->getRealtyPriceByDate($date) - $startRentPrice) / $startRentPrice) * 0.06 / 12;
                        $procStav = self::getProcStavByDate($date);
                        $totalRentSum += ($totalRentSum * $procStav / 100) / 12 + $rentPrice;
                    }
                    $date->add("1 month");
                }

            }
        }

        return [
            "startDate" => $this->startDate,
            "finishDate" => $this->finishDate,
            "accumulateDepositSum" => round($this->getAccumulateDepositSum(), 2),
            "annualRate" => round($rateData['annual_rate'], 2),
            "totalMortgagePrice" => round(($this->annuityPayment * $this->loanTerm * 12) + $this->initialPayment, 2),
            "finishDateRealtyPrice" => $this->price * (1 + ($finishDatePrice - $startDatePrice) / $startDatePrice),
            "totalRentSum" => $totalRentSum
        ];
    }

    public function getStartDate()
    {
        return $this->startDate;
    }

    public function getFinishDate()
    {
        return $this->finishDate;
    }
}