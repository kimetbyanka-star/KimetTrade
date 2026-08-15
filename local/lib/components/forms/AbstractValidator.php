<?php

namespace Kimet\Trade\Components\Forms;

abstract class AbstractValidator {

    protected string $errorMessage;

    public function __construct(string $errorMessage) {
        $this->errorMessage = $errorMessage;
    }

    abstract public function validate($value): bool;

    public function getErrorMessage(): string {
        return $this->errorMessage;
    }
}