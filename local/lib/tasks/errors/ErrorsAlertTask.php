<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\Errors;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;
use Monolog\Logger;

class ErrorsAlertTask extends BaseTask
{
    static protected $type = "alert";

    public function execute(): bool
    {
        $startDatetime = new \Bitrix\Main\Type\DateTime();
        $startDatetime->add('-1 hour');

        $log = \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("Log");
        $errors = $log::getList([
            'select' => ['ID', 'UF_MESSAGE'],
            'filter' => [
                '=UF_LEVEL' => [
                    \Kimet\Trade\Monolog\Formatter\BitrixHlblFormatter::toBitrixLevel(Logger::ERROR),
                    \Kimet\Trade\Monolog\Formatter\BitrixHlblFormatter::toBitrixLevel(Logger::CRITICAL)
                ],
                '>UF_DATETIME' => $startDatetime
            ],
            'limit' => 1000
        ])->fetchCollection();

        $errorMessages = [];
        foreach($errors as $error) {

            $errorMessages[md5($error->getUfMessage())] = $error->getUfMessage();
        }

        if(count($errorMessages) > 0) {

            $this->sendMessageInMaxBotManagers(
                "Обнаружена ошибка в работе сайта. Пожалуйста, проверьте лог ошибок в административной панели:\n\n" .implode("\n", $errorMessages)
            );
        }

        return true;
    }
}