<?php

namespace Kimet\Trade\Bots\Max\Conversations;

use Kimet\Trade\Application;
use Bitrix\Main\Loader;

abstract class Conversation {

    protected $bot;
    protected $request;
    protected $messageData = null;
    protected $params = [];
    protected ?string $command = null;
    protected ?string $step = 'start';

    public function __construct(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCreatedUpdate $request)
    {
        $this->bot = $bot;
        $this->request = $request;
    }

    public function chatId() {

        return $this->request ? $this->request->message->recipient->chatId : 0;
    }

    public function isCommand(): bool {

        return ($this->command == str_replace("/", "", $this->messageData["UF_MESSAGE"]));
    }

    public function init() {

        $this->messageData = \Kimet\Trade\Bots\Max\Helpers\Bot::getMessageData($this->request);
        $this->params = json_decode($this->messageData['UF_PARAMS'], true);
        $this->step = $this->getParam("step") ?? $this->step;
    }

    public function getParam($code) {

        return $this->params[$code] ?? null;
    }

    public function setParam($code, $value) {

        $this->params[$code] = $value;
    }

    public function getMessageId() {

        return $this->messageData['ID'];
    }

    public function run() {

        if($this->getParam("finished") != true) {

            $step = $this->step;
            $this->$step();
        }
    }

    abstract public function start();

    public function next($step) {

        $this->setParam("step", $step);
        $this->save();
    }

    public function end() {

        $this->setParam("finished", true);
        $this->save();
    }

    protected function save() {

        \Kimet\Trade\Entities\Max\MaxChatMessagesTable::update($this->getMessageId(), [
            "UF_PARAMS" => json_encode($this->params)
        ]);
    }
}