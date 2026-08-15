<?php

namespace Kimet\Trade\Components\Forms\Validators;

use Kimet\Trade\Components\Forms\AbstractValidator;

class RegexValidator extends AbstractValidator {

    protected ?string $pattern = null;

    public function validate($value): bool {
        return preg_match($this->pattern, $value) === 1;
    }

    public function setPattern(?string $pattern ): self {

        $this->pattern = $pattern;
        return $this;
    }
}