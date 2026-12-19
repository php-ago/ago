<?php

declare(strict_types=1);

namespace Serhii\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Serhii\Ago\Config;
use Serhii\Ago\Lang;

final class ConfigTest extends TestCase
{
    #[DataProvider('providerForUnsupportedLanguages')]
    public function testThrowsExceptionForUnsupportedLanguage(string $lang): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("[Ago]: Unsupported language: {$lang}");

        new Config(lang: $lang);
    }

    public static function providerForUnsupportedLanguages(): array
    {
        return [
            ['invalid'],
            [''],
            ['../rules'],
            ['../../src/Lang'],
            ['en/../ru'],
            ['/etc/passwd'],
            ['EN'],
        ];
    }

    #[DataProvider('providerForSupportedLanguages')]
    public function testAcceptsSupportedLanguage(string $lang): void
    {
        $config = new Config(lang: $lang);

        $this->assertSame($lang, $config->lang);
        $this->assertTrue($config->hasCustomLang);
    }

    public static function providerForSupportedLanguages(): array
    {
        return array_map(static fn (string $lang): array => [$lang], Lang::SUPPORTED);
    }

    public function testDefaultsToEnglishWhenLangIsNull(): void
    {
        $config = new Config();

        $this->assertSame(Lang::EN, $config->lang);
        $this->assertFalse($config->hasCustomLang);
    }

    public function testLangSetRejectsTraversalPath(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('[Ago]: Unsupported language: ../rules');

        Lang::set('../rules');
    }
}
