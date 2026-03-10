<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
exit;
$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
    'order' => ['ID' => 'ASC']
])->fetchCollection();

foreach ($tickers as $ticker) {

    echo $ticker->getId() . ' - ' . $ticker->getName() . "<br />";
    $contentPlatform = \Bitrix\Iblock\Elements\ElementContentPlatformsTable::getList([
        'select' => ['ID', 'NAME'],
        'filter' => [
            'ACTIVE' => 'Y',
            'PARSER.ELEMENT.ID' => 10,
            'TICKER.ELEMENT.ID' => $ticker->getId()
        ],
        'order' => ['ID' => 'ASC']
    ])->fetchObject();

    if(!$contentPlatform) {

        $tags = mb_strtolower($ticker->getShortname()->getValue());

        $name = 'РБК.'.$ticker->getShortname()->getValue();
        $code = mb_strtolower('rbk.'.$ticker->getCode());

        $newContentPlatform = new \Bitrix\Iblock\Elements\EO_ElementContentPlatforms();
        $newContentPlatform->setName($name);
        $newContentPlatform->setCode($code);
        $newContentPlatform->setActive('Y');
        $newContentPlatform->setIblockSectionId(1);
        $newContentPlatform->setInSections(true);
        $newContentPlatform->setParser(10);
        $newContentPlatform->setTicker($ticker->getId());
        $newContentPlatform->setUrl('https://www.rbc.ru/tags/?tag='.urlencode($tags).'&project=rbcnews');
        $newContentPlatform->setUrlTags($tags);

        $newContentPlatform->save();
    }
}

?>