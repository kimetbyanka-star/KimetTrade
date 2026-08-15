<?php

namespace Kimet\Trade\Permissions\Types;

class Auth extends \Kimet\Trade\Permissions\Core
{
    public static function allow(array $params = []): bool
    {
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
        return $currentUser->getId() > 0;
    }

    public static function error(): void
    {
        LocalRedirect(SITE_DIR);
        die;
    }
}

?>