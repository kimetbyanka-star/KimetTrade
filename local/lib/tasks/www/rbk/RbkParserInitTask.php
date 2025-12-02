<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\WWW\Rbk;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;

class RbkParserInitTask extends BaseTask
{
    static protected $type = "news.init";

    public  function execute(): bool
    {
        $parserClasses = [];
        $parsers = \Bitrix\Iblock\Elements\ElementParsersTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y'],
            'order' => ['SORT' => 'ASC']
        ])->fetchCollection();
        foreach ($parsers as $parser) {
            $parserClasses[$parser->getId()] = $parser->getCode();
        }

        $parserTickers = [];
        $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y'],
            'order' => ['SORT' => 'ASC']
        ])->fetchCollection();
        foreach ($tickers as $ticker) {
            $parserTickers[$ticker->getId()] = $ticker->getCode();
        }

        $contentPlatforms = \Kimet\Trade\Entities\Content\ContentPlatformsSectionTable::getList([
            'select' => ['*', 'UF_*', 'PAGES', 'PAGES.URL', 'PAGES.PARSER', 'PAGES.URL_TAGS', 'PAGES.TICKER'],
            'filter' => ['=ACTIVE' => 'Y'],
            'order' => ['SORT' => 'ASC']
        ])->fetchCollection();
        foreach ($contentPlatforms as $contentPlatform) {

            $pages = $contentPlatform->getPages();
            foreach($pages as $page) {

                if($page->getActive()) {

                    $listTags = explode(',', $page->getUrlTags()->getValue());
                    foreach ($listTags as $tags) {

                        $type = 'list';
                        $data = [
                            'command' => \Kimet\Trade\Tasks\WWW\Rbk\RbkParserListTask::class,
                            'params' => [
                                'platform' => $contentPlatform->getCode(),
                                'url' => $page->getUrl()->getValue(),
                                'parser' => $parserClasses[$page->getParser()->getValue()],
                                'tags' => $tags,
                                'ticker' => $parserTickers[$page->getTicker()->getValue()],
                            ]
                        ];

                        $this->queueTask(Application::getQueuesBrokerExchange('news'), $type, $data, false, false);
                    }
                }
            }
        }

        return true;
    }
}