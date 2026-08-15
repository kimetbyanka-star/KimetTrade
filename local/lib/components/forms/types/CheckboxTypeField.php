<?php

namespace Kimet\Trade\Components\Forms\Types;

include_once __DIR__ . '/AbstractTypeField.php';

class CheckboxTypeField extends AbstractTypeField {
    private string $checkedValue;
    private string $uncheckedValue;

    public function __construct(string $name, string $label, bool $value = false, bool $required = false) {
        parent::__construct($name, $label, $value, $required);
        $this->checkedValue = '1';
        $this->uncheckedValue = '0';
        $this->setAttribute('type', 'checkbox');
        $this->setAttribute('value', $this->checkedValue);
    }

    public function setCheckedValue(string $checkedValue): self {
        $this->checkedValue = $checkedValue;
        $this->setAttribute('value', $checkedValue);
        return $this;
    }

    public function isChecked(): bool {
        return $this->value == $this->checkedValue;
    }

    public function validate(): bool {

        // Для checkbox required означает, что он должен быть отмечен
        if ($this->required && !$this->isChecked()) {
            $this->addError("Необходимо отметить поле");
        }

        return empty($this->errors);
    }

    public function getType(): string { return 'checkbox'; }

    public function serialize(): array {

        return [
            'type' => $this->getType(),
            'name' => $this->getName(),
            'required' => $this->isRequired(),
            'title' => $this->getLabel(),
            'value' => $this->getValue(),
            'attributes' => $this->getAttributes()
        ];
    }
}