<?php

declare(strict_types=1);

namespace Serhii\Ago;

use InvalidArgumentException;

final class Config
{
    public string $lang;

    /**
     * Overwrite default translations with provided translations.
     *
     * @var LangOverwrite[]
     */
    public array $overwrites;

    public readonly bool $hasCustomLang;
    public readonly bool $hasCustomOverwrites;

    /**
     * @see https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes
     *
     * @param string|null $lang Use ISO 639-1 language code.
     * Default is English (Lang::EN).
     *
     * @param LangOverwrite[]|null $overwrites Overwrite default
     * translations.
     */
    public function __construct(string|null $lang = null, array|null $overwrites = null)
    {
        $resolvedLang = $lang ?? Lang::EN;

        if (!Lang::isSupported($resolvedLang)) {
            throw new InvalidArgumentException("[Ago]: Unsupported language: {$resolvedLang}");
        }

        $this->lang = $resolvedLang;
        $this->hasCustomLang = $lang !== null;
        $this->overwrites = $overwrites ?? [];
        $this->hasCustomOverwrites = $overwrites !== null;
    }
}
