<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$variants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList(['select' => ['ID', 'PARAMS', 'PERIOD']])->fetchCollection();

foreach($variants as $variant) {

    if($variant->getParam("PERIOD") && !$variant->getPeriod()->getValue()) {

        $variant->setPeriod($variant->getParam("PERIOD"));
        $variant->save();
        echo $variant->getId()." ";
    }
}