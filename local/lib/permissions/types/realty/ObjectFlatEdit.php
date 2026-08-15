<?php

namespace Kimet\Trade\Permissions\Types\Realty;

class ObjectFlatEdit extends \Kimet\Trade\Permissions\Core
{
    public static function allow(array $params = []): bool
    {
        $return = false;
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
        $groups = $params['groups'] ?? [];
        if ($currentUser->getId() > 0 && \CSite::InGroup($groups)) {

            if($params["flat"] > 0) {

                $flat = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
                    "filter" => [
                        "ID" => $params["flat"]
                    ]
                ])->fetchObject();

                if($flat) {

                    $params["object"] = $flat->getUfObjectId();
                }
            }

            if($params["object"]) {

                $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                    'select' => ['ID', 'DEVELOPER.ELEMENT'],
                    'filter' => [
                        'ID' => $params["object"]
                    ],
                    'limit' => 1
                ])->fetchObject();
                if($realtyObject) {

                    $params["developer"] = $realtyObject->getDeveloper()->getElement()->getId();

                    $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                        'select' => ['ID'],
                        'filter' => [
                            'ID' => $params["developer"],
                            'OWNER.VALUE' => $currentUser->getId()
                        ],
                        'limit' => 1
                    ])->fetchObject();

                    if ($developerObject) $return = true;
                }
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