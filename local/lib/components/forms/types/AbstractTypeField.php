<?php

namespace Kimet\Trade\Components\Forms\Types;

abstract class AbstractTypeField {

    protected string $name;
    protected string $label;
    protected $value;
    protected $valueFromRequest;
    protected bool $required;
    protected array $attributes;
    protected array $errors;

    protected array $validators = [];

    public function __construct(string $name, string $label, $value = null, bool $required = false) {
        $this->name = $name;
        $this->label = $label;
        $this->value = $value;
        $this->required = $required;
        $this->attributes = [];
        $this->errors = [];
    }

    public function getName(): string { return $this->name; }
    public function getLabel(): string { return $this->label; }
    public function getValue() { return $this->value; }
    public function getRequestValue() { return $this->valueFromRequest; }
    public function setValue($value): self { $this->value = $value; return $this; }
    public function isRequired(): bool { return $this->required; }
    public function getErrors(): array { return $this->errors; }
    public function addError(string $error): self { $this->errors[] = $error; return $this; }

    public function setAttribute(string $key, string $value): self {
        $this->attributes[$key] = $value;
        return $this;
    }

    public function getAttribute(string $key): ?string {
        return $this->attributes[$key] ?? null;
    }

    public function getAttributes(): array { return $this->attributes; }

    public function getType(): string { return ''; }

    public function valueFromRequest(): self
    {
        if(array_key_exists($this->name, $_REQUEST)) $this->valueFromRequest = $_REQUEST[$this->name];
        return $this;
    }

    public function addValidator(\Kimet\Trade\Components\Forms\AbstractValidator $validator): self {
        $this->validators[] = $validator;
        return $this;
    }

    abstract public function validate(): bool;
    abstract public function serialize(): array;
}