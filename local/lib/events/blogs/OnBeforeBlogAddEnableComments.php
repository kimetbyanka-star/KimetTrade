<?php

namespace Kimet\Trade\Events\Blogs;

class OnBeforeBlogAddEnableComments
{
    public static function execute(&$arFields): bool {

        return true;
    }
}