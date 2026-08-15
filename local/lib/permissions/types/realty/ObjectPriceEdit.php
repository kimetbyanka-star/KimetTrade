<?php

namespace Kimet\Trade\Permissions\Types\Realty;

class ObjectPriceEdit extends \Kimet\Trade\Permissions\Core
{
    public static function allow(array $params = []): bool
    {
        $return = false;
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
        $groups = $params['groups'] ?? [];
        if ($currentUser->getId() > 0 && \CSite::InGroup($groups)) {

            if($params["price"] > 0) {

                $pricePlan = \Bitrix\Iblock\Elements\ElementRealtyPricePlansTable::getList([
                    "select" => ["ID", "NAME", "DEVELOPER.ELEMENT", "OBJECT.ELEMENT"],
                    "filter" => [
                        "ID" => $params["price"]
                    ],
                ])->fetchObject();

                if($pricePlan) {

                    $params["developer"] = $pricePlan->getDeveloper()->getElement()->getId();
                    $params["object"] = $pricePlan->getObject()->getElement()->getId();
                }
            }

            if($params["developer"] && $params["object"]) {

                $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                    'select' => ['ID'],
                    'filter' => [
                        'ID' => $params["developer"],
                        'OWNER.VALUE' => $currentUser->getId()
                    ],
                    'limit' => 1
                ])->fetchObject();

                if ($developerObject) {

                    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                        'select' => ['ID', 'DEVELOPER.ELEMENT'],
                        'filter' => [
                            'ID' => $params["object"],
                            'DEVELOPER.VALUE' => $developerObject->getId()
                        ],
                        'limit' => 1
                    ])->fetchObject();

                    if ($realtyObject) $return = true;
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