<?php

namespace Kimet\Trade\Parsers\WWW\Pyaterochka;

use Kimet\Trade\Connectors\BaseHttpConnector;
use Kimet\Trade\Parsers\BaseParser;
use Kimet\Trade\Helpers\Cookie;

class PyaterochkaProductParser extends BaseParser
{
    function __construct($parseUrl)
    {
        parent::__construct($parseUrl);
    }

    public function execute(): array
    {

        $data = $this->fetch($this->parseUrl);

        var_dump($data); exit;

        return ["content" => $content];
    }

    /**
     * Получает HTML по URL
     *
     * @param string $url
     * @return string
     */
    protected function fetch(string $url): string
    {

        $ch = curl_init('https://magnit.ru/product/1000153898-baton_nareznoy_narez_v_s_400g_p_up_dedovskiy_khleb?shopCode=770011&shopType=express');
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.2; WOW64; rv:17.0) Gecko/20100101 Firefox/17.0');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $content = curl_exec($ch);
        curl_close($ch);

        echo $content;

        return $content;
    }
}