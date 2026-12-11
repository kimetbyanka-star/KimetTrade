<?php

namespace Kimet\Trade\Bots\Max\Callbacks\Ideas;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;
use Kimet\Trade\Bots\Max\Callbacks\Callback;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/bots/max/callbacks/Callback.php";

class RequestModerateCallback extends Callback {

    public function __construct(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request)
    {
        parent::__construct($bot, $request);

        $this->template = "idea\.request\.consideration\:{REQID}\:{YN}";
        $this->paramTypes = ['REQID' => 'int', 'YN' => 'bool'];

    }

    public function access(): bool {

        if(\Kimet\Trade\Bots\Max\Helpers\Bot::initCallbackChat($this->getRequest()))
            return \Kimet\Trade\Bots\Max\Helpers\Bot::isManagerChat();

        return false;
    }

    protected function call(): void
    {
        $reqID = $this->getParam("REQID");
        $yn = $this->getParam("YN");

        $requestObject = \Kimet\Trade\Entities\Content\IdeasElementTable::getList([
            'select' => ['ID', 'NAME', 'STATUS'],
            'filter' => ['ID' => $reqID]
        ])->fetchObject();

        if($requestObject) {

            if($requestObject->getStatus()->getValue() != Application::getEnvConfigParam('content.ideas.status.consideration')) {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Запрос уже обработан',
                );

            } else {

                if($yn == true) {

                    $requestObject->setStatus(Application::getEnvConfigParam('content.ideas.status.queue'));

                } else {

                    $requestObject->setStatus(Application::getEnvConfigParam('content.ideas.status.cancel'));
                }

                $requestObject->save();

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Спасибо!'
                );
            }

        } else {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: 'Запрос не найден',
            );
        }
    }
}