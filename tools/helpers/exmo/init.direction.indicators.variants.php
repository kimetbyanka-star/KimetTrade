<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PERIODS.ITEM'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9],
    'order' => ['ID' => 'ASC']
]);

$arTickers = [];
while($ticker = $tickers->fetchObject()) {

    $periods = $ticker->getPeriods()->getItemList();
    foreach($periods as $period) {

        $code = \Kimet\Trade\Indicators\Exmo\Direction::generateCode($ticker->getCode(), $period->getXmlId(), 15);
        $timeRefresh = \Kimet\Trade\Indicators\Exmo\Direction::getTimeRefresh($period->getXmlId());

        $variantExist = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(['select' => ['ID'], 'filter' => ['CODE' => $code]])->fetchObject();
        if(!$variantExist) {

            echo $code . "<br />";
            $indicatorVariant = new \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants();
            $indicatorVariant->setName("Dir. ".$ticker->getName().", ".$period->getXmlId());
            $indicatorVariant->setCode($code);
            $indicatorVariant->setActive('Y');
            $indicatorVariant->setIblockSectionId(3144);
            $indicatorVariant->setInSections(true);
            $indicatorVariant->setIndicator(83508);
            $indicatorVariant->setTicker($ticker->getId());
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue($period->getXmlId(), 'PERIOD'));
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(15, 'CANDLES'));
            $indicatorVariant->setUpdatePeriod($timeRefresh[0]);
            $indicatorVariant->setUpdatePeriodMinutes($timeRefresh[1]);
            $indicatorVariant->setUpdatedDatatime(new \Bitrix\Main\Type\DateTime());
            $indicatorVariant->setButtonTitle("Направление");
            $result = $indicatorVariant->save();
            $errors = $result->getErrors();
        }

    }
}
