<?php

namespace Kimet\Trade\Events\Users;

class OnBeforeUserUpdateLoginReadonlyEvent
{
    public static function execute(&$arFields): bool {

        if(!empty($arFields["LOGIN"])) {

            global $APPLICATION;
            $APPLICATION->throwException("Нельзя изменять логин пользователя");
            return false;
        }

        return true;
    }
}