<?php

declare(strict_types=1);

namespace Kimet\Trade\Helpers\System;

/**
 * Заменяет коды вида [PORTFOLIO=123] на блоки InlineWidgetAjaxComponent.
 */
class InlineWidgetCode
{
    // BB-код => data-entity. Новый виджет добавляется одной строкой
    private const CODES = ['PORTFOLIO' => 'portfolio'];

    public static function render(string $html): string
    {
        $pattern = '~(<(?:pre|code)\b.*?</(?:pre|code)>)(*SKIP)(*FAIL)|\[('
            . implode('|', array_keys(self::CODES)) . ')=(\d+)\]~is';

        return preg_replace_callback($pattern, static fn(array $m): string => sprintf(
            '<div data-ajax-component="true" data-entity="%s" data-params="{id: %d}"></div>',
            self::CODES[strtoupper($m[2])],
            (int)$m[3]
        ), $html) ?? $html;
    }
}
