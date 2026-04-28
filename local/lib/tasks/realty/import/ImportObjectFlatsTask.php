<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;
use \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable;

include_once ('../SyncTask.php');

class ImportObjectFlatsTask extends SyncTask
{

    public function execute(): bool
    {

        $objectId = $this->getOption("objectId");
        $flatType = $this->getOption("flatType");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        if(count($this->data["data"]) > 0) {

            $xmlIds = [];
            $flatsCollection = RealtyObjectsFlatsTable::getList([
                "select" => ["ID", "UF_XML_ID"],
                "filter" => [
                    "UF_OBJECT_ID" => $objectId
                ]
            ])->fetchCollection();
            foreach ($flatsCollection as $flat) $xmlIds[$flat->getUfXmlId()] = $flat->getId();

            $countFlats = count($this->data["data"]);
            $minSquareFlats = 0;
            $maxSquareFlats = 0;
            foreach($this->data["data"] as $flatData) {

                $xmlId = $flatData["elemId"];
                $name = $flatData["odsId"];
                $totalArea = $flatData["totalArea"];
                $rooms = $flatData["rooms"];
                $entranceNumber = $flatData["entranceNumber"];
                $floorNumber = $flatData["floorNumber"];

                if($minSquareFlats == 0 || $minSquareFlats > $totalArea) $minSquareFlats = $totalArea;
                if($maxSquareFlats < $totalArea) $maxSquareFlats = $totalArea;

                if (!array_key_exists($xmlId, $xmlIds)) {

                    $flatObject = RealtyObjectsFlatsTable::createObject();

                    $flatObject->setUfXmlId($xmlId);
                    $flatObject->setUfName($name);
                    $flatObject->setUfTotalArea($totalArea);
                    $flatObject->setUfRooms($rooms);
                    $flatObject->setUfFloorNumber($floorNumber);
                    $flatObject->setUfEntranceNumber($entranceNumber);
                    $flatObject->setUfObjectId($objectId);
                    $flatObject->save();
                }
            }

            if($realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
                'filter' => [
                    'ID' => $objectId
                ],
                'limit' => 1
            ])->fetchObject()) {

                $datetime = new \Bitrix\Main\Type\Datetime();

                if($flatType == "studio") {

                    $realtyObject->setFlatStudioCount($countFlats);
                    $realtyObject->setFlatStudioMinSquare($minSquareFlats);
                    $realtyObject->setFlatStudioMaxSquare($maxSquareFlats);

                } else if($flatType == "oneRoom") {

                    $realtyObject->setFlatOneroomCount($countFlats);
                    $realtyObject->setFlatOneroomMinSquare($minSquareFlats);
                    $realtyObject->setFlatOneroomMaxSquare($maxSquareFlats);

                } else if($flatType == "twoRoom") {

                    $realtyObject->setFlatTworoomCount($countFlats);
                    $realtyObject->setFlatTworoomMinSquare($minSquareFlats);
                    $realtyObject->setFlatTworoomMaxSquare($maxSquareFlats);

                } else if($flatType == "threeRoom") {

                    $realtyObject->setFlatThreeroomCount($countFlats);
                    $realtyObject->setFlatThreeroomMinSquare($minSquareFlats);
                    $realtyObject->setFlatThreeroomMaxSquare($maxSquareFlats);

                } else if($flatType == "fourRoom") {

                    $realtyObject->setFlatFourroomCount($countFlats);
                    $realtyObject->setFlatFourroomMinSquare($minSquareFlats);
                    $realtyObject->setFlatFourroomMaxSquare($maxSquareFlats);
                }

                $realtyObject->save();
            }
        }

        return true;
    }
}