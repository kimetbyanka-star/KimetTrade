<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\WWW\Interfax;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;

class InterfaxParserInitTask extends BaseTask
{
    static protected $type = "news.init";

    public  function execute(): bool
    {
        $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y', '!INTERFAX_COMPANY_ID' => false],
            'order' => ['SORT' => 'ASC']
        ])->fetchCollection();
        foreach ($tickers as $ticker) {

            $type = 'list';
            $data = [
                'command' => \Kimet\Trade\Tasks\WWW\Interfax\InterfaxParserListTask::class,
                'params' => [
                    'ticker' => $ticker->getId(),
                ]
            ];

            $this->queueTask(Application::getQueuesBrokerExchange('news'), $type, $data, false, false);
        }

        return true;
    }
}