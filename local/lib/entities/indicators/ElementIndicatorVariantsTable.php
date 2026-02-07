<?php

namespace Kimet\Trade\Entities\Indicators;

use Kimet\Trade\Entities\Indicators\Element\ElementIndicatorVariants;

class ElementIndicatorVariantsTable extends \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable {

    public static function getObjectClass() {
        return ElementIndicatorVariants::class;
    }
}