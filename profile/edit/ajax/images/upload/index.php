<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Helpers\HTTP\Uploader;

if(!$USER->IsAuthorized()) {

    http_response_code(400);
    die;
}

foreach($_FILES as $fileData) {

    $uploadFilePath = Uploader::uploadFile($fileData);
    if ($uploadFilePath) {

        $jsonData = array( 'imageUrl' => $uploadFilePath );
        header('Content-Type: application/json');
        echo json_encode($jsonData);

    } else {

        http_response_code(400);
    }
}

?>