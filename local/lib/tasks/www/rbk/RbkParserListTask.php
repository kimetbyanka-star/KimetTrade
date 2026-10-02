<?php
/*
 * Класс для обработки задание для парсинга списка новостей РБК
 */
namespace Kimet\Trade\Tasks\WWW\Rbk;

use Kimet\Trade\Parsers\WWW\Rbk\RbkDetailParser;
use Kimet\Trade\Tasks\BaseTask;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Kimet\Trade\Application;

class RbkParserListTask extends BaseTask
{
    static protected $type = "news.list";

    public  function execute(): bool
    {
        $app = Application::getInstance();

        $url = $this->getParam('url');
        $platform = $this->getParam('platform');
        $parserClass = $this->getParam('parser');
        $ticker = $this->getParam('ticker');
        $tags = $this->getParam('tags');

        //$urlJson = 'https://www.rbc.ru/search/ajax/?project=rbcnews&tag='.$tags.'&page=0';
        $urlJson = 'https://www.rbc.ru/search/ajax/?query='.$tags.'&page=0';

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
}