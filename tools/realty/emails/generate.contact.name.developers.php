<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$realtyDevelopers = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'CONTACT', 'CONTACT_NAME'],
])->fetchCollection();

foreach ($realtyDevelopers as $realtyDeveloper) {

    $contact = $realtyDeveloper->getContact()?->getValue();

    if($contact && !$realtyDeveloper->getContactName()?->getValue()) {

        $contactName = implode(" ", array_slice(explode(" ", $contact), 1));
        $realtyDeveloper->setContactName($contactName);
        $realtyDeveloper->save();
    }
}