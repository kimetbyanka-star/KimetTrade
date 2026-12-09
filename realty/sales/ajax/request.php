<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;
use Bitrix\Main\UserTable;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Requests\InlineKeyboardAttachmentRequest;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Buttons\Inline\CallbackButton;
use BushlanovDev\MaxMessengerBot\Enums\MessageFormat;

$secret = Application::getEnvConfigParam('google.captcha.secretKey');
$token  = $_POST['g-recaptcha-response'] ?? '';

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$responseGoogle = file_get_contents(
    'https://www.google.com/recaptcha/api/siteverify?' . http_build_query([
        'secret'   => $secret,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'],
    ])
);

$resultGoogle = json_decode($responseGoogle, true);

if ($resultGoogle['success']) {

    $oid = $_POST['oid'] ? intval($_POST['oid']) : '';
    $name = $_POST['name'] ? trim($_POST['name']) : '';
    $phone = $_POST['phone'] ? trim($_POST['phone']) : '';
    $email = $_POST['email'] ? trim($_POST['email']) : '';
    $comment = $_POST['comment'] ? trim($_POST['comment']) : '';
    $comment = strip_tags($comment);

    if($name) $_SESSION["REALTY_REQUEST_NAME"] = $name;
    if($phone) $_SESSION["REALTY_REQUEST_PHONE"] = $phone;
    if($email) $_SESSION["REALTY_REQUEST_EMAIL"] = $email;

    $errors = [];

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'NAME', 'CODE', 'DEVELOPER.ELEMENT', 'DEVELOPER.ELEMENT.OWNER'],
        'filter' => [
            'ID' => $oid
        ],
        'limit' => 1
    ])->fetchObject();

    if(!$realtyObject) $errors["core"] = "Объект не найден";

    $nameValidator = (new \Kimet\Trade\Components\Forms\Validators\RegexValidator("Имя может содержать только буквы и пробелы"))->setPattern("/^[a-zA-Zа-яА-ЯёЁ\s]+$/u");
    if($nameValidator->validate($name) === false) $errors["name"] = $nameValidator->getErrorMessage();

    $phoneValidator = (new \Kimet\Trade\Components\Forms\Validators\PhoneValidator("Неверный формат телефона"));
    if($phoneValidator->validate($phone) === false) $errors["phone"] = $phoneValidator->getErrorMessage();

    if(!empty($email)) {

        $emailValidator = (new \Kimet\Trade\Components\Forms\Validators\EmailAddressValidator("Неверный формат email"));
        if ($emailValidator->validate($email) === false) $errors["email"] = $emailValidator->getErrorMessage();
    }

    if(count($errors) == 0) {

        $requestObject = \Kimet\Trade\Entities\Content\RealtyObjectsRequestsTable::createObject()
            ->setUfObjectId($oid)
            ->setUfName($name)
            ->setUfPhone($phone)
            ->setUfEmail($email)
            ->setUfComment($comment)
            ->setUfDatetime(new \Bitrix\Main\Type\DateTime());

        $ownerId = $realtyObject->getDeveloper()->getElement()->getOwner()->getValue();
        if($ownerId) {

            $requestObject->setUfUserId($ownerId);
            $user = UserTable::getList([
                'select' => ['EMAIL'],
                'filter' => ['=ID' => $ownerId]
            ])->fetch();

            if ($user)  $requestObject->setUfUserEmail($user['EMAIL']);
        }

        $requestObject->setUfFromUserId($USER->GetID() > 0 ? $USER->GetID() : null);

        $resultSave = $requestObject->save();
        if($resultSave->isSuccess()) {

            $requestId = $resultSave->getId();

            $response->setParam('message', 'Заявка успешно отправлена');
            $response->setSuccess(true);

            $app = \Kimet\Trade\Application::getInstance();
            $bot = $app->getMaxBotInstance();

            $userIds = \Kimet\Trade\Bots\Max\Helpers\Bot::getManageUserIds();
            foreach ($userIds as $userId) {

                $chatId = \Kimet\Trade\Bots\Max\Helpers\Bot::getChatId($userId);

                $message = "Получена новая заявка на объект *{$realtyObject->getName()}* (ID: {$oid})\n\n";
                $message .= "*Имя:* {$name}\n";
                $message .= "*Телефон:* {$phone}\n";
                if(!empty($email)) $message .= "*Email:* {$email}\n";
                if(!empty($comment)) $message .= "*Комментарий:* {$comment}\n";

                $message .= "Модерация:";

                $questionPrefix = 'realty.request.moderate:' . $requestId;

                $bot->sendMessage(
                    text: $message,
                    chatId: $chatId,
                    attachments: [
                        new InlineKeyboardAttachmentRequest([
                            [new CallbackButton('Да', $questionPrefix . ':yes')],
                            [new CallbackButton('Нет', $questionPrefix . ':no')],
                        ]),
                    ],
                    format: MessageFormat::Markdown
                );
            }

        }

    } else {

        $response->setParam('errors', $errors);
    }

} else {

    $response->setParam('message', 'Проверка на робота не пройдена');
}

$response->output();