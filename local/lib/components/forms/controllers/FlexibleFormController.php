<?php

namespace Kimet\Trade\Components\Forms\Controllers;

use Kimet\Trade\Components\Forms\AbstractFormController;

class FlexibleFormController extends AbstractFormController {

    private array $methods = [];

    public function __construct(\Kimet\Trade\Components\Forms\AbstractForm $form) {
        parent::__construct($form);
    }

    // Регистрация динамических методов
    public function register(string $name, callable $fn): self
    {
        $this->methods[$name] = $fn;
        return $this;
    }

    // Магический вызов методов
    public function __call(string $name, array $args)
    {
        $selfMethod = $name."Action";
        if (isset($this->methods[$name])) {

            $this->form->validate();
            return ($this->methods[$name])(...$args);

        } else if (method_exists($this, $selfMethod)) {

            $this->form->validate();
            return call_user_func_array([$this, $selfMethod], $args);
        }
    }

    protected function success(): bool
    {
        return $this->form->success();
    }
}