<?php
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\UserTable;

$app = \Kimet\Trade\Application::getInstance();
$app->attachEventListener(
    "main",
    'OnBeforeUserUpdate',
    \Kimet\Trade\Events\Users\OnBeforeUserUpdateLoginReadonlyEvent::class);

$app->attachEventListener(
    "iblock",
    'OnAfterIBlockElementUpdate',
    \Kimet\Trade\Events\Iblock\Indicators\Variants\OnAfterUpdateCacheDataEvent::class);

$app->attachEventListener(
    "iblock",
    'OnAfterIBlockElementUpdate',
    \Kimet\Trade\Events\Iblock\Content\Reviews\OnAfterUpdateReviewDataEvent::class);

/*$app->attachEventListener(
    "blog",
    'OnBeforeBlogAdd',
    \Kimet\Trade\Events\Blogs\OnBeforeBlogAddEnableComments::class);*/

?>