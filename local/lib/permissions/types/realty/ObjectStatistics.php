<?php

namespace Kimet\Trade\Permissions\Types\Realty;

class ObjectStatistics extends \Kimet\Trade\Permissions\Core
{
    public static function allow(array $params = []): bool
    {
        $return = false;
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
        $groups = $params['groups'] ?? [];
        if ($currentUser->getId() > 0 && \CSite::InGroup($groups)) {

            $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
                'filter' => [
                    'ID' => $params["developer"],
                    'OWNER.VALUE' => $currentUser->getId()
                ],
                'limit' => 1
            ])->fetchObject();

            if($developerObject) {

                $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                    'select' => ['ID', 'DEVELOPER.ELEMENT'],
                    'filter' => [
                        'ID' => $params["object"],
                        'DEVELOPER.VALUE' => $developerObject->getId()
                    ],
                    'limit' => 1
                ])->fetchObject();

                if($realtyObject) $return = true;
            }
        }

        return $return;
    }

    public static function error(): void
    {
        LocalRedirect(SITE_DIR);
        die;
    }
}

?>