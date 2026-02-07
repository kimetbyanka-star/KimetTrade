<?php

namespace Kimet\Trade\Entities\Content;

use Kimet\Trade\Entities\Content\Element\ElementStatRealtyPrices;

class ElementStatRealtyPricesTable extends \Bitrix\Iblock\Elements\ElementStatRealtyPricesTable {

    public static function getObjectClass() {
        return ElementStatRealtyPrices::class;
    }

    public static function getIblockId(): int
    {
        return 12;
    }
}