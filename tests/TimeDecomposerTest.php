<?php

declare(strict_types=1);

namespace Serhii\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Serhii\Ago\TimeDecomposer;

final class TimeDecomposerTest extends TestCase
{
    private const DAY = 86400;

    #[DataProvider('providerForMonthCount')]
    public function testMonthCountDoesNotDependOnCurrentMonth(int $days, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum(self::DAY * $days);
        $this->assertSame($expect, $timeNum->months);
    }

    public static function providerForMonthCount(): array
    {
        return [
            [28, 1],
            [30, 1],
            [45, 1],
            [46, 2],
            [60, 2],
            [330, 11],
            [350, 11],
            [351, 12],
            [365, 12],
        ];
    }

    #[DataProvider('providerForYearCount')]
    public function testYearCountDoesNotDependOnCurrentYear(int $days, int $expect): void
    {
        $timeNum = (new TimeDecomposer())->calculateTimeNum(self::DAY * $days);
        $this->assertSame($expect, $timeNum->years);
    }

    public static function providerForYearCount(): array
    {
        return [
            [365, 1],
            [547, 1],
            [548, 2],
            [913, 2],
            [914, 3],
        ];
    }
}
