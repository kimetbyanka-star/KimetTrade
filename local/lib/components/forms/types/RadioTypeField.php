<?php

namespace Kimet\Trade\Components\Forms\Types;

include_once __DIR__ . '/ChoiceTypeField.php';

class RadioTypeField extends ChoiceTypeField {
    public function __construct(string $name, string $label, array $options, $value = null, bool $required = false) {
        parent::__construct($name, $label, $options, $value, $required, false);
    }

    public function validate(): bool {

        if ($this->required && empty($this->getRequestValue())) {
            $this->addError("Необходимо выбрать опцию в поле '{$this->label}'");
        }

        if (!empty($this->getRequestValue()) && !isset($this->options[$this->getRequestValue()])) {
            $this->addError("Выбрано недопустимое значение в поле '{$this->label}'");
        }

        return empty($this->errors);
    }

    public function getType(): string { return 'radio'; }
}
