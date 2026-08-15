<?php

namespace Kimet\Trade\Components\Forms\Validators;

use Kimet\Trade\Components\Forms\AbstractValidator;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\Format;

class PhoneValidator extends AbstractValidator {

    public function validate($value): bool {

        $parser = Parser::getInstance();
        $phone = $parser->parse($value);
        return $phone->isValid() ? true : false;
    }
}