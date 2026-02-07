<?php

namespace Kimet\Trade\Helpers\System;

use \Kimet\Trade\Data\DTO\Profile\PhotoDTO;
class User {

    protected static array $users = [];

    public static  function get($id = 0) {

        $user = false;

        if($id === 0) {
            $currentUser = \Bitrix\Main\Engine\CurrentUser::get();
            $id = $currentUser->getId();
        }

        if(array_key_exists($id, self::$users)) return self::$users[$id];

        if($id > 0) {

            $user = \Bitrix\Main\UserTable::getList([
                'filter' => ['=ID' => $id],
                'select' => ['*', 'UF_TELEGRAM_UUID'],

            ])->fetchObject();
        }

        if($user) self::$users[$user->getId()] = $user;

        return $user;
    }

    public static  function getPersonalPhoto($id = 0, $width = 0, $height = 0): ?PhotoDTO {

        $user = self::get($id);

        if($user) {

            $photoID = $user->getPersonalPhoto();
            if($photoID > 0) {

                $fileArray = \CFile::ResizeImageGet($photoID, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                return PhotoDTO::fromArray($fileArray);
            }
        }

        return null;
    }
}