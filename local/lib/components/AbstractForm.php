<?php

namespace Kimet\Trade\Components;

abstract class AbstractForm
{
    protected array $fields;
    protected string $controller;
    protected  string $code;
    protected  string $name;

    public function __construct(string $code, string $name) {
        $this->code = $code;
        $this->name = $name;
        $this->fields = [];
    }

    abstract public static function createInstance(): self;

    public function addField(string $code, string $name, string $type)
    {
        $this->fields[$code] = new $type($code, $name);
    }

    public function setController(string $controller)
    {
        $this->controller = new $controller($this);
    }
}