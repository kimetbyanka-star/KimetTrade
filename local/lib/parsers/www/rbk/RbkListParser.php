<?php

namespace Kimet\Trade\Parsers\WWW\Rbk;

use Kimet\Trade\Connectors\BaseHttpConnector;
use Kimet\Trade\Parsers\BaseParser;

class RbkListParser extends BaseParser
{
    function __construct($parseUrl)
    {
        parent::__construct($parseUrl);
    }

    public function execute(): array
    {

        $data = json_decode($this->fetch($this->parseUrl), true);
        var_dump($data);
        return $data ?? [];
    }

    /**
     * Получает HTML по URL
     *
     * @param string $url
     * @return string
     */
    protected function fetch(string $url): string
    {
        $options = [
            'http' => [
                'header' => "User-Agent: Mozilla/5.0\r\n"
            ]
        ];
        $context = stream_context_create($options);
        $content = file_get_contents($url, false, $context);

        return $content;
    }
}