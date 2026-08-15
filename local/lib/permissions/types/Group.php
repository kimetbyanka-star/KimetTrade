<?php

namespace Kimet\Trade\Permissions\Types;

class Group extends \Kimet\Trade\Permissions\Core
{
    public static function allow(array $params = []): bool
    {
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
        $groups = $params['groups'] ?? [];
        return $currentUser->getId() > 0 && \CSite::InGroup($groups);
    }

    public static function error(): void
    {
        LocalRedirect(SITE_DIR);
        die;
    }
}

?>