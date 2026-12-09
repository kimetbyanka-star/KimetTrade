<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\Loader;

$entityType = trim($_REQUEST["entityType"]);
$entityId = intval($_REQUEST["entityId"]);
$parentId = intval($_REQUEST["parentId"]);

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

Loader::includeModule('blog');

$users = [];
$commentRates = [];

$commentStat = \Kimet\Trade\Entities\Content\CommentsStatTable::getList([
    "filter" => [
        "UF_ENTITY_TYPE" => $entityType,
        "UF_ENTITY_ID" => $entityId,
    ],
])->fetchObject();

$commentObjects = \Kimet\Trade\Entities\Content\CommentsTable::getList([
    "filter" => [
        "UF_ENTITY_TYPE" => $entityType,
        "UF_ENTITY_ID" => $entityId,
        "UF_PARENT_ID" => $parentId > 0 ? $parentId : null,
        "UF_HIDDEN" => false
    ],
    "order" => ["UF_MARGIN_LEFT" => "DESC"]
])->fetchCollection();
foreach ($commentObjects as $commentObject) {
    $users[$commentObject->getUfUser()] = null;
    $commentRates[$commentObject->getId()] = null;
}

if(count($commentRates)) {

    $rateObjects = \Kimet\Trade\Entities\Content\CommentsRatesTable::getList([
        "select" => ["UF_COMMENT_ID", "UF_RATE"],
        "filter" => [
            "UF_COMMENT_ID" => array_keys($commentRates),
            "UF_USER_ID" => $USER->GetID()
        ]
    ])->fetchCollection();
    foreach ($rateObjects as $rateObject) $commentRates[$rateObject->getUfCommentId()] = $rateObject->getUfRate();
}

if(count($users)) {

    $userObjects = \Bitrix\Main\UserTable::getList([
        "select" => ["ID", "LOGIN", "NAME", "LAST_NAME", "SECOND_NAME", "PERSONAL_PHOTO", "BLOG_ALIAS" => "BLOG_USER.ALIAS"],
        "filter" => ["ID" => array_keys($users)],
        'runtime' => [
            new Reference(
                'BLOG_USER', // Псевдоним связи
                \Bitrix\Blog\Internals\BlogUserTable::class, // Класс сущности блога
                Join::on('this.ID', 'ref.USER_ID') // Условие JOIN: UserTable.ID = BlogUser.USER_ID
            ),
        ],
    ])->fetchAll();
    foreach ($userObjects as $userObject) $users[$userObject["ID"]] = $userObject;

    if (\CModule::IncludeModule('blog')) {
        $rsBlogUsers = \CBlogUser::GetList([], ["USER_ID" => array_keys($users)], false, false, ["ID", "USER_ID", "AVATAR"]);
        while ($arUsers = $rsBlogUsers->Fetch()) $users[$arUsers["USER_ID"]]["BLOG_AVATAR"] = $arUsers["AVATAR"];
    }
}

$parser = (new CTextParser());

$arAllow = [
    "BIU" =>  "Y",
    "SMILES" => "Y"
];

$comments = [];
$currentTime = new \Bitrix\Main\Type\DateTime();
foreach ($commentObjects as $commentObject) {

    $interval = new \Kimet\Trade\Helpers\System\DateInterval($commentObject->getUfDatetime(), $currentTime);
    $userObject = $users[$commentObject->getUfUser()];

    //$htmlText = $parser->SanitizeHtml(\CBXSanitizer::GetBbCodeFilter()->Parse($commentObject->getUfComment()));
    //$htmlText = $parser->SanitizeHtml($commentObject->getUfComment());
    $htmlText = $parser->convertText($commentObject->getUfComment(), $arAllow);

    $comment = [
        "id" => $commentObject->getId(),
        "entityType" => $commentObject->getUfEntityType(),
        "entityId" => $commentObject->getUfEntityId(),
        "userId" => $commentObject->getUfUser(),
        "content" => $htmlText,
        "datetime" => $commentObject->getUfDatetime()->format("d.m.Y H:i:s"),
        "interval" => $interval->show(),
        "cntViews" => $commentObject->getUfCntViews(),
        "cntChilds" => $commentObject->getUfCntChilds(),
        "parentId" => $commentObject->getUfParentId(),
        "rating" => $commentObject->getUfRating(),
        "userRate" => intval($commentRates[$commentObject->getId()])
    ];

    if($userObject)
    {
        $photoSrc = null;
        if($userObject["BLOG_AVATAR"]) {

            $photoSrc = \CFile::ResizeImageGet(
                $userObject["BLOG_AVATAR"],
                ["width" => 100, "height" => 100],
                BX_RESIZE_IMAGE_PROPORTIONAL,
                true
            )["src"];

        } else if($userObject["PERSONAL_PHOTO"]) {

            $photoSrc = \CFile::ResizeImageGet(
                $userObject["PERSONAL_PHOTO"],
                ["width" => 100, "height" => 100],
                BX_RESIZE_IMAGE_PROPORTIONAL,
                true
            )["src"];
        }

        $nameAuthor = $userObject["BLOG_ALIAS"];
        if(!$nameAuthor) $nameAuthor = trim($userObject["NAME"] . " " . $userObject["LAST_NAME"]);
        if(!$nameAuthor) $nameAuthor = $userObject["LOGIN"];

        $comment["author"] = [
            "id" => $userObject["ID"],
            //"login" => $userObject["LOGIN"],
            "name" => $nameAuthor,
            //"lastName" => $userObject["LAST_NAME"],
            //"secondName" => $userObject["SECOND_NAME"],
            "avatar" =>  $photoSrc ? $photoSrc : false
        ];
    }

    $comments[] = $comment;
}

$response->setParam("count", $commentStat ? $commentStat?->getUfCntComments() : 0);
$response->setParam("comments", $comments);
$response->setSuccess(true);

$response->output();