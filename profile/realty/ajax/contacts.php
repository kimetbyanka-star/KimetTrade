<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;

$permission = \Kimet\Trade\Permissions::get("realtyEdit");

$id = intval($_REQUEST["id"]);
$oid = intval($_REQUEST["oid"]);
$action = trim($_REQUEST["action"]);

$form = \Kimet\Trade\Components\Forms\Custom\JsonForm::createInstance("realtyContactForm", "Редактирование контакта недвижимости");
$form->setAction("/profile/realty/ajax/contacts.php");
$form->setSelector('.ajax-form-developer-contacts');
$form->addField((new \Kimet\Trade\Components\Forms\Types\TextTypeField("action", "Действие", "hidden", "edit")));
$form->addField(new \Kimet\Trade\Components\Forms\Types\TextTypeField("oid", "ID объекта", "hidden", $oid));
$form->addField(new \Kimet\Trade\Components\Forms\Types\TextTypeField("id", "ID застройщика", "hidden", $id));

$form->setSuccessMessage("Новые контакты для объекта успешно сохранены");
$form->setController(
    (new \Kimet\Trade\Components\Forms\Controllers\Realty\RealtyObjectContactController($form))
);

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

if($permission->access()) {

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID'],
        'filter' => [
            'ID' => $oid
        ],
        'limit' => 1
    ])->fetchObject();

    $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
        'filter' => [
            'ID' => $id
        ],
        'limit' => 1
    ])->fetchObject();

    if ($developerObject && $realtyObject) {

        $contactObject = \Bitrix\Iblock\Elements\ElementRealtyDeveloperContactsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'PHONE', 'EMAIL', 'WWW', 'CONTACT'],
            'filter' => [
                'DEVELOPER.VALUE' => $id,
                'OBJECT.VALUE' => $oid
            ],
            'limit' => 1
        ])->fetchObject();

        if ($contactObject) {

            $contact = $contactObject->getContact()->getValue();
            $phone = $contactObject->getPhone()->getValue();
            $email = $contactObject->getEmail()->getValue();

        } else {

            $contact = $developerObject->getContact()->getValue();
            $phone = $developerObject->getPhone()->getValue();
            $email = $developerObject->getEmail()->getValue();
        }

        $form->addField(
            (new \Kimet\Trade\Components\Forms\Types\TextTypeField("contact", "Контактное лицо", "text", $contact, true))
                ->addValidator(
                    (new \Kimet\Trade\Components\Forms\Validators\RegexValidator("Название может содержать только буквы и пробелы"))
                        ->setPattern("/^[a-zA-Zа-яА-ЯёЁ\s]+$/u")
                )
        );

        $form->addField(
            (new \Kimet\Trade\Components\Forms\Types\TextTypeField("phone", "Телефон", "text", $phone, true))
                ->addValidator(
                    (new \Kimet\Trade\Components\Forms\Validators\PhoneValidator("Неверный формат телефона"))
                )
        );

        $form->addField(
            (new \Kimet\Trade\Components\Forms\Types\TextTypeField("email", "Email", "email", $email, true))
                ->addValidator(
                    (new \Kimet\Trade\Components\Forms\Validators\EmailAddressValidator("Неверный формат email"))
                )
        );

        $form->process();
        $response->setParam("form", $form->serialize());
        $response->setSuccess(true);
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();
