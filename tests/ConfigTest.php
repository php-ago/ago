<?php

declare(strict_types=1);

namespace Serhii\Tests;

// use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Serhii\Ago\Config;
use Serhii\Ago\Lang;

final class ConfigTest extends TestCase
{
    // This deprecation will be replaced with an exception in v5.0.0
    // #[DataProvider('providerForUnsupportedLanguages')]
    // public function testThrowsExceptionForUnsupportedLanguage(string $lang): void
    // {
    //     $this->expectException(InvalidArgumentException::class);
    //     new Config(lang: $lang);
    // }

    #[DataProvider('providerForUnsupportedLanguages')]
    public function testTriggersDeprecationForUnsupportedLanguage(string $lang): void
    {
        $deprecation = $this->captureDeprecation(static fn () => new Config(lang: $lang));

        $this->assertSame(
            "[Ago]: Unsupported language '{$lang}' is deprecated and will throw an exception in v5.0.0",
            $deprecation,
        );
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

    // This deprecation will be replaced with an exception in v5.0.0
    // public function testLangSetRejectsTraversalPath(): void
    // {
    //     $this->expectException(InvalidArgumentException::class);
    //     Lang::set('../rules');
    // }

    public function testLangSetTriggersDeprecationForTraversalPath(): void
    {
        $deprecation = $this->captureDeprecation(static fn () => Lang::set('../rules'));

        $this->assertSame(
            "[Ago]: Unsupported language '../rules' is deprecated and will throw an exception in v5.0.0",
            $deprecation,
        );
    }

    private function captureDeprecation(callable $callback): ?string
    {
        $message = null;

        set_error_handler(static function (int $severity, string $msg) use (&$message): bool {
            if ($severity !== E_USER_DEPRECATED) {
                return false;
            }

            $message = $msg;

            return true;
        });

        try {
            $callback();
        } finally {
            restore_error_handler();
        }

        return $message;
    }
}
