<?php

namespace Kimet\Trade\Parsers;

abstract class BaseParser
{
    protected string $parseUrl;

    function __construct($parseUrl)
    {
        $this->parseUrl = $parseUrl;
    }

    abstract public function execute(): array;
    abstract protected function fetch(string $url): string;

}