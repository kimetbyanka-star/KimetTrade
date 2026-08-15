<?php

namespace Kimet\Trade\Components\Forms\Controllers\Realty;

use Kimet\Trade\Components\Forms\Controllers\FlexibleFormController;

include_once __DIR__ . '/../FlexibleFormController.php';

class RealtyObjectPriceController extends FlexibleFormController {

    public function addAction() {

        if($this->success()) {

            $id = $this->form->getField("id")->getRequestValue();
            $oid = $this->form->getField("oid")->getRequestValue();

            $pricePlanObject = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::createObject();
            $pricePlanObject->setName($this->form->getField("name")->getRequestValue());
            $pricePlanObject->setDeveloper($id);
            $pricePlanObject->setObject($oid);
            $pricePlanObject->setPrice($this->form->getField("price")->getRequestValue());

            $rooms = $this->form->getField("rooms")->getRequestValue();
            foreach ($rooms as $room) $pricePlanObject->addToRooms(new \Bitrix\Iblock\ORM\PropertyValue($room));

            $floors = $this->form->getField("floors")->getRequestValue();
            foreach ($floors as $floor) $pricePlanObject->addToFloors(new \Bitrix\Iblock\ORM\PropertyValue($floor));

            $result = $pricePlanObject->save();

            if (!$result->isSuccess()) {

                $arErrors = $result->getErrorMessages();
                foreach ($arErrors as $error) {

                    $this->form->addError("main", $error);
                }

            } else {

                $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
                    "filter" => [
                        "UF_OBJECT_ID" => $oid,
                        "UF_ROOMS" => $this->form->getField("rooms")->getRequestValue(),
                        "UF_FLOOR_NUMBER" => $this->form->getField("floors")->getRequestValue()
                    ],
                ])->fetchCollection();
                foreach ($flats as $flat) {

                    $flat->setUfPrice($pricePlanObject->getId());
                    $flat->save();
                }
            }
        }
    }

    public function editAction() {

        if($this->success()) {

            $id = $this->form->getField("pid")->getRequestValue();

            $pricePlanObject = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
                "select" => ["ID", "NAME", "ROOMS", "FLOORS", "PRICE", "OBJECT.ELEMENT"],
                "filter" => [
                    "ID" => $id
                ],
            ])->fetchObject();

            if($pricePlanObject) {

                $pricePlanObject->setPrice($this->form->getField("price")->getRequestValue());

                $rooms = $this->form->getField("rooms")->getRequestValue();
                $pricePlanObject->removeAllRooms();
                foreach ($rooms as $room) $pricePlanObject->addToRooms(new \Bitrix\Iblock\ORM\PropertyValue($room));

                $floors = $this->form->getField("floors")->getRequestValue();
                $pricePlanObject->removeAllFloors();
                foreach ($floors as $floor) $pricePlanObject->addToFloors(new \Bitrix\Iblock\ORM\PropertyValue($floor));

                $result = $pricePlanObject->save();

                if (!$result->isSuccess()) {

                    $arErrors = $result->getErrorMessages();
                    foreach ($arErrors as $error) {

                        $this->form->addError("main", $error);
                    }

                } else {

                    $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
                        "filter" => [
                            "UF_OBJECT_ID" => $pricePlanObject->getObject()->getElement()->getId(),
                            "UF_ROOMS" => $this->form->getField("rooms")->getRequestValue(),
                            "UF_FLOOR_NUMBER" => $this->form->getField("floors")->getRequestValue()
                        ],
                    ])->fetchCollection();
                    foreach ($flats as $flat) {

                        $flat->setUfPrice($pricePlanObject->getId());
                        $flat->save();
                    }
                }
            }
        }
    }

    public function deleteAction() {

        if($this->success()) {

            $id = $this->form->getField("pid")->getRequestValue();

            $pricePlanObject = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
                "select" => ["ID", "NAME", "ROOMS", "FLOORS", "PRICE", "OBJECT.ELEMENT"],
                "filter" => [
                    "ID" => $id
                ],
            ])->fetchObject();

            $pricePlanObject->delete();
        }
    }
}