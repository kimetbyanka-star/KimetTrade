<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$id = intval($_REQUEST["id"]);
$objectId = intval($_REQUEST["objectId"]);
$developerId = intval($_REQUEST["developerId"]);
$action = trim($_REQUEST["action"]);
$rooms = intval($_REQUEST["rooms"]);
$square = floatval($_REQUEST["square"]);

$image = $_FILES["image"] ?? null;

$permission = \Kimet\Trade\Permissions::get("realtyObjectPlanEdit", ["developer" => $developerId, "object" => $objectId]);
$response = \Kimet\Trade\Data\System\Response::fromArray();

if($permission->access()) {

    $bOk = true;
    if(is_null($image)) {

        $response->setParam("message", "Изображение не загружено");
        $bOk = false;
    }

    if($bOk) {

        $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => [
                'ID' => $developerId,
                'OWNER.VALUE' => $USER->GetID()
            ],
            'limit' => 1
        ])->fetchObject();

        $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'NAME', 'DEVELOPER.ELEMENT'],
            'filter' => [
                'ID' => $objectId,
                'DEVELOPER.VALUE' => $developerObject->getId()
            ],
            'limit' => 1
        ])->fetchObject();

        if ($developerObject && $realtyObject) {

            $code = str_replace(",", "_", str_replace(".", "_", "plan_" . $realtyObject->getId() . "_rooms_" . $rooms . "_square_" . $square));

            $realtyObjectPlan = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::getList([
                'select' => ['ID', 'NAME', 'CODE', 'DEVELOPER.ELEMENT', 'OBJECT.ELEMENT', 'SQUARE', 'ROOMS'],
                'filter' => [
                    'DEVELOPER.VALUE' => $developerObject->getId(),
                    'OBJECT.VALUE' => $realtyObject->getId(),
                    'ID' => $id
                ],
                'limit' => 1
            ])->fetchObject();

            if ($realtyObjectPlan) {

                $rooms = intval($realtyObjectPlan->getRooms()->getValue());
                $square = floatval($realtyObjectPlan->getSquare()->getValue());

                $fid = \CFile::SaveFile($image, "iblock");

                if ($action == "flat") $realtyObjectPlan->setPreviewPicture($fid);
                else $realtyObjectPlan->setDetailPicture($fid);

                if ($realtyObjectPlan->save()) {

                    $response->setSuccess(true);
                    $response->setParam("message", "Планировка успешно добавлена");
                    $response->setParam("id", $realtyObjectPlan->getId());
                }

            } else {

                $realtyObjectPlan = \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::createObject();

                $realtyObjectPlan->setName($realtyObject->getName() . ". Планировка " . $rooms . " комн., " . $square . " м²");
                $realtyObjectPlan->setCode($code);
                $realtyObjectPlan->setObject($objectId);
                $realtyObjectPlan->setDeveloper($developerObject->getId());
                $realtyObjectPlan->setSquare($square);
                $realtyObjectPlan->setRooms($rooms);

                $fid = \CFile::SaveFile($image, "iblock");

                if ($action == "flat") $realtyObjectPlan->setPreviewPicture($fid);
                else $realtyObjectPlan->setDetailPicture($fid);

                if ($realtyObjectPlan->save()) {

                    $response->setSuccess(true);
                    $response->setParam("message", "Планировка успешно добавлена");
                    $response->setParam("id", $realtyObjectPlan->getId());
                }
            }

            if($response->getSuccess()) {

                $flats = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
                    "filter" => [
                        "UF_OBJECT_ID" => $realtyObject->getId(),
                        "UF_ROOMS" => $rooms,
                        "UF_TOTAL_AREA" => $square
                    ],
                    "order" => ["UF_ROOMS" => "ASC"]
                ])->fetchCollection();
                foreach ($flats as $flat) {

                    $flat->setUfPlan($realtyObjectPlan->getId());
                    $flat->save();
                }
            }

        } else $response->setParam("message", "Объект не найден");
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();