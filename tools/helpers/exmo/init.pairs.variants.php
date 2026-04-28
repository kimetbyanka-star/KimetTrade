<?php
exit;
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$connector = new \Kimet\Trade\Connectors\ExmoHttpConnector();

$sectionsByCode = [];
$sections = \Bitrix\Iblock\SectionTable::getList([
    'select' => ['ID', 'CODE', 'NAME'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_ID' => 10, 'IBLOCK_SECTION_ID' => [10, 11]],
    'order' => ['ID' => 'ASC']
]);

while($section = $sections->fetchObject()) {

    $sectionsByCode[$section->getCode()] = $section;
}

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'PERIODS.ITEM'],
    'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9],
    'order' => ['ID' => 'ASC']
]);

$arTickers = [];
while($ticker = $tickers->fetchObject()) {

    $periods = $ticker->getPeriods()->getItemList();
    foreach($periods as $period) {

        $codeSection = mb_strtolower('exmo_maximum_value_'.$period->getXmlId()."_15cc");
        if(!array_key_exists($codeSection, $sectionsByCode)) {

            $section = new \Bitrix\Iblock\EO_Section();
            $section->setIblockId(10);
            $section->setName('Период - '.$period->getXmlId().', CC = 15');
            $section->setCode($codeSection);
            $section->setActive('Y');
            $section->setIblockSectionId(10);
            $section->save();

            $sectionsByCode[$codeSection] = $section;
        }

        $code = \Kimet\Trade\Indicators\Exmo\MaximumValue::generateCode($ticker->getCode(), $period->getXmlId(), 15);
        $timeRefresh = \Kimet\Trade\Indicators\Exmo\MaximumValue::getTimeRefresh($period->getXmlId());

        $variantExist = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(['select' => ['ID'], 'filter' => ['CODE' => $code]])->fetchObject();
        if(!$variantExist) {

            echo $code . "<br />";
            $indicatorVariant = new \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants();
            $indicatorVariant->setName($ticker->getName().", ".$period->getXmlId().", 15");
            $indicatorVariant->setCode($code);
            $indicatorVariant->setActive('Y');
            $indicatorVariant->setIblockSectionId($sectionsByCode[$codeSection]->getId());
            $indicatorVariant->setInSections(true);
            $indicatorVariant->setIndicator(2178);
            $indicatorVariant->setTicker($ticker->getId());
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue($period->getXmlId(), 'PERIOD'));
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(15, 'CANDLES'));
            $indicatorVariant->setUpdatePeriod($timeRefresh[0]);
            $indicatorVariant->setUpdatePeriodMinutes($timeRefresh[1]);
            $indicatorVariant->setUpdatedDatatime(new \Bitrix\Main\Type\DateTime());
            $indicatorVariant->setUrl("https://mercadoor.ru/crypto/ticker/".$ticker->getName()."/");
            $result = $indicatorVariant->save();
            $errors = $result->getErrors();

        } else {

            $variantExist->setButtonTitle('Макс');
            $variantExist->save();
        }

        $codeSection = mb_strtolower('exmo_minimum_value_'.$period->getXmlId()."_15cc");
        if(!array_key_exists($codeSection, $sectionsByCode)) {

            $section = new \Bitrix\Iblock\EO_Section();
            $section->setIblockId(10);
            $section->setName('Период - '.$period->getXmlId().', CC = 15');
            $section->setCode($codeSection);
            $section->setActive('Y');
            $section->setIblockSectionId(11);
            $section->save();

            $sectionsByCode[$codeSection] = $section;
        }

        $code = \Kimet\Trade\Indicators\Exmo\MinimumValue::generateCode($ticker->getCode(), $period->getXmlId(), 15);
        $timeRefresh = \Kimet\Trade\Indicators\Exmo\MinimumValue::getTimeRefresh($period->getXmlId());

        $variantExist = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(['select' => ['ID'], 'filter' => ['CODE' => $code]])->fetchObject();
        if(!$variantExist) {

            echo $code . "<br />";
            $indicatorVariant = new \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants();
            $indicatorVariant->setName($ticker->getName().", ".$period->getXmlId().", 15");
            $indicatorVariant->setCode($code);
            $indicatorVariant->setActive('Y');
            $indicatorVariant->setIblockSectionId($sectionsByCode[$codeSection]->getId());
            $indicatorVariant->setInSections(true);
            $indicatorVariant->setIndicator(2179);
            $indicatorVariant->setTicker($ticker->getId());
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue($period->getXmlId(), 'PERIOD'));
            $indicatorVariant->addToParams(new \Bitrix\Iblock\ORM\PropertyValue(15, 'CANDLES'));
            $indicatorVariant->setUpdatePeriod($timeRefresh[0]);
            $indicatorVariant->setUpdatePeriodMinutes($timeRefresh[1]);
            $indicatorVariant->setUpdatedDatatime(new \Bitrix\Main\Type\DateTime());
            $result = $indicatorVariant->save();
            $errors = $result->getErrors();
        } else {
            $variantExist->setButtonTitle('Мин');
            $variantExist->save();
        }

    }
}
