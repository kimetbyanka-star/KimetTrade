<?php

namespace Kimet\Trade\Tasks;

use Kimet\Trade\Application;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Requests\InlineKeyboardAttachmentRequest;
use BushlanovDev\MaxMessengerBot\Models\Attachments\Buttons\Inline\CallbackButton;
use BushlanovDev\MaxMessengerBot\Enums\MessageFormat;

abstract class BaseTask
{
    static protected $tasksHlblockId = 5;
    static protected $tasksEntityClass = null;

    protected array $data = [];
    protected AMQPStreamConnection $connection;
    protected $channel;
    protected $queueTask = null;
    protected $typeTask = null;

    function __construct($data = [])
    {
        $this->data = $data;
        $this->init();
    }

    protected function init()
    {
        $this->initSettings();
        $this->connection = new AMQPStreamConnection(
            Application::getEnvConfigParam("queues-broker.host"),
            Application::getEnvConfigParam("queues-broker.port"),
            Application::getEnvConfigParam("queues-broker.user"),
            Application::getEnvConfigParam("queues-broker.password"));

        $this->channel = $this->connection->channel();

        self::getTasksEntityClass();
    }

    protected function initSettings() {

    }

    static public function getTasksEntityClass()
    {
        if(is_null(self::$tasksEntityClass))
            self::$tasksEntityClass = \Kimet\Trade\Entities\Helpers\HighloadIBlock::getEntityClass("Tasks");

        return self::$tasksEntityClass;
    }

    protected function startRecord($queue, $type, $entityId)
    {

        $fields = [
            'UF_QUEUE' => $queue,
            'UF_TYPE' => $type,
            'UF_ENTITY_ID' => $entityId,
            'UF_B_ERROR' => false,
            'UF_PROCESSED' => false,
            'UF_DATETIME_INIT' => new \Bitrix\Main\Type\DateTime(),
        ];

        $result = self::$tasksEntityClass::add($fields);

        return $result->getId();
    }

    protected function closeRecord()
    {
        $taskId = $this->getParam("task_id");
        if($taskId > 0) {

            $fields = [
                'UF_B_ERROR' => false,
                'UF_PROCESSED' => true,
                'UF_DATETIME_PROCESSED' => new \Bitrix\Main\Type\DateTime(),
            ];

            self::$tasksEntityClass::update($taskId, $fields);
        }
    }

    abstract public function execute(): bool;

    public function queueTask($queue, $type, $data, $createRecord = false, $own = true): bool
    {
        if($createRecord) {

            $taskID = $this->startRecord($queue, $type, $data["id"] ?? null);

            if ($own) $this->setParam("task_id", $taskID);
            $data["params"]["task_id"] = $taskID;
        }

        $data['timestamp'] = time();
        $data['script_name'] = '|'.$_SERVER["SCRIPT_FILENAME"];

        $msg = new AMQPMessage(json_encode($data));
        $this->channel->basic_publish($msg, $queue, $type);
        return true;
    }

    public function destroy(): void
    {
        $this->closeRecord();
        $this->channel->close();
        $this->connection->close();
    }

    public function getParams()
    {
        return $this->data["params"] ?? $null;
    }

    public function getParam(string $key, $default = null)
    {
        return $this->data["params"][$key] ?? $default;
    }

    public function setParam(string $key, $value = null)
    {
        $this->data["params"][$key] = $value;
    }
    public function getData()
    {
        return $this->data["data"] ?? null;
    }

    public function existUnprocessedTasks($nowOld = null) {

        $filter = [
            'UF_QUEUE' => $this->queueTask,
            'UF_TYPE' => $this->typeTask,
            'UF_PROCESSED' => 'N'
        ];

        $formDatetime = new \Bitrix\Main\Type\DateTime();
        if($nowOld) {

            $formDatetime->add($nowOld);
            $filter['<UF_DATETIME_INIT'] = $formDatetime;
        }

        $existActiveQuestions = self::getTasksEntityClass()::getList([
            'select' => ['ID'],
            'filter' => $filter
        ])->fetchAll();

        return count($existActiveQuestions) ? true : false;
    }

    public function getLastUnprocessedTask() {

        $filter = [
            'UF_QUEUE' => $this->queueTask,
            'UF_TYPE' => $this->typeTask,
            'UF_PROCESSED' => 'N'
        ];

        return self::getTasksEntityClass()::getList([
            'select' => ['*'],
            'filter' => $filter,
            'order' => ['UF_DATETIME_INIT' => 'ASC']
        ])->fetchObject();
    }

    public function reinitTask(\EO_Tasks $task)
    {
        $fields = [
            'UF_QUEUE' => $task->getUfQueue(),
            'UF_TYPE' => $task->getUfType(),
            'UF_ENTITY_ID' => $task->getUfEntityId(),
            'UF_B_ERROR' => false,
            'UF_PROCESSED' => false,
            'UF_DATETIME_INIT' => new \Bitrix\Main\Type\DateTime(),
            'UF_PARAM_0' => $task->getUfParam_0(),
            'UF_PARAM_1' => $task->getUfParam_1(),
        ];

        $result = self::getTasksEntityClass()::add($fields);

        if($result) {

            $task->setUfProcessed(true);
            $task->set('UF_B_ERROR', true);
            $task->setUfDatetimeProcessed(new \Bitrix\Main\Type\DateTime());
            $task->setUfMessage("reinit");
            $task->save();
        }

        return $result;
    }

    public function getTask($entityId, $params = []) {

        $arFilter = [
            'UF_QUEUE' => $this->queueTask,
            'UF_TYPE' => $this->typeTask,
            'UF_ENTITY_ID' => $entityId
        ];

        foreach ($params as $key => $value) {

            $arFilter["UF_PARAM_$key"] = $value;
        }

        return self::getTasksEntityClass()::getList([
            'select' => ['*'],
            'filter' => $arFilter
        ])->fetchObject();
    }

    public function newTask($entityId, $params = [])
    {
        $fields = [
            'UF_QUEUE' => $this->queueTask,
            'UF_TYPE' => $this->typeTask,
            'UF_ENTITY_ID' => $entityId,
            'UF_B_ERROR' => false,
            'UF_PROCESSED' => false,
            'UF_DATETIME_INIT' => new \Bitrix\Main\Type\DateTime()
        ];

        foreach ($params as $key => $value) {

            $fields["UF_PARAM_$key"] = $value;
        }

        return self::getTasksEntityClass()::add($fields);
    }

    protected function sendMessageInTelegramBot(string $message, int $chatId) {

        $app = \Kimet\Trade\Application::getInstance();
        $bot = $app->getNutgramInstance();

        $bot->sendMessage(
            text: $message,
            chat_id: $chatId
        );
    }

    protected function sendMessageInMaxBot(string $message, int $chatId) {

        $app = \Kimet\Trade\Application::getInstance();
        $bot = $app->getMaxBotInstance();

        $bot->sendMessage(
            text: $message,
            chatId: $chatId
        );
    }

    protected function sendMessageInTelegramBotYN(string $message, int $chatId, string $questionPrefix) {

        $app = \Kimet\Trade\Application::getInstance();
        $bot = $app->getNutgramInstance();

        $bot->sendMessage(
            text: $message,
            chat_id: $chatId,
            reply_markup: InlineKeyboardMarkup::make()
                ->addRow(
                    InlineKeyboardButton::make('Да', callback_data: $questionPrefix . ':yes'),
                    InlineKeyboardButton::make('Нет', callback_data: $questionPrefix . ':no')
                )
        );
    }

    protected function sendMessageInMaxBotYN(string $message, int $chatId, string $questionPrefix) {

        $app = \Kimet\Trade\Application::getInstance();
        $bot = $app->getMaxBotInstance();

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

    protected function sendMessageInTelegramBotManagers(string $message) {

        $userIds = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getManageUserIds();
        foreach ($userIds as $userId) {

            $chatId = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getChatId($userId);

            $this->sendMessageInTelegramBot(
                message: $message,
                chatId: $chatId
            );
        }
    }

    protected function sendMessageInMaxBotManagers(string $message) {

        $userIds = \Kimet\Trade\Bots\Max\Helpers\Bot::getManageUserIds();
        foreach ($userIds as $userId) {

            $chatId = \Kimet\Trade\Bots\Max\Helpers\Bot::getChatId($userId);

            $this->sendMessageInMaxBot(
                message: $message,
                chatId: $chatId
            );
        }
    }

    protected function sendMessageInTelegramBotYN2Managers(string $message, $task) {

        $userIds = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getManageUserIds();
        foreach ($userIds as $userId) {

            $chatId = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getChatId($userId);

            $this->sendMessageInTelegramBotYN(
                message: $message,
                chatId: $chatId,
                questionPrefix: $this->typeTask . ':' . $task->getId()
            );
        }
    }

    protected function sendMessageInMaxBotYN2Managers(string $message, $task) {

        $userIds = \Kimet\Trade\Bots\Max\Helpers\Bot::getManageUserIds();
        foreach ($userIds as $userId) {

            $chatId = \Kimet\Trade\Bots\Max\Helpers\Bot::getChatId($userId);

            $this->sendMessageInMaxBotYN(
                message: $message,
                chatId: $chatId,
                questionPrefix: $this->typeTask . ':' . $task->getId()
            );
        }
    }
}