<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PERIODS.ITEM'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 4],
    'order' => ['ID' => 'ASC']
]);

$arTickers = [];
while($ticker = $tickers->fetchObject()) {

    $periods = $ticker->getPeriods()->getItemList();
    foreach($periods as $period) {

        $code = \Kimet\Trade\Indicators\Moex\Direction::generateCode($ticker->getCode(), $period->getXmlId(), 15);
        $timeRefresh = \Kimet\Trade\Indicators\Moex\Direction::getTimeRefresh($period->getXmlId());

        $variantExist = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(['select' => ['ID', 'UPDATED_DATETIME'], 'filter' => ['CODE' => $code]])->fetchObject();
        if(!$variantExist) {

            echo $code . "<br />";
            $indicatorVariant = new \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants();
            $indicatorVariant->setName("Dir. ".$ticker->getName().", ".$period->getXmlId());
            $indicatorVariant->setCode($code);
            $indicatorVariant->setActive('Y');
            $indicatorVariant->setIblockSectionId(3142);
            $indicatorVariant->setInSections(true);
            $indicatorVariant->setIndicator(82954);
            $indicatorVariant->setTicker($ticker->getId());
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue($period->getXmlId(), 'PERIOD'));
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(15, 'CANDLES'));
            $indicatorVariant->setUpdatePeriod($timeRefresh[0]);
            $indicatorVariant->setUpdatePeriodMinutes($timeRefresh[1]);
            $indicatorVariant->setUpdatedDatetime(new \Bitrix\Main\Type\DateTime());
            $result = $indicatorVariant->save();
            $errors = $result->getErrors();
        }

    }
}
