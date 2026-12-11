<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

exit;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\RunningMode\Webhook;
use SergiX44\Nutgram\Conversations\Conversation;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use Kimet\Trade\Bots\Telegram\Helpers\Bot;

global $logger;

$app = \Kimet\Trade\Application::getInstance();
$logger = $app->getLogger();
try {

    /*$logger->info('Telegram bot request', [
        'body' => file_get_contents('php://input')
    ]);*/

    $bot = $app->getNutgramInstance();

    $bot->beforeApiRequest(function (Nutgram $bot, array $request, string $endpoint) {

        Bot::beforeRequest($bot, $request, $endpoint);
        return $request;
    });

    $bot->onCommand('attachUser', \Kimet\Trade\Bots\Telegram\Conversations\AttachUserConversation::class);

    $bot->onCommand('help', function (Nutgram $bot) {

        $dataCommand = [
            "/attachUser - привязать пользователя к чату",
            "/help - помощь по командам",
        ];

        $bot->sendMessage(implode("\n", $dataCommand));
    });

    $bot->onCommand('chatId', function (Nutgram $bot) {

        $bot->sendMessage('Chat ID: '.$bot->chatId());
    });

    $bot->onCallbackQueryData('estimation.question:{TASKID}:{YN}', \Kimet\Trade\Bots\Telegram\Manager\News\EstimationCallback::class);

    $bot->onException(function (Nutgram $bot, Throwable $exception) {
        $bot->sendMessage('[onApiException] '.$exception::class. ' => ' . $exception->getMessage());
    });

    $bot->onApiError(function (Nutgram $bot, TelegramException $exception) {
        $bot->sendMessage('[onApiError] '.$exception::class. ' => ' . $exception->getMessage());
    });

    $bot->setRunningMode(Webhook::class);
    $bot->run();

} catch (\Exception $e) {

    $logger->error('Telegram bot error', [
        'message' => $e->getMessage(),
        'trace' => str_replace('\\\/', '/', $e->getTraceAsString())
    ]);
}

?>