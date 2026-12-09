<?php

namespace Kimet\Trade\Tasks\Estimations;

use Bitrix\Main\Entity\ExpressionField;
use Kimet\Trade\Parsers\WWW\Rbk\RbkDetailParser;
use Kimet\Trade\Tasks\BaseTask;
use \Kimet\Trade\Application;
use CloudDark\OpenRouter\OpenRouter;

class EstimationRateTask extends BaseTask
{

    static protected $aiEstimationNewsHlblockId = 7;

    static public function getAIEstimationNewsEntityClass()
    {

        return \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("AIEstimationNews");
    }
    protected function getNews()
    {
        $rsNews = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
            'select' => ['ID', 'IBLOCK_ID', 'XML_ID', 'NAME', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'NEED_ESTIMATION', 'CNT_ESTIMATIONS_' => 'CNT_ESTIMATIONS', 'URL', 'TICKER.ELEMENT'],
            'filter' => [
                'ACTIVE' => 'Y',
                'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                [
                    'LOGIC' => 'OR',
                    'CNT_ESTIMATIONS_VALUE' => false,
                    '<CNT_ESTIMATIONS_VALUE' => 3
                ]
            ],
            'order' => [
                'CNT_ESTIMATIONS_VALUE' => 'ASC',
                'ACTIVE_FROM' => 'DESC'
            ],
            'limit' => 1
        ]);

        return $rsNews->fetchObject();
    }

    protected function getAIChatForNews($news, $ticker) {

        $routerObject = \Bitrix\Iblock\Elements\ElementAIChatsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'TOKEN', 'CLASS', 'SORT'],
            /*'runtime' => [
                new ExpressionField('RAND', 'RAND()')
            ],*/
            'filter' => ['ACTIVE' => 'Y'/*, 'ID' => 1715028*/],
            'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
            'limit' => 1
        ])->fetchObject();

        if($routerObject) {

            //var_dump($routerObject->getId());

            $class = $routerObject->getClass()->getValue();
            $openRouter = new $class($routerObject);

            return $openRouter;
        }

        return null;
    }

    public function execute(): bool
    {
        $app = Application::getInstance();
        $estimationEntityClass = self::getAIEstimationNewsEntityClass();

        if($news = $this->getNews()) {

            foreach ($news->getTicker() as $ticker) {

                $chat = $this->getAIChatForNews($news, $ticker);
                $messages = [
                    [
                        'role' => 'user',
                        'content' => "Оцени влияние новости ".$news->getUrl()->getValue()." на цену акции ".$ticker->getElement()->getName()." по шкале от -10 до +10. Выведи значение на первой строке. Просто цифру.\n".
                            "Если новость негативная, то оценка должна быть отрицательной, если позитивная - положительной. Если новость нейтральная, то оценка должна быть 0.\n".
                            "Также оцени силу влияния новости на цену акции от 1 до 10, где 1 - минимальное влияние, 10 - максимальное влияние. Выведи значение на второй строке. Просто цифру.\n".
                            "Определи тезисно положительные или отрицательный аспекты новости без обоснования оценки. Ответ сформируй с HTML разметкой.\n".
                            "Если новость не открывается по ссылке, то привожу текст новости ниже:\n\n".
                            strip_tags($news->getDetailText())
                    ]
                ];

                $chat->setProxy("127.0.0.1:9050");
                $response = $chat->chat($messages, false);

                if($response->choices) {

                    foreach($response->choices as $choice) {

                        if($choice->message && $choice->message->content) {

                            $content = trim($choice->message->content);
                            $reasoning = trim($choice->message->reasoning);

                            $contentLines = explode("\n", $content);

                            $rate = trim($contentLines[0]);
                            $ratePower = trim($contentLines[1]);
                            $contentHtml = trim(implode("\n", array_slice($contentLines, 2)));

                            if(is_numeric($rate) && is_numeric($ratePower)) {

                                $estimationEntityClass::add([
                                    'UF_AI_CHAT' => $chat->getId(),
                                    'UF_NEWS' => $news->getId(),
                                    'UF_TICKER' => $ticker->getElement()->getId(),
                                    'UF_RATE' => $rate,
                                    'UF_RATE_POWER' => $ratePower,
                                    'UF_CONTENT' => $contentHtml,
                                    'UF_REASONING' => $reasoning,
                                    'UF_DATETIME' => new \Bitrix\Main\Type\DateTime(),
                                ]);

                                if (empty($news->getPreviewText())) {

                                    $news->setPreviewText($contentHtml);
                                    $news->setPreviewTextType("html");
                                }

                                $news->setCntEstimations($news->getCntEstimations()->getValue() + 1);

                                $propertyEstimated = \Bitrix\Iblock\PropertyTable::getList(array(
                                    'filter' => array('IBLOCK_ID' => $news->getIblockId(), 'CODE' => 'ESTIMATED'),
                                    'select' => array('ID', 'CODE'),
                                ))->fetchObject();

                                if ($propertyEstimated) {

                                    $enumY = \Bitrix\Iblock\PropertyEnumerationTable::getList(array(
                                        'filter' => array('PROPERTY_ID' => $propertyEstimated->getId(), 'XML_ID' => 'Y'),
                                    ))->fetch();

                                    $news->setEstimated($enumY["ID"]);
                                }

                                $news->save();
                                $this->createTickerRateTask($ticker->getElement()->getId());
                            }
                        }
                    }

                } else {

                    //var_dump($response);

                    $chat->getRouterObject()->setSort($chat->getRouterObject()->getSort() + 1);
                    $chat->getRouterObject()->save();

                    $app->getLogger()->error($response->error->message, [
                        'chatId' => $chat->getId(),
                        'code' => $response->error->code ?? '',
                        'userId' => $response->error->user_id ?? '',
                        'newsId' => $news->getId(),
                        'tickerId' => $ticker->getElement()->getId(),
                    ]);
                }
            }
        }

        return true;
    }

    protected function createTickerRateTask(int $tickerId): void
    {
        $type = 'execute';

        $variant = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
            [
                'filter' => ['ACTIVE' => 'Y', '=IBLOCK_SECTION_ID' => 3, 'TICKER.ELEMENT.ID' => $tickerId],
                'select' => ['ID', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS']
            ]
        )->fetchObject();

        if($variant) {

            $data = [
                'command' => \Kimet\Trade\Tasks\Indicators\ExecuteTask::class,
                'params' => [
                    'indicator' => 'iif',
                    'variant' => $variant->getId()
                ]
            ];

            $this->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, true);
        }
    }
}