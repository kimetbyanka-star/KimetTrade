<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\Validation\Validator\EmailValidator;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Requests\InlineKeyboardAttachmentRequest;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Buttons\Inline\CallbackButton;
use BushlanovDev\MaxMessengerBot\Enums\MessageFormat;

$secret = Application::getEnvConfigParam('google.captcha.secretKey');
$token  = $_POST['g-recaptcha-response'] ?? '';

$title = $_POST['title'] ? trim($_POST['title']) : '';
$content = $_POST['content'] ? trim($_POST['content']) : '';

$developerId = false;
$objectId = false;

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

    $errors = [];

    $titleValidator = (new \Kimet\Trade\Components\Forms\Validators\RegexValidator("Заголовок может содержать только буквы, цифры и пробелы"))->setPattern("/^[,.0-9a-zA-Zа-яА-ЯёЁ\s]+$/u");
    if($titleValidator->validate($title) === false) $errors["title"] = $titleValidator->getErrorMessage();

    if(mb_strlen($content) < 40) $errors["content"] = "Содержание должно быть не менее 40 символов";

    if(count($errors) == 0) {

        $params = [
            "max_len"               => 255,
            "change_case"           => "L",
            "replace_space"         => "-",
            "replace_other"         => "-",
            "delete_repeat_replace" => true,
        ];
        $code = mb_strtolower(\CUtil::translit($title, 'ru', $params));

        $ideaObject = \Kimet\Trade\Entities\Content\IdeasElementTable::createObject();
        $ideaObject->setName($title)->setCode($code)
            ->setDetailText($content)
            ->setActive(true)
            ->setOwner(\Bitrix\Main\Engine\CurrentUser::get()->getId())
            ->setVotes(0)
            ->setStatus(Application::getEnvConfigParam('content.ideas.status.consideration'));

        $resultSave = $ideaObject->save();

        if ($resultSave->isSuccess()) {

            $requestId = $resultSave->getId();

            $response->setParam('message', 'Идея успешно отправлена');
            $response->setSuccess(true);

            $app = \Kimet\Trade\Application::getInstance();
            $bot = $app->getMaxBotInstance();

            $userIds = \Kimet\Trade\Bots\Max\Helpers\Bot::getManageUserIds();
            foreach ($userIds as $userId) {

                $chatId = \Kimet\Trade\Bots\Max\Helpers\Bot::getChatId($userId);

                $message = "Получена новая идея\n\n *{$ideaObject->getName()}* (ID: {$requestId})\n\n";
                $message .= "*Содержание:* {$ideaObject->getDetailText()}\n\n";

                $message .= "Модерация:";

                $questionPrefix = 'idea.request.consideration:' . $requestId;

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

} else $response->setParam('message', 'Проверка на робота не пройдена');

$response->output();