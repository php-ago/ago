<?php

declare(strict_types=1);

namespace Serhii\Tests\Loader;

use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Serhii\Ago\Config;
use Serhii\Ago\Lang;
use Serhii\Ago\LangSet;
use Serhii\Ago\Loader\LangLoader;
use Serhii\Ago\TimeAgo;
use Serhii\Tests\TestCase;

final class LangLoaderTest extends TestCase
{
    #[DataProvider('providerForSupportedLanguages')]
    public function testLoadsAllSupportedLanguages(string $lang): void
    {
        $loader = new LangLoader(__DIR__ . '/../../resources/lang');
        $this->assertInstanceOf(LangSet::class, $loader->load($lang));
    }

    public static function providerForSupportedLanguages(): array
    {
        return array_map(static fn (string $lang): array => [$lang], Lang::SUPPORTED);
    }

    #[DataProvider('providerForUnsupportedLanguages')]
    public function testRejectsUnsupportedLanguage(string $lang): void
    {
        $loader = new LangLoader(__DIR__ . '/../../resources/lang');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("[Ago]: Unsupported language: {$lang}");

        $loader->load($lang);
    }

    public static function providerForUnsupportedLanguages(): array
    {
        return [
            ['invalid'],
            [''],
            ['../rules'],
            ['en/../ru'],
            ['/etc/passwd'],
            ['EN'],
        ];
    }

    public function testRejectsInvalidLangSetOnConfig(): void
    {
        $config = new Config(lang: Lang::EN);
        $config->lang = '../rules';

        TimeAgo::reconfigure($config);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('[Ago]: Unsupported language: ../rules');

        TimeAgo::trans('-1 minute');
    }
}
