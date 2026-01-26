<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$connector = new \Kimet\Trade\Connectors\ExmoHttpConnector();


$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9],
    'order' => ['ID' => 'ASC']
]);

$arTickers = [];
while($ticker = $tickers->fetchObject()) {

    $arTickers[$ticker->getCode()] = $ticker;
}


$pairs = $connector->getPairs();
foreach($pairs as $pair) {

    if(!array_key_exists($pair->getCode(), $arTickers)) {

        $ticker = new \Bitrix\Iblock\Elements\EO_ElementTickers();
        $ticker->setName($pair->getCode());
        $ticker->setCode($pair->getCode());
        $ticker->setActive('Y');
        $ticker->setIblockSectionId(9);

        $ticker->save();
    }
}
