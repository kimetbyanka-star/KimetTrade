<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$newsObject = \Bitrix\Iblock\Elements\ElementNewsTable::getList([
    'select' => ['ID', 'XML_ID', 'NAME', 'TICKER.ELEMENT', 'CONTENT_PLATFORM.SECTION'],
    'filter' => [],
]);

while($news = $newsObject->fetchObject()) {

    $id = str_replace("rbk_", "", $news->getXmlId());
    $ticker = $news->getTicker()->getElementList()[0];
    $platform = $news->getContentPlatform()->getSection();

    $xmlId = \Kimet\Trade\Tasks\WWW\Rbk\RbkParserDetailTask::generateXmlId(
        $platform,
        $ticker,
        $id
    );

    $news->setXmlId($xmlId);
    $news->save();
}

?>