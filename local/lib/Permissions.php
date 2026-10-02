<?php

namespace Kimet\Trade;

use \Kimet\Trade\Data\System\Permission;

class Permissions
{
    static array $permissions = [
        [
            'code' => 'viewOwnProfile',
            'name' => 'Просмотр своего профиля',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Auth::class
        ],
        [
            'code' => 'realtyEdit',
            'name' => 'Редактирование недвижимости',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Group::class,
            'params' => [
                'groups' => [10]
            ]
        ],
        [
            'code' => 'realtyObjectPlanEdit',
            'name' => 'Редактирование недвижимости. Планы помещений.',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Realty\ObjectPlanEdit::class,
            'params' => [
                'groups' => [10],
                'developer' => 0,
                'object' => 0
            ]
        ],
        [
            'code' => 'realtyObjectPriceEdit',
            'name' => 'Редактирование недвижимости. Ценовые предложения.',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Realty\ObjectPriceEdit::class,
            'params' => [
                'groups' => [10],
                'price' => 0,
                'developer' => 0,
                'object' => 0
            ]
        ],
        [
            'code' => 'realtyObjectFlatEdit',
            'name' => 'Редактирование недвижимости. Квартиры.',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Realty\ObjectFlatEdit::class,
            'params' => [
                'groups' => [10],
                'flat' => 0,
                'developer' => 0,
                'object' => 0
            ]
        ],
        [
            'code' => 'realtyShowObjectStatistics',
            'name' => 'Редактирование недвижимости. Статистика.',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Realty\ObjectStatistics::class,
            'params' => [
                'groups' => [10],
                'developer' => 0,
                'object' => 0
            ]
        ],
        [
            'code' => 'subscribe',
            'name' => 'Подписаться',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Auth::class
        ],
        [
            'code' => 'pricesImport',
            'name' => 'Импорт товаров',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Group::class,
            'params' => [
                'groups' => [1]
            ]
        ],
        [
            'code' => 'commentsEdit',
            'name' => 'Редактирование комментариев',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Auth::class
        ],
        [
            'code' => 'commentsGenerate',
            'name' => 'Генерация комментариев',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Group::class,
            'params' => [
                'groups' => [1]
            ]
        ],
    ];

    public static function list(): array
    {
        return [];
    }

    public static function get(string $code, array $params = []): ?\Kimet\Trade\Data\System\Permission
    {
        foreach (self::$permissions as $permission) {
            if ($permission['code'] === $code) {
                if(isset($permission['params'])) {
                    foreach ($permission['params'] as $code => $param) {
                        if(array_key_exists($code, $params)) {
                            $permission['params'][$code] = $params[$code];
                        }
                    }
                }

                return Permission::fromArray($permission);
            }
        }

        return Permission::fromArray([]);
    }


}