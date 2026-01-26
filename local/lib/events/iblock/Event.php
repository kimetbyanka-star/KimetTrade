<?php

namespace Kimet\Trade\Events\Iblock;

use \Kimet\Trade\Application;

class Event
{
    static protected $iblockCode;

    public static function belong($arFields): bool {

        if(Application::getIblockId(static::$iblockCode) == $arFields["IBLOCK_ID"]) return true;

        return false;
    }

}