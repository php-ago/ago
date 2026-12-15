<?php

declare(strict_types=1);

namespace Serhii\Ago;

final class TimeDecomposer
{
    private const MINUTE = 60;
    private const HOUR = self::MINUTE * 60;
    private const DAY = self::HOUR * 24;
    private const WEEK = self::DAY * 7;

    // Average Gregorian month/year lengths
    // (365.2425 days / 12 and 365.2425 days)
    private const MONTH = 2_629_746;
    private const YEAR = self::MONTH * 12;

    public function calculateTimeNum(int $timeInSec): TimeNumber
    {
        return new TimeNumber(
            seconds: $timeInSec,
            minutes: (int) floor($timeInSec / self::MINUTE),
            hours: (int) floor($timeInSec / self::HOUR),
            days: (int) floor($timeInSec / self::DAY),
            weeks: (int) floor($timeInSec / self::WEEK),
            months: (int) round($timeInSec / self::MONTH),
            years: (int) round($timeInSec / self::YEAR),
        );
    }
}
