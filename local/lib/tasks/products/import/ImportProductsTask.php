<?php

namespace Kimet\Trade\Tasks\Products\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;

include_once ('../SyncTask.php');

class ImportObjectsTask extends SyncTask
{

    public function execute(): bool {

        $id = $this->getOption("id");

        if(!empty($this->data["data"])) {

            echo 'ok'; exit;
            return ($this->isError() == false);

        } else {

            $this->error("Массив объектов пуст");
            return false;
        }

        return true;
    }

    protected function processDeveloper(array $data): int {

        $xmlId = $data["devId"];
        $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN'],
            'filter' => [
                'XML_ID' => $xmlId
            ],
            'limit' => 1
        ])->fetchObject();

        if($developerObject) return $developerObject->getId();

        $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::createObject();
        $developerObject->setName($data["fullName"] ? $data["fullName"] : $data["shortName"]);
        $developerObject->setShortname($data["shortName"]);
        $developerObject->setInn($data["devInn"]);
        $developerObject->setXmlId($xmlId);
        $result = $developerObject->save();

        if (!$result->isSuccess()) {

            $errors = $result->getErrors();
            foreach ($errors as $error) $this->error('[' . $error->getCode() . '] ' . $error->getMessage());

            return false;
        }

        return $result->getId();
    }
}