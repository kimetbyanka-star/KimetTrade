<?php

namespace Kimet\Trade\Helpers\System;

use \Bitrix\Main\Type\DateTime;

class DateInterval {

    protected DateTime $startDatetime;
    protected DateTime $finishDatetime;

    function __construct(DateTime $startDatetime, DateTime $finishDatetime) {

        $this->startDatetime = $startDatetime;
        $this->finishDatetime = $finishDatetime;
    }

    public function show(): string
    {

        $return = '';
        $diffMonths = $this->diffMonths();
        $diffDays = $this->diffDays();
        $diffHours = $this->diffHours();
        $diffMinutes = $this->diffMinutes();

        if($diffMonths >= 12) {

            $years = floor($diffMonths / 12);
            $return .= $years . ' ' . self::plural($years, ['год', 'года', 'лет']) . ' ';
            $diffMonths = $diffMonths % 12;
            $return .= $diffMonths . ' ' . self::plural($diffMonths, ['месяц', 'месяца', 'месяцев']) ;
            $return .= ' назад';

        } else if($diffMonths > 0) {

            $return .= $diffMonths . ' ' . self::plural($diffMonths, ['месяц', 'месяца', 'месяцев']);
            $return .= ' назад';

        } else if($diffDays > 0) {

            $return .= $diffDays . ' ' . self::plural($diffDays, ['день', 'дня', 'дней']);
            $return .= ' назад';

        } else if($diffHours > 0) {

            $return .= $diffHours . ' ' . self::plural($diffHours, ['час', 'часа', 'часов']);
            $return .= ' назад';

        } else if($diffMinutes > 0) {

            $return .= $diffMinutes . ' ' . self::plural($diffMinutes, ['минута', 'минуты', 'минут']);
            $return .= ' назад';

        } else $return = "Сейчас";

        return $return;
    }

    public static function plural($number, $titles)
    {
        $cases = [2, 0, 1, 1, 1, 2];
        return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
    }

    public function diffMonths(): int
    {
        $start = new \DateTime($this->startDatetime->toString());
        $end = new \DateTime($this->finishDatetime->toString());
        $diff = $start->diff($end);
        $yearsInMonths = $diff->format('%r%y') * 12;
        $months = $diff->format('%r%m');
        $totalMonths = $yearsInMonths + $months;

        return $totalMonths;
    }

    public function diffDays(): int {

        $diffSeconds = $this->diffSeconds();
        return $diffSeconds / (60 * 60 * 24);
    }

    public function diffHours(): int {

        $diffSeconds = $this->diffSeconds();
        return $diffSeconds / (60 * 60);
    }

    public function diffMinutes(): int {

        $diffSeconds = $this->diffSeconds();
        return $diffSeconds / 60;
    }

    public function diffSeconds(): int {

        $startTimestamp = $this->startDatetime->getTimestamp();
        $finishTimestamp = $this->finishDatetime->getTimestamp();
        return abs($finishTimestamp - $startTimestamp);
    }
}