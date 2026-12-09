<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;
use BushlanovDev\MaxMessengerBot\Api;
use BushlanovDev\MaxMessengerBot\Enums\UpdateType;
use BushlanovDev\MaxMessengerBot\Models\Updates\BotStartedUpdate;
use BushlanovDev\MaxMessengerBot\Models\Updates\MessageCreatedUpdate;
use BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate;
use Kimet\Trade\Bots\Max\Helpers\Bot;

global $logger;

$conversations = [
    "attachUser" => \Kimet\Trade\Bots\Max\Conversations\AttachUserConversation::class
];

$callbacks = [
    "estimationNews" => \Kimet\Trade\Bots\Max\Callbacks\News\EstimationCallback::class,
    "requestRealty" => \Kimet\Trade\Bots\Max\Callbacks\Realty\RequestModerateCallback::class,
    "requestIdea" => \Kimet\Trade\Bots\Max\Callbacks\Ideas\RequestModerateCallback::class
];


$app = \Kimet\Trade\Application::getInstance();
$logger = $app->getLogger();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    LocalRedirect("/", false, "301 Moved permanently");
    die();
}

try {

    $bot = $app->getMaxBotInstance();

    /*$bot->subscribe(
        url: 'https://mercadoor.ru/bots/max/bot.e8f87cdb-4f17-42e8-b339-7ca8f39ff5e6.php',
        secret: Application::getEnvConfigParam('max-bot.token'),
        updateTypes: [],
    );*/

    $dispatcher = $bot->getUpdateDispatcher();

    $dispatcher->onCommand('/help', function (MessageCreatedUpdate $update, Api $api) {

        Bot::beforeMessageCreatedRequest($api, $update, 'command');

        $dataCommand = [
            "/attachUser - привязать пользователя к чату",
            "/help - помощь по командам",
        ];

        $api->sendMessage(
            chatId: $update->message->recipient->chatId,
            text: implode("\n", $dataCommand),
        );
    });

    $dispatcher->onCommand('/chatId', function (MessageCreatedUpdate $update, Api $api) {

        Bot::beforeMessageCreatedRequest($api, $update, 'command');

        $api->sendMessage(
            chatId: $update->message->recipient->chatId,
            text: 'Chat ID: '.$update->message->recipient->chatId
        );
    });

    foreach ($conversations as $command => $class) {

        $dispatcher->onCommand('/'.$command, function (MessageCreatedUpdate $update, Api $api) use ($command, $class) {

            Bot::beforeMessageCreatedRequest($api, $update, 'command');

            $conversation = new $class($api, $update);
            $conversation->init();
            $conversation->run();
        });
    }

    $dispatcher->onMessageCreated(function (MessageCreatedUpdate $update, Api $api) use ($conversations) {

        Bot::beforeMessageCreatedRequest($api, $update, 'conversation');

        foreach ($conversations as $command => $class) {

            $conversation = new $class($api, $update);
            $conversation->init();

            if($conversation->isCommand()) {
                $conversation->run();
                break;
            }
        }
    });

    $dispatcher->onMessageCallback(function (MessageCallbackUpdate $update, Api $api) use ($callbacks) {

        global $logger;

        Bot::beforeMessageCallbackRequest($api, $update, 'callback');

        //$logger->error('Max bot callback error', []);

        foreach ($callbacks as $command => $class) {

            $callback = new $class($api, $update);
            if($callback->run()) break;
        }
    });

    $dispatcher->addHandler(UpdateType::BotStarted, function (BotStartedUpdate $update, Api $api) {

        Bot::beforeStartedRequest($api, $update);

        $api->sendMessage(
            chatId: $update->chatId,
            text: 'Бот Mercadoor успешно запущен!'
        );
    });

    $handler = $bot->createWebhookHandler(Application::getEnvConfigParam('max-bot.token'));
    $handler->handle();

} catch (\Exception $e) {

    $logger->error('Max bot error', [
        'message' => $e->getMessage(),
        'trace' => str_replace('\\\/', '/', $e->getTraceAsString())
    ]);
}

?>