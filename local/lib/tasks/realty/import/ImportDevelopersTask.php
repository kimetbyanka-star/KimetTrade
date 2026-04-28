<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;

include_once ('../SyncTask.php');

class ImportDevelopersTask extends SyncTask
{

    public function execute(): bool {

        $developerId = $this->getOption("developerId");

        if(!empty($this->data["data"])) {

            $contactData = [];
            if(preg_match('/\\\\"contact\\\\":(\{.*?\})/iu', $this->data["data"], $regs)) {

                $tmpDate = str_replace('\\"', '"', $regs[1]);
                $contactData = json_decode($tmpDate, true);
            }

            if(count($contactData)) {

                $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN'],
                    'filter' => [
                        'ID' => $developerId
                    ],
                    'limit' => 1
                ])->fetchObject();

                if($developerObject) {

                    if($contactData["director"]) $developerObject->setContact($contactData["director"]);
                    if($contactData["site"]) $developerObject->setWww($contactData["site"]);
                    if($contactData["phone"]) $developerObject->setPhone($contactData["phone"]);
                    if($contactData["email"]) $developerObject->setEmail($contactData["email"]);

                    $developerObject->save();
                }

            } else $this->error("Контакты не найдены");

            return ($this->isError() == false);

        } else {

            $this->error("Ответ пуст");
            return false;
        }

        return true;
    }
}