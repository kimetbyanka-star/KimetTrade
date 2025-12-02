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
        $existError = $log::getList([
            'select' => ['ID'],
            'filter' => [
                '=UF_LEVEL' => [
                    \Kimet\Trade\Monolog\Formatter\BitrixHlblFormatter::toBitrixLevel(Logger::ERROR),
                    \Kimet\Trade\Monolog\Formatter\BitrixHlblFormatter::toBitrixLevel(Logger::CRITICAL)
                ],
                '>UF_DATETIME' => $startDatetime
            ],
            'limit' => 1
        ])->fetchObject();

        if($existError) {

            $this->sendMessageInBotManagers(
                'Обнаружена ошибка в работе сайта. Пожалуйста, проверьте лог ошибок в административной панели.'
            );
        }

        return true;
    }
}