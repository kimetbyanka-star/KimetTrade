<?php

namespace Kimet\Trade\Events\Iblock\Indicators\Variants;

use \Kimet\Trade\Application;

class OnAfterUpdateCacheDataEvent extends \Kimet\Trade\Events\Iblock\Event
{
    static protected $iblockCode = "IndicatorVariants";

    public static function execute(&$arFields): bool
    {
        if(self::belong($arFields)) {

            Application::addTask(
                \Kimet\Trade\Tasks\System\CacheIndicatorsVariantsJson::class,
                'process',
                'system'
            );
        }

        return true;
    }
}