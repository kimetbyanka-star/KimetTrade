<?php

namespace Kimet\Trade\Parsers\WWW\Rbk;

use Kimet\Trade\Connectors\BaseHttpConnector;
use Kimet\Trade\Parsers\BaseParser;
use Nesk\Puphpeteer\Puppeteer;
use Nesk\Rialto\Data\JsFunction;

class RbkDetailParser extends BaseParser
{
    function __construct($parseUrl)
    {
        parent::__construct($parseUrl);
    }

    public function execute(): array
    {

        $data = $this->fetch($this->parseUrl);

        if(preg_match_all('/<p class="paragraph">.*?<\/p>/iu', $data, $regs))
            $content = trim(implode("\n", $regs[0]));

        /*$dom = new \DOMDocument();
        @$dom->loadHTML($data);
        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' article__text ') and contains(concat(' ', normalize-space(@class), ' '), ' article__text_free ')]");
        $contentNode =  $nodes->item(0);
        if (!$contentNode) {

            $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' story-header__text ')]");
            $contentNode =  $nodes->item(0);
        }

        $pNodes = $contentNode->getElementsByTagName('p');
        $paragraphs = [];
        foreach ($pNodes as $p) {
            $text = trim($p->textContent);
            if ($text !== '') {
                $paragraphs[] = $dom->saveHTML($p);
            }
        }

        $content = trim(implode("\n", $paragraphs));*/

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
        $puppeteer = new Puppeteer;

        $browser = $puppeteer->launch();
        $page = $browser->newPage();
        $page->goto($url, [
            'waitUntil' => 'domcontentloaded'
        ]);
        $content = $page->content();

        $browser->close();

        return $content;
    }
}