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

    public static  function getPhoto($id = 0, $width = 0, $height = 0, $blogPhoto = true): ?PhotoDTO {

        $photoID = false;
        $user = self::get($id);

        if($user) {

            if (\CModule::IncludeModule('blog') && $blogPhoto) {

                $rsBlogUser = \CBlogUser::GetList([], ["USER_ID" => $id], false, false, ["ID", "USER_ID", "AVATAR"]);
                if ($arUsers = $rsBlogUser->Fetch()) $photoID = $arUsers["AVATAR"];
            }

            if(!$photoID) $photoID = $user->getPersonalPhoto();

            if($photoID > 0) {

                $fileArray = \CFile::ResizeImageGet($photoID, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                return PhotoDTO::fromArray($fileArray);
            }
        }

        return null;
    }

    public static  function getPhotoFromUserArray($user, $width = 0, $height = 0, $blogPhoto = true): ?PhotoDTO {

        $photoID = false;

        if($user) {

            if (\CModule::IncludeModule('blog') && $user["BLOG_AVATAR"]) $photoID = $user["BLOG_AVATAR"];
            if(!$photoID) $photoID = $user["PERSONAL_PHOTO"];

            if($photoID > 0) {

                $fileArray = \CFile::ResizeImageGet($photoID, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                return PhotoDTO::fromArray($fileArray);
            }
        }

        return null;
    }

    public static  function getNameFromUserArray($user): string {

        $nameAuthor = $user["BLOG_ALIAS"];
        if (!$nameAuthor) $nameAuthor = trim($user["NAME"] . " " . $user["LAST_NAME"]);
        if (!$nameAuthor) $nameAuthor = $user["LOGIN"];

        return $nameAuthor;
    }
}