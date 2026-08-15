<?php

namespace Kimet\Trade\Components\Forms\Types;

include_once __DIR__ . '/ChoiceTypeField.php';
class CheckboxMultipleTypeField extends ChoiceTypeField {
    public function __construct(string $name, string $label, array $options, array $value = [], bool $required = false) {
        parent::__construct($name, $label, $options, $value, $required, true);
        $this->setAttribute('name', $name . '[]');
    }

    public function validate(): bool {

        if ($this->required && empty($this->getRequestValue())) {
            $this->addError("Необходимо выбрать хотя бы одну опцию");
        }

        if (!empty($this->getRequestValue())) {
            if (!is_array($this->getRequestValue())) {
                $this->addError("Некорректные данные");
            } else {
                foreach ($this->getRequestValue() as $val) {
                    if (!isset($this->options[$val])) {
                        $this->addError("Выбрано недопустимое значение '{$val}'");
                        break;
                    }
                }
            }
        }

        return empty($this->errors);
    }

    public function getType(): string { return 'checkbox'; }
}