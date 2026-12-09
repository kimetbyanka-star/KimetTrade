<?php

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
$iblockId = Application::getEnvConfigParam("content.iblocks.marketReviews");

$startDate = new \Bitrix\Main\Type\DateTime();
$startDate->setTime(0, 0, 0);

for ($i = 1; $i < 11; $i ++) {


    $startDate->add("-1 days");
    $finishDate = clone $startDate;
    $finishDate->setTime(23, 59, 59);

    $codeNews = 'day_news_'.$startDate->format('Ymd');

    $newsObject = \Bitrix\Iblock\Elements\ElementMarketReviewsTable::getList([
        'select' => ['ID'],
        'filter' => [
            'CODE' => $codeNews,
        ],
        'limit' => 1
    ])->fetchObject();

    if(!$newsObject) {

        $routerObject = \Bitrix\Iblock\Elements\ElementAIChatsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'TOKEN', 'CLASS', 'SORT'],
            'filter' => ['ACTIVE' => 'Y'],
            'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
            'limit' => 1
        ])->fetchObject();

        if($routerObject) {

            $class = $routerObject->getClass()->getValue();
            $openRouter = new $class($routerObject);

            $news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
                [
                    'filter' => [
                        '=ACTIVE' => 'Y',
                        'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                        '>=ACTIVE_FROM' => $startDate,
                        '<=ACTIVE_FROM' => $finishDate
                    ],
                    'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
                    'order' => ['ACTIVE_FROM' => 'DESC']
                ]
            )->fetchCollection();

            $requestMessage = "Ниже список новостей за день.\n\n";
            foreach ($news as $itemNews) {

                $requestMessage .= "Заголовок: " . $itemNews->getName() . "\n";
                $requestMessage .= "Ссылка: " . $itemNews->getUrl()->getValue() . "\n";
                $requestMessage .= "Краткий обзор: " . strip_tags($itemNews->getPreviewText()) . "\n";
            }

            $requestMessage .= "В первой строке подбери цепляюший заголовок без разметки.\n";
            $requestMessage .= "В второй строке подбери ключевые слова для SEO без разметки.\n";
            $requestMessage .= "В третьей строке напиши мета-описание не более 70 слов без разметки.\n";
            $requestMessage .= "Далее краткий обзор нововстей за день, в обзоре используй html разметку подзаголовков и абзацев, не надо писать впереди фразу \"Краткий обзор новостей за день:\". Все тексты только с использованием русских слов.";

            $messages = [
                [
                    'role' => 'user',
                    'content' => $requestMessage
                ]
            ];

            $openRouter->setProxy("127.0.0.1:9050");
            $response = $openRouter->chat($messages, false);

            if ($response->choices) {

                foreach ($response->choices as $choice) {

                    if ($choice->message && $choice->message->content) {

                        $content = trim($choice->message->content);
                        $reasoning = trim($choice->message->reasoning);

                        $lineCount = 0;
                        $contentLines = explode("\n", $content);

                        $title = trim($contentLines[0]);
                        $keywords = trim($contentLines[1]);
                        $previewText = trim($contentLines[2]);
                        $detailText = implode("", array_slice($contentLines, 3));

                        $newsObject = \Bitrix\Iblock\Elements\ElementMarketReviewsTable::createObject();
                        $newsObject->setName($title);
                        $newsObject->setCode($codeNews);

                        $activeFrom = clone $startDate;
                        $activeFrom->add("1 days");
                        $newsObject->setActiveFrom($activeFrom);

                        $newsObject->setPreviewText($previewText);
                        $newsObject->setDetailText($detailText);
                        $newsObject->setDetailTextType('html');
                        $newsObject->setIblockSectionId(5210);
                        $newsObject->setInSections(true);

                        $newsObject->setDateFromAnalyze($startDate->format("Y-m-d"));
                        $newsObject->setDateToAnalyze($startDate->format("Y-m-d"));

                        $result = $newsObject->save();

                        if($result->isSuccess()) {

                            $ipropTemplates = new \Bitrix\Iblock\InheritedProperty\ElementTemplates($iblockId, $newsObject->getId());
                            $ipropTemplates->set([
                                "ELEMENT_META_KEYWORDS" => $keywords,
                                "ELEMENT_META_DESCRIPTION" => $previewText
                            ]);
                            $element = new \CIBlockElement;
                            $element->Update($newsObject->getId(), []);
                        }

                        echo $newsObject->getId();
                    }
                }

            } else {

                $openRouter->getRouterObject()->setSort($openRouter->getRouterObject()->getSort() + 1);
                $openRouter->getRouterObject()->save();
            }

        }

        break;
    }
}