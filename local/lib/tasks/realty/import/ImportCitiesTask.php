<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;

include_once ('../SyncTask.php');

class ImportCitiesTask extends SyncTask
{

    public function execute(): bool {

        $sectionId = $this->getOption("sectionId");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
        $bs = new \CIBlockSection;

        if(!empty($this->data["data"]["list"])) {

            foreach($this->data["data"]["list"] as $city) {

                if($city["type"] != 0) continue;

                $xmlId = $city["id"];
                $cityObject = \Bitrix\Iblock\SectionTable::getList([
                    "filter" => [
                        "IBLOCK_ID" => $iblockId,
                        "XML_ID" => $xmlId
                    ]
                ])->fetchObject();

                if($cityObject) {

                    $bs->Update($cityObject->getId(), ["UF_IS_CITY" => true]);

                } else {
                    $section = \Bitrix\Iblock\SectionTable::createObject();
                    $section->setIblockId($iblockId);
                    $section->setIblockSectionId($sectionId);
                    $section->setName($city["name"]);
                    $section->setXmlId($xmlId);
                    $result = $section->save();

                    if (!$result->isSuccess()) {

                        $errors = $result->getErrors();
                        foreach ($errors as $error) $this->error('[' . $error->getCode() . '] ' . $error->getMessage());
                    }
                }
            }

            return ($this->isError() == false);

        } else {

            $this->error("Массив регионов пуст");
            return false;
        }

        return true;
    }
}