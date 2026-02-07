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
            'code' => 'subscribe',
            'name' => 'Подписаться',
            'description' => '',
            'type' => \Kimet\Trade\Permissions\Types\Auth::class
        ]
    ];

    public static function list(): array
    {
        return [];
    }

    public static function get(string $code): ?\Kimet\Trade\Data\System\Permission
    {
        foreach (self::$permissions as $permission) {
            if ($permission['code'] === $code) {
                return Permission::fromArray($permission);
            }
        }

        return null;
    }


}