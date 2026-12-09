<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;
use \Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

include_once ('../SyncTask.php');

class ImportObjectSalesTask extends SyncTask
{

    public function execute(): bool
    {

        $objectId = $this->getOption("objectId");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        $saleStart = false;
        $saleFinish = true;

        if($this->data["data"]["saleNotStartedFlg"] == 1) {

            $saleFinish = false;
            return true;

        } else {

            $date = new \Bitrix\Main\Type\Date();
            $saleStart = true;

            $apartmentsAggTotal = 0;
            $apartmentsAggRealised = 0;

            foreach ($this->data["data"] as $paramCode => $data) {

                $name = str_replace("Data", "", $paramCode)."Total";
                $value = intval($data["total"]);
                $this->setValue("sales", $name, $value);

                if($name == "apartmentsAggTotal") $apartmentsAggTotal = $value;

                $name = str_replace("Data", "", $paramCode)."Realised";
                $value = intval($data["realised"]);
                $this->setValue("sales", $name, $value);

                if($name == "apartmentsAggRealised") $apartmentsAggRealised = $value;

                $name = str_replace("Data", "", $paramCode)."Perc";
                $value = floatval($data["perc"]);
                $this->setValue("sales", $name, $value);

                if($value < 100) $saleFinish = false;
            }
        }

        if($realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
            'filter' => [
                'ID' => $objectId
            ],
            'limit' => 1
        ])->fetchObject()) {

            $realtyObject->setSaleStart($saleStart ? 1 : 0);
            $realtyObject->setSaleFinish($saleFinish ? 1 : 0);

            if($apartmentsAggTotal > 0 || $apartmentsAggRealised > 0) $realtyObject->setElemLivingSaleCnt($apartmentsAggTotal - $apartmentsAggRealised);

            $realtyObject->save();
        }

        return true;
    }

    protected function setValue($block, $name, $value): bool {

        $objectId = $this->getOption("objectId");
        $date = new \Bitrix\Main\Type\Date();
        //$date = new \Bitrix\Main\Type\Date("13.11.2026", "d.m.Y");

        $valueObject = RealtyObjectsStatTable::getList([
            "filter" => [
                "UF_OBJECT" => $objectId,
                "UF_DATE" => $date,
                "UF_BLOCK" => $block,
                "UF_PARAM" => $name
            ]
        ])->fetchObject();

        if($valueObject) {

            $valueObject->setUfValue($value);
            $valueObject->save();

        } else {

            $valueObject = RealtyObjectsStatTable::createObject();
            $valueObject->setUfObject($objectId);
            $valueObject->setUfDate($date);
            $valueObject->setUfBlock($block);
            $valueObject->setUfParam($name);
            $valueObject->setUfValue($value);
            $valueObject->save();
        }

        return true;
    }
}