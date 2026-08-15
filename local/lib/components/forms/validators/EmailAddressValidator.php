<?php

namespace Kimet\Trade\Components\Forms\Validators;

use Kimet\Trade\Components\Forms\AbstractValidator;
use Bitrix\Main\Validation\Validator\EmailValidator;

class EmailAddressValidator extends AbstractValidator {

    public function validate($value): bool {

        $validator = new EmailValidator(false, true);
        return $validator->validate($value)->isSuccess();
    }
}
