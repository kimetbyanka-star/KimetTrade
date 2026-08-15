<?php

namespace Kimet\Trade\Components\Forms\Types;

class TextTypeField extends AbstractTypeField {

    private string $type;
    private ?string $placeholder;
    private ?int $maxLength;
    private ?string $pattern;

    public function __construct(string $name, string $label, string $type = 'text', $value = null, bool $required = false) {
        parent::__construct($name, $label, $value, $required);
        $this->type = $type;
        $this->placeholder = null;
        $this->maxLength = null;
        $this->pattern = null;
        $this->setAttribute('type', $type);
    }

    public function setPlaceholder(string $placeholder): self {
        $this->placeholder = $placeholder;
        $this->setAttribute('placeholder', $placeholder);
        return $this;
    }

    public function setMaxLength(int $maxLength): self {
        $this->maxLength = $maxLength;
        $this->setAttribute('maxlength', (string)$maxLength);
        return $this;
    }

    public function setPattern(string $pattern): self {
        $this->pattern = $pattern;
        $this->setAttribute('pattern', $pattern);
        return $this;
    }

    public function getType(): string { return $this->type; }

    public function validate(): bool {

        if ($this->required && empty($this->getRequestValue())) {
            $this->addError("Поле обязательно для заполнения");
        }

        if ($this->maxLength && strlen($this->getRequestValue()) > $this->maxLength) {
            $this->addError("Поле не должно превышать {$this->maxLength} символов");
        }

        foreach ($this->validators as $validator) {

            if(!$validator->validate($this->getRequestValue()))
                $this->addError($validator->getErrorMessage());
        }

        return empty($this->errors);
    }

    public function serialize(): array {

        return [
            'type' => $this->getType(),
            'name' => $this->getName(),
            'required' => $this->isRequired(),
            'title' => $this->getLabel(),
            'value' => $this->getValue(),
            'attributes' => $this->getAttributes(),
            'errors' => $this->getErrors()
        ];
    }
}