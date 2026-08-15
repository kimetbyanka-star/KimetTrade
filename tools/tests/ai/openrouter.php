<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
use CloudDark\OpenRouter\OpenRouter;

$token = Application::getEnvConfigParam("ai.openrouter.key");
$model = "nvidia/nemotron-3-super-120b-a12b:free"; //Application::getEnvConfigParam("ai.openrouter.model");

$openRouter = new OpenRouter(
    $token,
    $model
);

$rsNews = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
    'select' => ['ID', 'XML_ID', 'NAME', 'DETAIL_TEXT', 'NEED_ESTIMATION', 'URL', 'TICKER.ELEMENT'],
    'filter' => [
        'ACTIVE' => 'Y',
        'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
        'ID' => 83730
    ]
]);

while ($news = $rsNews->fetchObject()) {

    foreach ($news->getTicker() as $ticker) {

        echo "[".$ticker->getElement()->getName()."] ".$news->getId()." ".$news->getName()." ".$news->getUrl()->getValue()."<br />";

        $messages = [
            [
                'role' => 'user',
                'content' => "Оцени влияние новости ".$news->getUrl()->getValue()." на цену акции ".$ticker->getElement()->getName()." по шкале от -10 до +10. Выведи значение на первой строке. Просто цифру.\n".
                    "Если новость негативная, то оценка должна быть отрицательной, если позитивная - положительной. Если новость нейтральная, то оценка должна быть 0.\n".
                    "Также оцени силу влияния новости на цену акции от 1 до 10, где 1 - минимальное влияние, 10 - максимальное влияние. Выведи значение на второй строке. Просто цифру.\n".
                    "Определи тезисно положительные или отрицательный аспекты новости. Ответ сформируй с HTML разметкой.\n".
                    "Если новость не открывается по ссылке, то привожу текст новости ниже:\n\n".
                    strip_tags($news->getDetailText())
            ]
        ];

        print_r($messages);
        $response = json_decode($openRouter->chat($messages, false));
        print_r($response);

        exit;
    }
}

?>