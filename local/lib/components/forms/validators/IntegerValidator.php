<?php

namespace Kimet\Trade\Components\Forms\Validators;

use Kimet\Trade\Components\Forms\AbstractValidator;

class IntegerValidator extends AbstractValidator {

    public function validate($value): bool {
        return is_int($value) || (is_string($value) && preg_match('/^\d+$/', $value));
    }
}