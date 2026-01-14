<?php

namespace Kimet\Trade\Components;

abstract class AbstractFormController
{
    protected \Kimet\Trade\Components\AbstractForm $form;

    public function __construct(\Kimet\Trade\Components\AbstractForm $form) {

        $this->form = $form;
    }
    abstract public function process(): bool;
}