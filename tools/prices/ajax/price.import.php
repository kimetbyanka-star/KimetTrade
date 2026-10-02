<?php

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$id = intval($_REQUEST["id"]);
$app = Application::getInstance();

$permission = \Kimet\Trade\Permissions::get("pricesImport", ["id" => $id]);
$response = \Kimet\Trade\Data\System\Response::fromArray([
    "data" => [],
    "message" => ""
]);

if($permission->access()) {

    $productObject = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'URL', 'PRICE', 'PRICE_TOTAL', 'QUANTITY', 'UNIT.ITEM', 'MULTIPLICITY', 'PARSER.ELEMENT', 'DATE_UPDATED'],
        'filter' => [
            'ID' => $id,
        ],
        'limit' => 1
    ])->fetchObject();

    if($productObject) {

        $productUnit = $productObject->getUnit()->getItem()->getValue();

        $parserClass = $productObject->getParser()->getElement()->getCode();
        if($parserClass) {

            $parser = new $parserClass($productObject->getUrl()->getValue());
            $data = $parser->execute();
            var_dump($productObject->getUrl()->getValue());
            exit;
            if ($productUnit == "шт." && $productUnit != $data["unit"]) {

                $data["multiplicity"] = $productObject->getMultiplicity()->getValue();
                $data["unit"] = 'шт.';

            } else if ($data["multiplicity"] > 0 && $data["unit"] == 'л') {

                $data["multiplicity"] = 1000 * $data["multiplicity"];
                $data["unit"] = 'мл';

            } else if ($data["multiplicity"] > 0 && $data["unit"] == 'кг') {

                $data["multiplicity"] = 1000 * $data["multiplicity"];
                $data["unit"] = 'г';

            }

            if ($data["price"] > 0 && $data["multiplicity"] > 0 &&
                ($productObject->getPrice()->getValue() != $data["price"] || $productObject->getMultiplicity()->getValue() != $data["multiplicity"])) {

                if ($productUnit == $data["unit"]) {

                    $totalPrice = round(($productObject->getQuantity()->getValue() / $data["multiplicity"]) * $data["price"], 2);

                    \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::add([
                        'UF_PRODUCT' => $productObject->getId(),
                        'UF_PRICE' => $data["price"],
                        'UF_MULTIPLICITY' => $data["multiplicity"],
                        'UF_DATETIME' => new \Bitrix\Main\Type\DateTime()
                    ]);

                    $productObject->setPrice($data["price"]);
                    $productObject->setPriceTotal($totalPrice);
                    $productObject->setMultiplicity($data["multiplicity"]);
                    $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                    $productObject->save();
                }

                $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                $productObject->save();

            } else if ($data["price"] > 0 || $data["multiplicity"] > 0) {

                $productObject->setDateUpdated((new \Bitrix\Main\Type\DateTime())->format('Y-m-d'));
                $productObject->save();

            } else {

                $app->getLogger()->warning("Empty Magnit product data", [
                    'url' => $productObject->getUrl()->getValue(),
                    'parserClass' => $parserClass,
                    'response' => $data
                ]);
            }
        }

        $response->setSuccess(true);
        $response->setParam("message", "Данные обновлены");
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();