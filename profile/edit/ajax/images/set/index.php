<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Helpers\HTTP\Uploader;

if(!$USER->IsAuthorized()) {

    http_response_code(400);
    die;
}

$X = intval($_POST['x']);
$Y = intval($_POST['y']);
$W = intval($_POST['width']);
$H = intval($_POST['height']);
$imageUrl = $_POST['imageUrl'];

$dataPath = pathinfo($imageUrl);
$imagePath = $dataPath["dirname"];

$imageInfo = json_decode(file_get_contents($_SERVER["DOCUMENT_ROOT"].$imagePath.'/data.json'));
$response = [
    'success' => false,
    'message' => '',
    'imageUrl' => false
];

$realPath = Uploader::getRealPath($imageUrl);

if(strpos($realPath, $_SERVER["DOCUMENT_ROOT"] . $imageUrl) !== 0) {

    $response['message'] = 'Ошибка загрузки изображения';

} else if($imageInfo) {

    $imgResource = imagecreatefromstring(file_get_contents($_SERVER["DOCUMENT_ROOT"] . $imageUrl));
    $croppedResource = imagecreatetruecolor($W, $H);
    imagealphablending($croppedResource, false);
    imagesavealpha($croppedResource, true);
    $transparent = imagecolorallocatealpha($croppedResource, 255, 255, 255, 127);
    imagefilledrectangle($croppedResource, 0, 0, $W, $H, $transparent);
    imagecopyresampled($croppedResource, $imgResource, 0, 0, $X, $Y, $W, $H, $W, $H);

    $filenameWithoutExt = pathinfo($imageInfo->name, PATHINFO_FILENAME);

    $croppedImageFullPath = $imagePath . '/cropped_' . $filenameWithoutExt . '.jpg';
    imagejpeg($croppedResource, $_SERVER["DOCUMENT_ROOT"] . $croppedImageFullPath);

    imagedestroy($imgResource);
    imagedestroy($croppedResource);

    $arFile = \CFile::MakeFileArray($_SERVER["DOCUMENT_ROOT"] . $croppedImageFullPath);

    if ($arUser = \CUser::GetByID($USER->GetID())->Fetch()) {

        if($arUser['PERSONAL_PHOTO']) {
            $arFile['del'] = 'Y';
            $arFile['old_file'] = $arUser['PERSONAL_PHOTO'];
        }
    }

    $USER->Update($USER->GetID(), [
        'PERSONAL_PHOTO' => $arFile
    ]);

    if (CModule::IncludeModule('blog')) {

        unset($arFile['del']);
        unset($arFile['old_file']);

        $arUser = CBlogUser::GetByID($USER->GetID(), BLOG_BY_USER_ID);
        if (intval($arUser['AVATAR']) > 0)
        {
            $arFile['del'] = 'Y';
            $arFile['old_file'] = $arUser['AVATAR'];
        }
        CBlogUser::Update($arUser['ID'], array('AVATAR' => $arFile));
    }

    if ($arUser = \CUser::GetByID($USER->GetID())->Fetch()) {

        $file = CFile::ResizeImageGet($arUser['PERSONAL_PHOTO'], array('width' => 150, 'height' => 150), BX_RESIZE_IMAGE_PROPORTIONAL, true);
        $response['success'] = true;
        $response['imageUrl'] = $file["src"];
    }

} else {

    $response['message'] = 'Ошибка загрузки изображения';
}

header('Content-Type: application/json');
echo json_encode($response);
?>