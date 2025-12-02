<?php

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
        $url = $this->getParam('url');
        $platform = $this->getParam('platform');
        $parserClass = $this->getParam('parser');
        $ticker = $this->getParam('ticker');
        $tags = $this->getParam('tags');

        $urlJson = 'https://www.rbc.ru/search/ajax/?project=rbcnews&tag='.$tags.'&page=0';

        if($parserClass) {

            $parser = new $parserClass($urlJson);
            $returnData = $parser->execute();

            if($returnData) {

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
            }
        }

        return true;
    }
}