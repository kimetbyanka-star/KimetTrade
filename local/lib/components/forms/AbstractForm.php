<?php

namespace Kimet\Trade\Components\Forms;

abstract class AbstractForm
{
    protected array $fields;
    protected \Kimet\Trade\Components\Forms\AbstractFormController $controller;
    protected  string $code;
    protected  string $name;
    protected array $errors;
    protected bool $process = false;

    public function __construct(string $code, string $name) {
        $this->code = $code;
        $this->name = $name;
        $this->fields = [];
        $this->errors = [];
    }

    abstract public static function createInstance(string $code, string $name): self;

    public function addField(\Kimet\Trade\Components\Forms\Types\AbstractTypeField $field): void
    {
        $this->fields[$field->getName()] = $field;
    }

    public function getField(string $name): ?\Kimet\Trade\Components\Forms\Types\AbstractTypeField
    {
        return $this->fields[$name] ?? null;
    }

    public function setFieldValue(string $name, $value): void {
        if(array_key_exists($name, $this->fields)) {
            $this->fields[$name]->setValue($value);
        }
    }

    public function setController(\Kimet\Trade\Components\Forms\AbstractFormController $controller): self
    {
        $this->controller = $controller;
        return $this;
    }

    public function getErrors(): array { return $this->errors; }
    public function addError(string $inputName, string $error): self {
        $this->errors[$inputName][] = $error;
        return $this;
    }
    public function success(): bool {

        return count($this->errors) === 0;
    }

    public function validate(): bool {

        $return = true;
        foreach ($this->fields as $field) {

            if (!$field->validate()) {

                $errors = $field->getErrors();
                foreach ($errors as $error) {
                    $this->addError($field->getName(), $error);
                }
                $return = false;
            }
        }

        return $return;
    }

    protected function valuesFromRequest(): self {

        foreach ($this->fields as $field) $field->valueFromRequest();
        return $this;
    }

    public  function process(): bool
    {
        $this->valuesFromRequest();

        $action = str_replace('Action', '', $this->action());
        if(!empty($this->controller) && !empty($action)) {
            $this->process = true;
            $this->controller->$action();
            return true;
        }

        return false;
    }

    public  function isProcess(): bool
    {
        return $this->process;
    }

    abstract protected function action(): ?string;
    abstract public function serialize(): array;
}