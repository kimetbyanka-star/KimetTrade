<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

\Kimet\Trade\Indicators\CoreIndicator::getInstance("iif");

/*$lifeDays = 90;
$halfLifeDays = 7;

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y'],
    'order' => ['ID' => 'ASC']
])->fetchCollection();

foreach ($tickers as $ticker) {

    echo $ticker->getId() . ' - ' . $ticker->getName() . "<br />";

    $indicatorVariant = new \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants();
    $indicatorVariant->setName($ticker->getShortname()->getValue());
    $indicatorVariant->setCode('iif_' . mb_strtolower($ticker->getCode()) . '_'.$lifeDays.'ld_'.$halfLifeDays.'hld');
    $indicatorVariant->setActive('Y');
    $indicatorVariant->setIblockSectionId(3);
    $indicatorVariant->setIndicator(790);
    $indicatorVariant->setTicker($ticker->getId());
    $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(90, 'LIFE_DAYS'));
    $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(7, 'HALF_LIFE_DAYS'));
    $indicatorVariant->setUpdatePeriod(24);
    $indicatorVariant->setUpdatedDatetime(new \Bitrix\Main\Type\DateTime());
    $indicatorVariant->save();
}*/

?>