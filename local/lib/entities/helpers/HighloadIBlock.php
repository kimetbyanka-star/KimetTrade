<?php

namespace Kimet\Trade\Entities\Helpers;

use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Entity;
use Bitrix\Main\Loader;
use Kimet\Trade\Application;
use Bitrix\Main\UserTable;
use Bitrix\Main\UserGroupTable;

class HighloadIBlock
{
    static public function getEntityClass($name)
    {
        if (\Bitrix\Main\Loader::includeModule('highloadblock')) {

            $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                array(
                    "filter" => array(
                        'NAME' => $name
                    )
                )
            )->fetch();

            if($hlblock) {

                $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
                return $entity->getDataClass();
            }
        }

        return null;
    }
}