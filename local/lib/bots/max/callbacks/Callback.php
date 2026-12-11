<?php

namespace Kimet\Trade\Bots\Max\Callbacks;

use Kimet\Trade\Application;
use Bitrix\Main\Loader;

abstract class Callback
{

    protected $bot;
    protected $request;
    protected $params = [];

    protected $template = "";
    protected $paramTypes = [];

    public function __construct(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request)
    {
        $this->bot = $bot;
        $this->request = $request;
    }

    public function access(): bool {

        return false;
    }

    public function chatId()
    {
        return $this->request ? $this->request->message->recipient->chatId : 0;
    }

    abstract protected function call();

    public function run(): bool {

        $this->params = $this->parse($this->request->callback->payload);
        if($this->params == false) return false;
        if($this->access() == false) {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: 'Доступ запрещен',
            );

            return false;
        }

        $this->call();

        return true;
    }

    protected function parse($str) {

        $pattern = $this->template;
        $types = $this->paramTypes;

        // Заменяем {параметры} на regex с учетом типов
        $regex = preg_replace_callback('/\{([A-Za-z0-9_]+)\}/', function($matches) use ($types) {
            $paramName = $matches[1];
            $type = $types[$paramName] ?? 'string';

            switch ($type) {
                case 'int':
                    $regex = '(\d+)';
                    break;
                case 'bool':
                    $regex = '(yes|no)';
                    break;
                default:
                    $regex = '([^:]+)';
            }

            return '(?P<' . $paramName . '>' . $regex . ')';
        }, $pattern);

        $regex = '/^' . $regex . '$/';

        if (preg_match($regex, $str, $matches)) {

            $result = [];
            foreach ($matches as $key => $value) {
                if (!is_numeric($key)) {
                    // Преобразуем типы
                    if (isset($types[$key]) && $types[$key] === 'int') {
                        $value = (int)$value;
                    } elseif (isset($types[$key]) && $types[$key] === 'bool') {
                        $value = ($value === 'yes');
                    }
                    $result[$key] = $value;
                }
            }

            return $result;
        }

        return false;
    }

    public function getParam($code): string {

        return $this->params[$code] ?? '';
    }

    public function getRequest() {

        return $this->request;
    }
}