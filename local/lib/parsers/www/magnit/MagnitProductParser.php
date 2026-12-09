<?php

namespace Kimet\Trade\Parsers\WWW\Magnit;

use Kimet\Trade\Connectors\BaseHttpConnector;
use Kimet\Trade\Parsers\BaseParser;
use Kimet\Trade\Helpers\Cookie;

class MagnitProductParser extends BaseParser
{
    function __construct($parseUrl)
    {
        parent::__construct($parseUrl);
    }

    public function execute(): array
    {

        $price = 0.0;
        $multiplicity = 0.0;
        $unit = null;

        $data = $this->fetch($this->parseUrl);

        $dom = new \DOMDocument();
        @$dom->loadHTML($data);
        $xpath = new \DOMXPath($dom);

        $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' product-details-price__current ')]");
        $contentNode =  $nodes->item(0);
        if($contentNode) $price = floatval($contentNode->textContent);

        $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' product-details-parameters-list__item ')]");
        foreach ($nodes as $node) {

            $textNodes = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), 'pl-text')]", $node);

            $label = trim($textNodes->item(0)?->textContent);
            $value = trim($textNodes->item(1)?->textContent);

            if(preg_match('/^Объем, (.+?)$/iu', trim($label), $matches)) {

                $unit = $matches[1];
                $multiplicity = floatval($value);
                break;

            } else if(preg_match('/^Вес, (.+?)$/iu', trim($label), $matches)) {

                $unit = $matches[1];
                $multiplicity = floatval($value);
                break;
            }
        }

        return [
            "price" => $price,
            "multiplicity" => $multiplicity,
            "unit" => $unit
        ];
    }

    /**
     * Получает HTML по URL
     *
     * @param string $url
     * @return string
     */
    protected function fetch(string $url): string
    {
        //$proxy = '127.0.0.1:9050';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.2; WOW64; rv:17.0) Gecko/20100101 Firefox/17.0');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        //curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
        //curl_setopt($ch, CURLOPT_PROXY, $proxy);
        $content = curl_exec($ch);
        curl_close($ch);
        
        return $content;
    }
}