<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;

include_once ('../SyncTask.php');

class ImportRegionsTask extends SyncTask
{

    public function execute(): bool {

        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        if(!empty($this->data["data"]["list"])) {

            foreach($this->data["data"]["list"] as $region) {

                if($region["type"] != 1) continue;

                $xmlId = $region["id"];
                $exist = \Bitrix\Iblock\SectionTable::getList([
                    "filter" => [
                        "IBLOCK_ID" => $iblockId,
                        "XML_ID" => $xmlId
                    ]
                ]);

                if(!$exist->fetchObject()) {

                    $section = \Bitrix\Iblock\SectionTable::createObject();
                    $section->setIblockId($iblockId);
                    $section->setName($region["name"]);
                    $section->setXmlId($xmlId);
                    $result = $section->save();

                    if (!$result->isSuccess()) {

                        $errors = $result->getErrors();
                        foreach ($errors as $error) $this->error('['.$error->getCode().'] '.$error->getMessage());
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