<?php

namespace Kimet\Trade\Entities\Content;

use Kimet\Trade\Entities\SectionsTradeTable;
use \Bitrix\Iblock\ElementTable;
use Bitrix\Main\ORM\Fields\Relations\OneToMany;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\ORM\Event;
use Bitrix\Main\ORM\EventResult;


class IdeasElementTable extends \Bitrix\Iblock\Elements\ElementIdeasTable
{
    /*public static function onAfterAdd(Event $event)
    {
        $data = $event->getParameter("fields");
    }*/
}