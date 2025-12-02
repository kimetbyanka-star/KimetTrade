<?php

namespace Kimet\Trade\Tasks\Estimations;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;
use Bitrix\Main\UserTable;
use Bitrix\Main\UserGroupTable;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;

class EstimationInitTask extends BaseTask
{
    protected function initSettings() {

        $this->queueTask = Application::getQueuesBrokerExchange('news');
        $this->typeTask = 'estimation.question';
    }

    public  function execute(): bool
    {
        /*
         * Проверяем, есть ли необработанные новости за 30 минут:
         *  1. Если есть, то ничего не делаем.
         *  2. Если нет, то проверяем есть ли вообще необработанные новости:
         *    2.1. Если есть, то реинициализуем вопрос с новой датой, старый закрываем с ошибкой
         *    2.2. Если нет, то создаем новый вопрос
         */
        if(!$this->existUnprocessedTasks('-30 minutes')) {

            if($this->existUnprocessedTasks()) {

                $task = $this->getLastUnprocessedTask();
                $newTask = $this->reinitTask($task);

                if($newTask) {

                    $newObject = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
                        'select' => ['ID', 'XML_ID', 'NAME', 'URL'],
                        'filter' => ['ID' => $task->getUfEntityId()],
                    ])->fetchObject();
                    $tickerObject = \Bitrix\Iblock\Elements\ElementTickersTable::getById($task->getUfParam_0())->fetchObject();

                    $this->sendMessageInBotYN2Managers(
                        "Внимание! Повторно! \n".$tickerObject->getName() . "\n" . $newObject->getName() . "\n" . $newObject->getUrl()->getValue() . "\n\nУчаствует ли новость в оценке?",
                        $newTask
                    );
                }

            } else {

                $rsNews = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
                    'select' => ['ID', 'XML_ID', 'NAME', 'NEED_ESTIMATION', 'URL', 'TICKER.ELEMENT'],
                    'filter' => [
                        'ACTIVE' => 'Y',
                        'NEED_ESTIMATION.VALUE' => false
                    ],
                    'order' => ['ID' => 'ASC']
                ]);

                while ($newObject = $rsNews->fetchObject()) {

                    foreach ($newObject->getTicker() as $ticker) {

                        $tickerId = $ticker->getElement()->getId();
                        $tickerName = $ticker->getElement()->getName();

                        $existNewsQuestion = $this->getTask($newObject->getId(), [$tickerId]);

                        if (!$existNewsQuestion) {

                            $taskResult = $this->newTask($newObject->getId(), [$tickerId]);

                            if ($taskResult) {

                                $this->sendMessageInBotYN2Managers(
                                    $tickerName . "\n" . $newObject->getName() . "\n" . $newObject->getUrl()->getValue() . "\n\nУчаствует ли новость в оценке?",
                                    $taskResult
                                );
                            }

                            return true;
                        }
                    }
                }
            }
        }

        return true;
    }
}