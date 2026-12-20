<?php

declare(strict_types=1);

namespace Serhii\Ago;

final class Lang
{
    public const string EN = 'en'; // English
    public const string RU = 'ru'; // Russian
    public const string UK = 'uk'; // Ukrainian
    public const string NL = 'nl'; // Dutch
    public const string DE = 'de'; // German
    public const string ZH = 'zh'; // Chinese

    public const array SUPPORTED = [
        self::EN,
        self::RU,
        self::UK,
        self::NL,
        self::DE,
        self::ZH,
    ];

    public static function isSupported(string $lang): bool
    {
        return in_array($lang, self::SUPPORTED, true);
    }

    /**
     * @see https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes
     *
     * Set the language by passing ISO 639-1 language code like 'ru', 'en',
     * etc. It's recommended to use constants from this class to set the language
     * like Lang::RU, Lang::EN, Lang::DE, etc.
     * Default is English (Lang::EN).
     *
     */
    public static function set(string $lang): void
    {
        TimeAgo::configure(new Config(lang: $lang));
    }
}
