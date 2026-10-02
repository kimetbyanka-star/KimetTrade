<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;

$commentId = intval($_REQUEST["id"]);
$rate = intval($_REQUEST["rate"]);

if($rate > 0) $rate = 1;
else $rate = -1;

$permission = \Kimet\Trade\Permissions::get("commentsEdit");
$response = \Kimet\Trade\Data\System\Response::fromArray([]);

if($permission->access()) {

    $isError = false;

    $result = \Kimet\Trade\Entities\Content\CommentsTable::getList([
        "select" => ["ID", "UF_RATING", "UF_ENTITY_TYPE", "UF_ENTITY_ID"],
        "filter" => [
            "ID" => $commentId,
        ]
    ])->fetchObject();

    if($result) {

        $ratingObject =\Kimet\Trade\Entities\Content\CommentsRatesTable::getList([
            "select" => ["ID"],
            "filter" => [
                "UF_COMMENT_ID" => $commentId,
                "UF_USER_ID" => $USER->GetID()
            ]
        ])->fetchObject();

        if(!$ratingObject) {

            $currentRating = $result->getUfRating();
            if ($currentRating === null) $currentRating = 0;

            $newRating = $currentRating + $rate;

            $updateResult = \Kimet\Trade\Entities\Content\CommentsTable::update($commentId, [
                "UF_RATING" => $newRating
            ]);

            if ($updateResult->isSuccess()) {

                \Kimet\Trade\Entities\Content\CommentsRatesTable::add([
                    "UF_ENTITY_TYPE" => $result->getUfEntityType(),
                    "UF_ENTITY_ID" => $result->getUfEntityId(),
                    "UF_COMMENT_ID" => $commentId,
                    "UF_RATE" => $rate,
                    "UF_USER_ID" => $USER->GetID(),
                    "UF_DATETIME" => new \Bitrix\Main\Type\DateTime()
                ]);

                $response->setParams([
                    "rating" => $newRating,
                    "id" => $commentId,
                    "entityType" => $result->getUfEntityType(),
                    "entityId" => $result->getUfEntityId()
                ]);

                $response->setSuccess(true);
            }
        }
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();