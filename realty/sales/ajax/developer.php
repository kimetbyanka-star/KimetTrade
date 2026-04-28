<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$response = [
    'success' => false,
    'data' => [
        'name' => '',
        'contact' => '',
        'phone' => '',
        'email' => '',
        'www' => ''
    ]
];

$ID = intval($_REQUEST["ID"]);

$developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN', 'CONTACT', 'EMAIL', 'WWW', 'PHONE'],
    'filter' => [
        'ID' => $ID
    ],
    'limit' => 1
])->fetchObject();

if($developerObject) {

    $response["success"] = true;
    $response["data"] = [
        'name' => $developerObject->getName(),
        'contact' => $developerObject->getContact()->getValue(),
        'phone' => $developerObject->getPhone()->getValue()
    ];

    if($developerObject->getWww()->getValue()) {

        $url = $developerObject->getWww()->getValue();
        if(!preg_match("/^http/iu", $url)) $url = "http://".$url;
        $response["data"]["www"] = '<a href="'.$url.'" target="_blank">'.$developerObject->getWww()->getValue().'</a>';
    }

    if($developerObject->getEmail()->getValue()) {

        $url = 'mailto: '.$developerObject->getEmail()->getValue();
        $response["data"]["email"] = '<a href="'.$url.'">'.$developerObject->getEmail()->getValue().'</a>';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
