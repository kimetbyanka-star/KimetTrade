<?php

namespace Kimet\Trade\Tasks\Products;

use Kimet\Trade\Application;

abstract class SyncTask
{
    protected array $data = [];
    protected array $options = [];
    protected array $errors = [];
    function __construct($data = [], $options = [])
    {
        $this->data = $data;
        $this->options = $options;
    }

    abstract public function execute(): bool;

    protected function error($string) {

        $this->errors[] = $string;
    }

    public function isError(): bool
    {
        return count($this->errors) > 0;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getOption($code): ?string
    {
        return $this->options["params"][$code];
    }
}