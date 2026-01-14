<?php
use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\UserTable;

$app = \Kimet\Trade\Application::getInstance();
$app->attachEventListener(
    "main",
    'OnBeforeUserUpdate',
    \Kimet\Trade\Events\Users\OnBeforeUserUpdateLoginReadonlyEvent::class);

?>