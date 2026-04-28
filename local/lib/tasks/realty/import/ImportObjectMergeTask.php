<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;
use \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable;

include_once ('../SyncTask.php');

class ImportObjectMergeTask extends SyncTask
{

    public function execute(): bool
    {

        $objectId = $this->getOption("objectId");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'DATE_READY', 'UPDATE_DATE', 'INVEST_MERGE', 'IPOTEKA_MERGE'],
            'filter' => [
                'ID' => $objectId
            ]
        ])->fetchObject();

        if($realtyObject) {

            $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
            $region = $entity::getList([
                "select" => ["ID", 'IBLOCK_SECTION_ID', 'IBLOCK_ID', "UF_FBS_REGION"],
                "filter" => [
                    "IBLOCK_ID" => $iblockId,
                    "ID" => $realtyObject->getIblockSectionId()
                ],
                'order' => ['NAME' => 'ASC']
            ])->fetchObject();

            if(!$region->getUfFbsRegion()) {

                $region = $entity::getList([
                    "select" => ["ID", 'IBLOCK_SECTION_ID', 'IBLOCK_ID', "UF_FBS_REGION"],
                    "filter" => [
                        "IBLOCK_ID" => $iblockId,
                        "ID" => $region->getIblockSectionId()
                    ],
                    'order' => ['NAME' => 'ASC']
                ])->fetchObject();
            }

            if(!$region->getUfFbsRegion()) return true;

            $fbsRegions = IBlock::getEnumValues(
                \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
                'REGION', ['VALUE' => 'ASC'], false);

            $fbsMarkets = IBlock::getEnumValues(
                \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
                'MARKET');

            $fbsTypes = IBlock::getEnumValues(
                \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
                'TYPE');

            $enumRegion = $fbsRegions[$region->getUfFbsRegion()];
            $enumMarket = $fbsMarkets["MARKET1"];
            $enumType = $fbsTypes["1TYPE"];

            $startDate = new \Bitrix\Main\Type\Date();
            $startDate->add("- ".(12 * 10 + 1)." months");

            $readyDate = new \Bitrix\Main\Type\Date($realtyObject->getDateReady()->getValue(), "Y-m-d");
            $readyDate->add("- ".(12 * 10 + 1)." months");

            $calculator = new \Kimet\Trade\Helpers\Realty\InvestmentRealtyAgainstDepositCalculate($enumRegion, $enumMarket, $enumType, $realtyObject->getAvgPrice()->getValue(), 10, $startDate, true, $readyDate);
            $result = $calculator->calculate();

            $saveSuccess = false;
            if($result["finishDateRealtyPrice"] > 0) {

                $rate = round((($result["finishDateRealtyPrice"] + $result["totalRentSum"]) / $result["accumulateDepositSum"] - 1) * 100, 0);

                $realtyObject->setInvestMerge($rate);
                $saveSuccess = true;
            }

            $annuityPayment = \Kimet\Trade\Helpers\Algoritm\LoanCalculator::calculateAnnuityPayment($realtyObject->getAvgPrice()->getValue() * 0.8, 6, 12 * 10);
            $calculator = new \Kimet\Trade\Helpers\Realty\RealtyDepositAgainstMortgageCalculate($enumRegion, $enumMarket, $enumType, $realtyObject->getAvgPrice()->getValue(), $realtyObject->getAvgPrice()->getValue() * 0.2, 10, $annuityPayment, $startDate, "rent", $readyDate);
            $result = $calculator->calculate();

            if($result["finishDateRealtyPrice"] > 0) {

                $rate = round((($result["finishDateRealtyPrice"] + $result["totalRentSum"] - $result["totalMortgagePrice"]) / $result["accumulateDepositSum"] - 1) * 100, 0);
                $realtyObject->setIpotekaMerge($rate);
                $saveSuccess = true;
            }

            if($saveSuccess) {

                $currentDatetime = new \Bitrix\Main\Type\DateTime();
                $realtyObject->setDatetimeMergeUpdated($currentDatetime);
                $realtyObject->save();
            }
        }

        return true;
    }
}