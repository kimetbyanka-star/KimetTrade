<?php

namespace Kimet\Trade\Bots\Max\Callbacks\News;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;
use Kimet\Trade\Bots\Max\Callbacks\Callback;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/bots/max/callbacks/Callback.php";

class EstimationCallback extends Callback {

    public function __construct(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request)
    {
        parent::__construct($bot, $request);

        $this->template = "estimation\.question\:{TASKID}\:{YN}";
        $this->paramTypes = ['TASKID' => 'int', 'YN' => 'bool'];

    }

    public function access(): bool {

        if(\Kimet\Trade\Bots\Max\Helpers\Bot::initCallbackChat($this->getRequest()))
            return \Kimet\Trade\Bots\Max\Helpers\Bot::isManagerChat();

        return false;
    }

    protected function call(): void
    {
        $taskID = $this->getParam("TASKID");
        $yn = $this->getParam("YN");

        $tasksEntityClass = \Kimet\Trade\Tasks\BaseTask::getTasksEntityClass();
        $task = $tasksEntityClass::getById($taskID)->fetch();

        if($task) {

            if($task["UF_PROCESSED"] == true) {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Задача уже обработана',
                );

            } else {

                $news = \Bitrix\Iblock\Elements\ElementNewsTable::getById($task["UF_ENTITY_ID"])->fetchObject();

                $propertyNeedEstimation = \Bitrix\Iblock\PropertyTable::getList(array(
                    'filter' => array('IBLOCK_ID' => $news->getIblockId(), 'CODE' => 'NEED_ESTIMATION'),
                    'select' => array('ID','CODE'),
                ))->fetchObject();

                if($yn == true) {

                    $enumY = \Bitrix\Iblock\PropertyEnumerationTable::getList(array(
                        'filter' => array('PROPERTY_ID' => $propertyNeedEstimation->getId(), 'XML_ID' => 'Y'),
                    ))->fetch();
                    $news->setNeedEstimation($enumY["ID"]);

                } else {

                    $enumN = \Bitrix\Iblock\PropertyEnumerationTable::getList(array(
                        'filter' => array('PROPERTY_ID' => $propertyNeedEstimation->getId(), 'XML_ID' => 'N'),
                    ))->fetch();
                    $news->setNeedEstimation($enumN["ID"]);
                }

                $news->save();

                $tasksEntityClass::update($task["ID"], [
                    "UF_PROCESSED" => true,
                    "UF_DATETIME_PROCESSED" => new \Bitrix\Main\Type\DateTime()
                ]);

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Спасибо!'
                );
            }

        } else {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: 'Задача не найдена',
            );
        }
    }
}