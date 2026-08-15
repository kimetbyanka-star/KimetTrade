<?php

namespace Kimet\Trade\Components\Forms\Controllers\Realty;

use Error;
use Kimet\Trade\Components\Forms\Controllers\FlexibleFormController;

include_once __DIR__ . '/../FlexibleFormController.php';

class RealtyObjectContactController extends FlexibleFormController {

    public function editAction() {

        if($this->success()) {

            $id = $this->form->getField("id")->getRequestValue();
            $oid = $this->form->getField("oid")->getRequestValue();

            $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
                'filter' => [
                    'ID' => $id
                ],
                'limit' => 1
            ])->fetchObject();

            $contactObject = \Bitrix\Iblock\Elements\ElementRealtyDeveloperContactsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'PHONE', 'EMAIL', 'WWW', 'CONTACT'],
                'filter' => [
                    'DEVELOPER.VALUE' => $id,
                    'OBJECT.VALUE' => $oid
                ],
                'limit' => 1
            ])->fetchObject();

            if (!$contactObject) {

                $contactObject = \Bitrix\Iblock\Elements\ElementRealtyDeveloperContactsTable::createObject();
                $contactObject->setDeveloper($id);
                $contactObject->setObject($oid);
            }

            $contactObject->setName($this->form->getField("contact")->getRequestValue());
            $contactObject->setPhone($this->form->getField("phone")->getRequestValue());
            $contactObject->setEmail($this->form->getField("email")->getRequestValue());
            $contactObject->setWww($developerObject->getWww()->getValue());
            $contactObject->setContact($this->form->getField("contact")->getRequestValue());

            $result = $contactObject->save();

            if (!$result->isSuccess()) {

                $arErrors = $result->getErrorMessages();
                foreach ($arErrors as $error) {

                    $this->form->addError("main", $error);
                }
            }
        }
    }
}