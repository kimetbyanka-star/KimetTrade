<?php

namespace Kimet\Trade\Components\Forms;

use Kimet\Trade\Components\AbstractForm;

class ProfileForm extends AbstractForm
{
    public static function createInstance(): self {

        $form = new self("profileForm", "Редактирование профиля");
        $form->addField("firstName", "Имя", \Kimet\Trade\Components\Types\TextType::class);
        $form->addField("secondName", "Отчество", \Kimet\Trade\Components\Types\TextType::class);
        $form->addField("lastName", "Фамилия", \Kimet\Trade\Components\Types\TextType::class);
        $form->addField("email", "Email", \Kimet\Trade\Components\Types\EmailType::class);

        $form->setController(\Kimet\Trade\Components\Controllers\ProfileFormController::class);

        return $form;
    }
}