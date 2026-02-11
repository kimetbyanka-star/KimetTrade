<?php

namespace Kimet\Trade\Helpers\HTTP;

class Uploader {

    static protected $uploadDir = '/upload/tmp/images/';

    public static function getRealPath($url)
    {
        $realPath = realpath($_SERVER["DOCUMENT_ROOT"] . $url);
        $realPath = str_replace('\\', '/', $realPath);
        $realPath = str_replace('trade.bigorent.ru', 'mercadoor.ru', $realPath);
        return $realPath;
    }
    public static function getUniqueUploadDir() {
        return self::$uploadDir . uniqid() . '/';
    }

    public static function uploadFile($fileData) {

        if (!isset($fileData) || $fileData['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $uploadFilePath = rtrim(self::getUniqueUploadDir(), '/');
        $uploadRealFilePath = $uploadFilePath . '/' . basename($fileData['name']);

        if(!is_dir($_SERVER["DOCUMENT_ROOT"].$uploadFilePath)) mkdir($_SERVER["DOCUMENT_ROOT"].$uploadFilePath, 0755, true);
        if (!move_uploaded_file($fileData['tmp_name'], $_SERVER["DOCUMENT_ROOT"] . $uploadRealFilePath)) return false;

        file_put_contents($_SERVER["DOCUMENT_ROOT"] . $uploadFilePath . '/data.json', json_encode($fileData));
        return $uploadRealFilePath;
    }

    public static function deleteDir($path) {

        if (is_dir($path) === true) {

            $files = array_diff(scandir($path), array('.', '..'));
            foreach ($files as $file) self::deleteDir(realpath($path) . '/' . $file);
            return rmdir($path);

        } else if (is_file($path) === true) return unlink($path);

        return false;
    }

    public static function deleteOldUploadFiles() {

        $path = $_SERVER["DOCUMENT_ROOT"] . self::$uploadDir;
        $files = scandir($path);

        $startDatetime = new \Bitrix\Main\Type\DateTime();
        $startDatetime->add("-7 days");

        foreach ($files as $file) {

            if ($file != '.' && $file != '..') {

                $filepath = $path . $file;
                $modifiedTime = filemtime($filepath);
                $dateTime = \Bitrix\Main\Type\DateTime::createFromTimestamp($modifiedTime);

                if($dateTime < $startDatetime) {

                    if (is_dir($filepath)) {

                        self::deleteDir($filepath);
                    }
                }
            }
        }
    }
}