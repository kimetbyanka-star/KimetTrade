<?php

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID', 'XML_ID', 'DEVELOPER.ELEMENT', 'SHORT_ADDR', 'AVG_PRICE', 'DATE_READY', 'ELEM_LIVING_CNT', 'LONGITUDE', 'LATITUDE', 'SQUARE_LIVING'],
    'filter' => [
        'STATUS.VALUE' => 2056
    ],
    'runtime' => [
        'RAND' => [
            'data_type' => 'float',
            'expression' => ['RAND()']
        ]
    ],
    'order' => ['AI_RATE_DATE.VALUE' => 'ASC', 'RAND' => 'ASC'],
    'limit' => 1
])->fetchObject();

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
$city = $entity::getList([
    "select" => ["*", "UF_URL"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "ID" => $realtyObject->getIblockSectionId()
    ],
    'order' => ['NAME' => 'ASC']
])->fetchObject();

$objectUrl = "https://mercadoor.ru".$city->getUfUrl()."object/".$realtyObject->getCode()."/";

$routerObject = \Bitrix\Iblock\Elements\ElementAIChatsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'TOKEN', 'CLASS', 'SORT'],
    /*'runtime' => [
        new ExpressionField('RAND', 'RAND()')
    ],*/
    'filter' => ['ACTIVE' => 'Y'],
    'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
    'limit' => 1
])->fetchObject();

if($routerObject) {

    $class = $routerObject->getClass()->getValue();
    $openRouter = new $class($routerObject);

    $dateReady = new \Bitrix\Main\Type\DateTime($realtyObject->getDateReady()->getValue(), "Y-m-d");

    $messages = [
        [
            'role' => 'user',
            'content' => "Адекватная стоимость квадратного метра для объекта\n".
                "Название объекта: ".$realtyObject->getName()."\n".
                "Адрес объекта: ".$realtyObject->getShortAddr()->getValue()."\n".
                ($realtyObject->getDateReady()->getValue() ? "Ожидаемая готовность: ".$dateReady->format("d.m.Y")."\n" : "").
                ($realtyObject->getElemLivingCnt()->getValue() ? "Квартир в доме: ".$realtyObject->getElemLivingCnt()->getValue()."\n" : "").
                ($realtyObject->getSquareLiving()->getValue() ? "Общая площадь: ".$realtyObject->getSquareLiving()->getValue()." кв.м.\n" : "").
                "Координаты: Longitude - ".$realtyObject->getLongitude()->getValue().", Latitude - ".$realtyObject->getLatitude()->getValue()."\n".
                "Застройщик: ".$realtyObject->getDeveloper()->getElement()->getName()."\n".
                "Ссылка на объект: ".$objectUrl."\n".
                "В первой строке выведи только цифру, которая является минимальной оценкой стоимости квадратного метра в рублях.\n".
                "Во второй строке выведи только цифру, которая является максимальной оценкой стоимости квадратного метра в рублях.\n".
                "Далее кратко без упоминания текущей цены комментарий и аргументы к оценке по-русски, без использования английских слов."
        ]
    ];

    $openRouter->setProxy("127.0.0.1:9050");
    $response = $openRouter->chat($messages, false);

    if($response->choices) {

        foreach ($response->choices as $choice) {

            if ($choice->message && $choice->message->content) {

                $content = trim($choice->message->content);
                $reasoning = trim($choice->message->reasoning);

                $contentLines = explode("\n", $content);

                $minPrice = intval($contentLines[0]);
                $maxPrice = intval($contentLines[1]);

                $rateDescription = trim(implode(" ", array_slice($contentLines, 2)));

                $realtyObject->setAiRateMin($minPrice);
                $realtyObject->setAiRateMax($maxPrice);
                $realtyObject->setAiRateDescription($rateDescription);
                $realtyObject->setAiRateDate((new \Bitrix\Main\Type\DateTime())->format("Y-m-d"));
                $realtyObject->save();

                echo $realtyObject->getId();
            }
        }
    } else {

        $openRouter->getRouterObject()->setSort($openRouter->getRouterObject()->getSort() + 1);
        $openRouter->getRouterObject()->save();
    }
}

?>