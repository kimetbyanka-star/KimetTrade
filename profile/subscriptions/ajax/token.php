<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Ramsey\Uuid\Uuid;

if(!$USER->IsAuthorized()) {

    http_response_code(400);
    die;
}

$response = [
    'success' => false,
    'message' => '',
    'token' => ''
];

$action = $_REQUEST["action"];

if($action == "generate") {

    $uuid = Uuid::uuid4();
    if($USER->Update($USER->GetID(), ["UF_TELEGRAM_UUID" => $uuid])) {

        $response["success"] = true;
        $response["token"] = $uuid;
        //$response["user"] = $USER->GetID();

    } else $response["message"] = $USER->LAST_ERROR;
}

header('Content-Type: application/json');
echo json_encode($response);

?>