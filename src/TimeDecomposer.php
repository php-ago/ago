<?php

declare(strict_types=1);

namespace Serhii\Ago;

final class TimeDecomposer
{
    private const MINUTE = 60;
    private const HOUR = self::MINUTE * 60;
    private const DAY = self::HOUR * 24;
    private const WEEK = self::DAY * 7;
    private const MONTH = self::DAY * 30;
    private const YEAR = self::DAY * 365;

    public function calculateTimeNum(int $timeInSec): TimeNumber
    {
        return new TimeNumber(
            seconds: $timeInSec,
            minutes: (int) floor($timeInSec / self::MINUTE),
            hours: (int) floor($timeInSec / self::HOUR),
            days: (int) floor($timeInSec / self::DAY),
            weeks: (int) floor($timeInSec / self::WEEK),
            months: (int) floor($timeInSec / self::MONTH),
            years: (int) floor($timeInSec / self::YEAR),
        );
    }
}
