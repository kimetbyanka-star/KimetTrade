<?php

namespace Kimet\Trade\AI\Router;

use CloudDark\OpenRouter\OpenRouter;

class DeepSeekR1T2Router extends OpenRouter
{
    protected \Bitrix\Iblock\Elements\EO_ElementAIChats $routerObject;

    public function __construct(\Bitrix\Iblock\Elements\EO_ElementAIChats $routerObject) {

        $this->routerObject = $routerObject;
        parent::__construct($routerObject->getToken()->getValue(), $routerObject->getCode());
    }

    public function getId() {

        return $this->routerObject->getId();
    }

    protected function preprocessResponse(string $response)
    {
        $response = json_decode($response);
        return $response;
    }

    public function chat($messages, $stream = false)
    {
        $response = parent::chat($messages, $stream);
        return $this->preprocessResponse($response);
    }

    public function getRouterObject(): \Bitrix\Iblock\Elements\EO_ElementAIChats {

        return $this->routerObject;
    }
}