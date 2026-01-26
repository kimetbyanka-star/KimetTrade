<?php

namespace Kimet\Trade\Events\Users;

class OnBeforeUserUpdateLoginReadonlyEvent
{
    public static function execute(&$arFields): bool {

        $currentUser = \Kimet\Trade\Helpers\System\User::get($arFields["ID"]);

        if(!empty($arFields["LOGIN"]) && $currentUser->getLogin() != $arFields["LOGIN"]) {

            global $APPLICATION;
            $APPLICATION->throwException("Нельзя изменять логин пользователя");
            return false;
        }

        return true;
    }
}