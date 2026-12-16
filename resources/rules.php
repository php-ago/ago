<?php

declare(strict_types=1);

use Serhii\Ago\Rule;

/**
 * @return array<string,Rule>
 */
return static function (int $num): array {
    $end = $num % 10;
    $lastTwo = $num % 100;
    $isTeen = $lastTwo >= 11 && $lastTwo <= 14;

    return [
        'en,nl,de' => new Rule(
            zero: $num === 0,
            one: $num === 1,
            two: $num === 2,
            few: $num > 1,
            many: $num > 1,
        ),
        'ru,uk' => new Rule(
            zero: $num === 0,
            one: $end === 1 && !$isTeen,
            two: $num === 2,
            few: $end >= 2 && $end <= 4 && !$isTeen,
            many: $isTeen || $end === 0 || $end >= 5,
        ),
        'zh' => new Rule(),
    ];
};
