<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$pid = intval($_REQUEST["pid"]);
$id = intval($_REQUEST["id"]);
$oid = intval($_REQUEST["oid"]);
$action = trim($_REQUEST["action"]);

$form = \Kimet\Trade\Components\Forms\Custom\JsonForm::createInstance("realtyPriceForm", "Редактирование ценового предложения недвижимости");
$form->setAction("/profile/realty/ajax/prices.php");
$form->setSelector('.ajax-form-object-prices');
$form->addField((new \Kimet\Trade\Components\Forms\Types\TextTypeField("action", "Действие", "hidden", in_array($action, ["add", "edit", "delete"]) ? $action : "add")));
$form->addField(new \Kimet\Trade\Components\Forms\Types\TextTypeField("pid", "ID ценового плана", "hidden", $pid));

if($action != "delete") {

    $form->addField(new \Kimet\Trade\Components\Forms\Types\TextTypeField("oid", "ID объекта", "hidden", $oid));
    $form->addField(new \Kimet\Trade\Components\Forms\Types\TextTypeField("id", "ID застройщика", "hidden", $id));
    $form->addField(
        (new \Kimet\Trade\Components\Forms\Types\TextTypeField("name", "Название", "text", '', true))
            ->addValidator(
                (new \Kimet\Trade\Components\Forms\Validators\RegexValidator("Название может содержать только буквы, цифры, пробелы и символы . , - _"))
                    ->setPattern("/^[a-zA-Zа-яА-ЯёЁ0-9\s\.\,\-\_]+$/u")
            )
    );
    $form->addField(
        (new \Kimet\Trade\Components\Forms\Types\TextTypeField("price", "Цена, руб. за м<sup>2</sup>", "number", '', true))
            ->addValidator(
                (new \Kimet\Trade\Components\Forms\Validators\IntegerValidator("Цена должна быть целым числом"))
            )
    );

    $startRooms = [];
    $startFloors = [];

    $form->setCallbackJsFunction('processPriceFormResult');

    $form->setSuccessMessage("Ценовое предложение для объекта успешно сохранено");
}

$form->setController(
    (new \Kimet\Trade\Components\Forms\Controllers\Realty\RealtyObjectPriceController($form))
);


$permission = \Kimet\Trade\Permissions::get("realtyObjectPriceEdit", ["price" => $pid, "developer" => $id, "object" => $oid]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "blocks" => ["prices"],
    'prices' => []
]);

if($permission->access()) {

    if($pid > 0) {

        $pricePlan = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
            "select" => ["ID", "NAME", "DEVELOPER.ELEMENT", "OBJECT.ELEMENT", "ROOMS", "FLOORS", "PRICE"],
            "filter" => [
                "ID" => $pid
            ],
        ])->fetchObject();

        if($pricePlan) {

            $id = $pricePlan->getDeveloper()->getElement()->getId();
            $oid = $pricePlan->getObject()->getElement()->getId();

            if($action != "delete") {

                $startRooms = array_map(function ($room) {
                    return $room->getValue();
                }, $pricePlan->getRooms()->getAll());

                $startFloors = array_map(function ($floor) {
                    return $floor->getValue();
                }, $pricePlan->getFloors()->getAll());

                $form->setFieldValue("id", $id);
                $form->setFieldValue("oid", $oid);
                $form->setFieldValue("name", $pricePlan->getName());
                $form->setFieldValue("price", $pricePlan->getPrice()->getValue());
            }
        }
    }

    $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
        'filter' => [
            'ID' => $id,
            'OWNER.VALUE' => $USER->GetID()
        ],
        'limit' => 1
    ])->fetchObject();

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'DEVELOPER.ELEMENT'],
        'filter' => [
            'ID' => $oid,
            'DEVELOPER.VALUE' => $developerObject->getId()
        ],
        'limit' => 1
    ])->fetchObject();

    if ($developerObject && $realtyObject) {

        if($action != "delete") {

            $roomsEnums = [];
            $floorsEnums = [];
            $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
                "filter" => [
                    "UF_OBJECT_ID" => $realtyObject->getId()
                ],
                "order" => ["UF_ROOMS" => "ASC"]
            ])->fetchCollection();
            foreach ($flats as $flat) {

                if (!array_key_exists($flat->getUfRooms(), $roomsEnums)) {

                    $roomsEnums[$flat->getUfRooms()] = [
                        "id" => $flat->getUfRooms(),
                        "name" => $flat->getUfRooms() . " комн.",
                    ];
                }
                $form->addField(
                    (new \Kimet\Trade\Components\Forms\Types\CheckboxMultipleTypeField("rooms", "Распространяется на количество комнат", $roomsEnums, $startRooms, true))
                );

                if (!array_key_exists($flat->getUfFloorNumber(), $floorsEnums)) {

                    $floorsEnums[$flat->getUfFloorNumber()] = [
                        "id" => $flat->getUfFloorNumber(),
                        "name" => $flat->getUfFloorNumber() . " этаж",
                    ];
                }
                $form->addField(
                    (new \Kimet\Trade\Components\Forms\Types\CheckboxMultipleTypeField("floors", "Распространяется на этажи", $floorsEnums, $startFloors, true))
                );
            }
        }

        $form->process();

        if($action != "delete") $response->setParam("form", $form->serialize());
        $response->setSuccess(true);

        $pricePlans = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
            "select" => ["ID", "NAME", "ROOMS", "FLOORS", "PRICE"],
            "filter" => [
                "OBJECT.VALUE" => $oid
            ],
        ])->fetchCollection();
        foreach ($pricePlans as $pricePlan) {

            $roomsCollection = $pricePlan->getRooms();
            $floorsCollection = $pricePlan->getFloors();

            $dataValue = [
                "id" => $pricePlan->getId(),
                "name" => $pricePlan->getName(),
                "price" => $pricePlan->getPrice()->getValue(),
            ];

            foreach ($roomsCollection as $room) $dataValue["rooms"][] = $room->getValue();
            foreach ($floorsCollection as $floor) $dataValue["floors"][] = $floor->getValue();

            $response->addToArrayParam("prices", $dataValue);
        }
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();