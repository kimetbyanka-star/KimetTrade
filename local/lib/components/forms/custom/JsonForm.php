<?php

namespace Kimet\Trade\Components\Forms\Custom;

use Kimet\Trade\Components\Forms\AbstractForm;

class JsonForm extends AbstractForm
{
    protected string $action = "";
    protected string $selector = "";
    protected string $successMessage = "";
    protected string $callbackJsFunction = "";

    public static function createInstance(string $code, string $name): self
    {

        $form = new self($code, $name);
        return $form;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): void
    {
        $this->action = $action;
    }

    public function getSelector(): string
    {
        return $this->selector;
    }

    public function setSelector(string $selector): void
    {
        $this->selector = $selector;
    }

    protected function action(): ?string
    {
        return $this->getField('action')->getRequestValue();
    }

    public function serialize(): array {

        $return = [
            'selector' => $this->getSelector(),
            'url' => $this->getAction(),
            'inputs' => [],
            'errors' => [],
            'success' => $this->success(),
            'process' => $this->isProcess(),
            'successMessage' => $this->getSuccessMessage()
        ];

        if($this->getCallbackJsFunction()) $return['callbackJsFunction'] = $this->getCallbackJsFunction();

        foreach ($this->fields as $field) {
            $return['inputs'][$field->getName()] = $field->serialize();
        }

        foreach ($this->errors as $code => $error) {

            if(!array_key_exists($code, $this->fields)) $return['errors'][] = $error;
        }

        return $return;
    }

    public function setSuccessMessage(string $message): self
    {
        $this->successMessage = $message;
        return $this;
    }

    public function getSuccessMessage(): string {
        return $this->successMessage;
    }

    public function setCallbackJsFunction(string $callbackJsFunction): self
    {
        $this->callbackJsFunction = $callbackJsFunction;
        return $this;
    }

    public function getCallbackJsFunction(): string
    {
        return $this->callbackJsFunction;
    }
}