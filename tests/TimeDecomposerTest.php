<?php

declare(strict_types=1);

namespace Serhii\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Serhii\Ago\TimeDecomposer;

final class TimeDecomposerTest extends TestCase
{
    private const MINUTE = 60;
    private const HOUR = 3600;
    private const DAY = 86400;

    #[DataProvider('providerForMinuteCount')]
    public function testMinuteCountIsFloored(int $seconds, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum($seconds);
        $this->assertSame($expect, $timeNum->minutes);
    }

    public static function providerForMinuteCount(): array
    {
        return [
            [89, 1],
            [90, 1],
            [119, 1],
            [120, 2],
        ];
    }

    #[DataProvider('providerForHourCount')]
    public function testHourCountIsFloored(int $seconds, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum($seconds);
        $this->assertSame($expect, $timeNum->hours);
    }

    public static function providerForHourCount(): array
    {
        return [
            [self::HOUR + self::MINUTE * 30, 1],
            [self::HOUR + self::MINUTE * 59, 1],
            [self::HOUR * 2, 2],
        ];
    }

    #[DataProvider('providerForDayCount')]
    public function testDayCountIsFloored(int $seconds, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum($seconds);
        $this->assertSame($expect, $timeNum->days);
    }

    public static function providerForDayCount(): array
    {
        return [
            [self::DAY * 3 + self::HOUR * 12, 3],
            [self::DAY * 3 + self::HOUR * 23, 3],
            [self::DAY * 4, 4],
        ];
    }

    #[DataProvider('providerForWeekCount')]
    public function testWeekCountIsFloored(int $seconds, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum($seconds);
        $this->assertSame($expect, $timeNum->weeks);
    }

    public static function providerForWeekCount(): array
    {
        return [
            [self::DAY * 10, 1],
            [self::DAY * 11, 1],
            [self::DAY * 13, 1],
            [self::DAY * 14, 2],
        ];
    }

    #[DataProvider('providerForMonthCount')]
    public function testMonthCountIsFloored(int $days, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum(self::DAY * $days);
        $this->assertSame($expect, $timeNum->months);
    }

    public static function providerForMonthCount(): array
    {
        return [
            [28, 0],
            [29, 0],
            [30, 1],
            [45, 1],
            [59, 1],
            [60, 2],
            [330, 11],
            [359, 11],
            [360, 12],
        ];
    }

    #[DataProvider('providerForYearCount')]
    public function testYearCountIsFloored(int $days, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum(self::DAY * $days);
        $this->assertSame($expect, $timeNum->years);
    }

    public static function providerForYearCount(): array
    {
        return [
            [364, 0],
            [365, 1],
            [548, 1],
            [729, 1],
            [730, 2],
            [1095, 3],
        ];
    }
}
