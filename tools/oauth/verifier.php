<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \AdrienGras\PKCE\PKCEUtils;

$codeVerifier = PKCEUtils::generateCodeVerifier();
$_SESSION["CODE_VERIFIER"] = $codeVerifier;

$jsonData = array( 'code' => $codeVerifier );
header('Content-Type: application/json');
echo json_encode($jsonData);

?>