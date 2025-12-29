<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Bitrix\Main\Security\Random;
use \Kimet\Trade\Application;
use \VK\OAuth\User\DTO\AuthorizeUrlParams;
use \VK\OAuth\User\DTO\TokensParams;
use \VK\OAuth\User\DTO\Scopes;
use \VK\OAuth\User\User;
use \AdrienGras\PKCE\PKCEUtils;
use \VK\Transport\Client;
use \VK\Client\VKApiClient;

header('Content-Type: application/json');

$clientId = Application::getEnvConfigParam('vkid.clientId');
$clientSecret = Application::getEnvConfigParam('vkid.clientSecret');;
$redirectUrl = Application::getEnvConfigParam('vkid.redirectUrl');;

$code = $_REQUEST["code"];
$state = $_REQUEST["state"];
$deviceId = $_REQUEST["device_id"];

$codeVerifier = $_SESSION["CODE_VERIFIER"];

try {
    $auth = new User();
    $tokenParams = new TokensParams($clientId, $codeVerifier, $redirectUrl, $code, $deviceId);
    $token = $auth->getTokens($tokenParams);

    $accessToken = $token["access_token"];
    $userId = $token["user_id"];

    $vk = new VKApiClient();
    $response = $vk->users()->get($accessToken, array(
        'user_ids' => [$userId],
        'fields' => array('personal_info'),
    ));

    $userData = current($response);

    if($userData && $userData["id"] > 0) {

        $login = "vkid_".$userData["id"];

        global $USER;

        $rsUser = CUser::GetByLogin($login);
        if($arUser = $rsUser->Fetch()) $USER->Authorize($arUser['ID']);
        else {

            $user = new CUser;

            $password = \Bitrix\Main\Security\Random::getString(8, true);
            $groupId = 2;
            $updateFields = array(
                'LOGIN' => $login,
                'ACTIVE' => 'Y',
                'PASSWORD' => $password,
                'CONFIRM_PASSWORD' => $password,
                'GROUP_ID' => array($groupId)
            );

            if (isset($userData['first_name'])) $updateFields['NAME'] = $userData['first_name'];
            if (isset($userData['last_name'])) $updateFields['LAST_NAME'] = $userData['last_name'];

            $ID = $user->Add($updateFields);

            if (intval($ID) > 0) $USER->Authorize($ID);
            else {

                echo json_encode([
                    'error' => true,
                    'message' => $user->LAST_ERROR
                ]);
                die();
            }
        }

        echo json_encode([
            'error' => false,
            'message' => 'Пользователь успешно авторизован'
        ]);
    }

} catch (Exception $e) {

    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}

?>