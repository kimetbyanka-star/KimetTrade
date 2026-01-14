<?php

namespace Kimet\Trade\Components\Types;

abstract class AbstractType {

    protected string $code;
    protected string $name;
    protected bool $required = false;
    protected bool $readonly = false;

    public function __construct(string $code, string $name, bool $required = false, bool $readonly = false) {
        $this->code = $code;
        $this->name = $name;
        $this->required = $required;
        $this->readonly = $readonly;
    }

    abstract public static function validate(): bool;
}