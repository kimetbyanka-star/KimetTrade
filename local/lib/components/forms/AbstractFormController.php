<?php

namespace Kimet\Trade\Components\Forms;

abstract class AbstractFormController
{
    protected \Kimet\Trade\Components\Forms\AbstractForm $form;

    public function __construct(\Kimet\Trade\Components\Forms\AbstractForm $form) {

        $this->form = $form;
    }
}