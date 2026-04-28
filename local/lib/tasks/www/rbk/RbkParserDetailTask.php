<?php

namespace Kimet\Trade\Tasks\WWW\Rbk;

use Kimet\Trade\Application;
use Kimet\Trade\Tasks\BaseTask;
use Bitrix\Iblock\ORM\PropertyValue;

class RbkParserDetailTask extends BaseTask
{
    static protected $type = "news.detail";

    public static function generateXmlId($platform, $ticker, $id) {

        return mb_strtolower($platform->getCode()).'_'.mb_strtolower($ticker->getCode()).'_'.$id;
    }

    public  function execute(): bool
    {
        $app = Application::getInstance();

        $type = $this->getParam('type');
        $url = $this->getParam('fronturl');
        $platform = $this->getParam('platform');
        $parserClass = $this->getParam('parser');
        $ticker = $this->getParam('ticker');
        $tags = $this->getParam('tags');

        $tickerObject = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y', '=CODE' => $ticker],
        ])->fetchObject();

        $platformObject = \Kimet\Trade\Entities\Content\ContentPlatformsSectionTable::getList([
            'select' => ['ID', 'CODE', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y', '=CODE' => $platform],
        ])->fetchObject();

        $xmlId = self::generateXmlId($platformObject, $tickerObject, $this->getParam('id'));
        $existNewsObject = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
            'select' => ['ID'],
            'filter' => ['=XML_ID' => $xmlId],
        ])->fetchObject();

        if($parserClass) {

            if (!$existNewsObject) {

                if($type == "uploaded_video") $returnData = ["content" => ""];
                else {

                    //fwrite(STDOUT, "\n".$url."\n\n");

                    $parser = new $parserClass($url);
                    $returnData = $parser->execute();
                }

                if($returnData && isset($returnData["content"])) {

                    $news = new \Bitrix\Iblock\Elements\EO_ElementNews;
                    $news->setName($this->getParam('title'));
                    $news->setXmlId($xmlId);

                    $datetime = \Bitrix\Main\Type\DateTime::createFromTimestamp($this->getParam("publish_date_t"));
                    $news->setActiveFrom($datetime);

                    $picture = $this->getParam('picture');
                    if ($picture) {

                        $pictureData = \CFile::MakeFileArray($picture);
                        $fId = \CFile::SaveFile($pictureData, "main");
                        $news->setDetailPicture($fId);
                    }

                    $news->setDetailText($returnData["content"]);
                    $news->setDetailTextType("html");
                    $news->setUrl($url);
                    $news->setContentPlatform($platformObject->getId());

                    if ($news->save()) {

                        $news->addToTicker($tickerObject->getId());
                        $news->save();
                    }

                } else {

                    $app->getLogger()->error("Empty RBK detail news", [
                        'url' => $url,
                        'platform' => $platform,
                        'parserClass' => $parserClass,
                        'ticker' => $ticker,
                        'tags' => $tags,
                        'response' => $returnData
                    ]);
                }
            }

        } else {

            $existNewsObject->addToTicker($tickerObject->getId());
            $existNewsObject->save();
        }

        return true;
    }
}