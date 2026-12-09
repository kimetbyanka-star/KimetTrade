<?php
/*
 * Класс для обработки задание для парсинга списка новостей РБК
 */
namespace Kimet\Trade\Tasks\WWW\Interfax;

use Kimet\Trade\Parsers\WWW\Rbk\RbkDetailParser;
use Kimet\Trade\Tasks\BaseTask;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Kimet\Trade\Application;

class InterfaxParserListTask extends BaseTask
{
    static protected $type = "news.list";

    public  function execute(): bool
    {
        $app = Application::getInstance();

        $tickerCode = $this->getParam('ticker');

        $tickerObject = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'INTERFAX_COMPANY_ID'],
            'filter' => ['=ACTIVE' => 'Y', 'CODE' => $tickerCode],
        ])->fetchObject();

        $urlJson = 'https://www.e-disclosure.ru/api/events/page?companyId='.$tickerObject->getInterfaxCompanyId()->getValue().'&year='.date("Y");
        //var_dump($urlJson);
        $content = $this->fetch($urlJson);
        //var_dump($content); exit;

        if($parserClass) {

            $parser = new $parserClass($urlJson);
            $returnData = $parser->execute();

            /*fwrite(STDOUT, "\n".print_r($returnData, true)."\n\n");*/

            if($returnData && isset($returnData["items"])) {

                foreach($returnData["items"] as $item) {

                    $item["ticker"] = $ticker;
                    $item["tags"] = $tags;
                    $item["platform"] = $platform;
                    $item["parser"] = RbkDetailParser::class;

                    $type = 'detail';
                    $data = [
                        'command' => \Kimet\Trade\Tasks\WWW\Rbk\RbkParserDetailTask::class,
                        'params' => $item
                    ];

                    $this->queueTask(Application::getQueuesBrokerExchange('news'), $type, $data, false, false);
                }

            } else {

                $app->getLogger()->warning("Empty RBK list news", [
                    'url' => $url,
                    'platform' => $platform,
                    'parserClass' => $parserClass,
                    'ticker' => $ticker,
                    'tags' => $tags,
                    'urlJson' => $urlJson,
                    'response' => $returnData
                ]);
            }
        }

        return true;
    }

    protected function fetch(string $url): string
    {
        $options = [
            'http' => [
                'header' => "User-Agent: Mozilla/5.0\r\n"
            ]
        ];
        $context = stream_context_create($options);
        $content = file_get_contents($url, false, $context);

        return $content;
    }
}