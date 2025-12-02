<?php

namespace Kimet\Trade\Bots\Telegram\Manager\News;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;

class EstimationCallback {

    public function __invoke(Nutgram $bot, $taskID, $yn): void
    {
        $tasksEntityClass = \Kimet\Trade\Tasks\BaseTask::getTasksEntityClass();
        $task = $tasksEntityClass::getById($taskID)->fetch();

        if($task) {

            if($task["UF_PROCESSED"] == true) {

                $bot->sendMessage(
                    text: 'Задача уже обработана',
                );

            } else {

                $news = \Bitrix\Iblock\Elements\ElementNewsTable::getById($task["UF_ENTITY_ID"])->fetchObject();

                $propertyNeedEstimation = \Bitrix\Iblock\PropertyTable::getList(array(
                    'filter' => array('IBLOCK_ID' => $news->getIblockId(), 'CODE' => 'NEED_ESTIMATION'),
                    'select' => array('ID','CODE'),
                ))->fetchObject();

                if($yn == "yes") {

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

                $bot->sendMessage(
                    text: 'Спасибо!'
                );
            }

        } else {

            $bot->sendMessage(
                text: 'Задача не найдена',
            );
        }
    }
}