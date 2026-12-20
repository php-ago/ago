<?php

declare(strict_types=1);

namespace Serhii\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;
use Serhii\Ago\Ago;
use Serhii\Ago\Config;
use Serhii\Ago\Exceptions\InvalidOptionsException;
use Serhii\Ago\Lang;
use Serhii\Ago\LangForm;
use Serhii\Ago\LangOverwrite;
use Serhii\Ago\Option;
use Serhii\Ago\TimeAgo;

final class AgoTest extends TestCase
{
    public function testFormatsDateWithDefaultEnglishConfig(): void
    {
        $ago = new Ago();
        $this->assertSame('5 minutes ago', $ago->trans('-5 minutes'));
    }

    public function testFormatsDateWithCustomLangAndOverwrites(): void
    {
        $ago = new Ago(new Config(
            lang: Lang::EN,
            overwrites: [
                new LangOverwrite(
                    lang: Lang::EN,
                    format: '{num}{timeUnit}',
                    day: new LangForm(other: 'd', one: 'd'),
                ),
            ],
        ));

        $this->assertSame('2d', $ago->trans('-2 days'));
    }

    public function testInstancesAreIsolatedFromEachOtherAndStaticFacade(): void
    {
        $enAgo = new Ago(new Config(lang: Lang::EN));

        $ruAgo = new Ago(new Config(
            lang: Lang::RU,
            overwrites: [
                new LangOverwrite(lang: Lang::RU, ago: 'тому'),
            ],
        ));

        Lang::set(Lang::DE);

        $this->assertSame('5 minutes ago', $enAgo->trans('-5 minutes'));
        $this->assertSame('5 минут тому', $ruAgo->trans('-5 minutes'));
        $this->assertSame('Vor 5 Minuten', TimeAgo::trans('-5 minutes'));
    }

    public function testAcceptsTimestampAndDateTimeInterface(): void
    {
        $ago = new Ago(new Config(lang: Lang::EN));

        $this->assertSame('2 minutes ago', $ago->trans(time() - 120));
        $this->assertSame('3 minutes ago', $ago->trans(new DateTimeImmutable('-3 minutes')));
    }

    public function testSupportsOptionsAndDoesNotLeakUpcomingStateAcrossCalls(): void
    {
        $ago = new Ago(new Config(lang: Lang::EN));

        $this->assertSame('Online', $ago->trans('-30 seconds', Option::ONLINE));
        $this->assertSame('Just now', $ago->trans('-30 seconds', Option::JUST_NOW));
        $this->assertSame('3 minutes', $ago->trans('-3 minutes', Option::NO_SUFFIX));
        $this->assertSame('11 minutes', $ago->trans('+11 minutes'));
        $this->assertSame('5 minutes ago', $ago->trans('-5 minutes'));
    }

    public function testIncompatibleOptionsThrowInvalidOptionsException(): void
    {
        $ago = new Ago();

        $this->expectException(InvalidOptionsException::class);
        $ago->trans('-30 seconds', Option::ONLINE, Option::JUST_NOW);
    }

    public function testInvalidDateThrowsInvalidArgumentException(): void
    {
        $ago = new Ago();

        $this->expectException(InvalidArgumentException::class);
        $ago->trans('not a valid date');
    }

    public function testExtremePastTimestampThrowsInvalidArgumentException(): void
    {
        $ago = new Ago();

        $this->expectException(InvalidArgumentException::class);
        $ago->trans(PHP_INT_MIN);
    }

    public function testRejectsInvalidLangMutatedOnConfigBeforeConstruction(): void
    {
        $config = new Config(lang: Lang::EN);
        $config->lang = '../rules';
        $ago = new Ago($config);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('[Ago]: Unsupported language: ../rules');

        $ago->trans('-1 minute');
    }

    public function testMutatingConfigAfterConstructionDoesNotAffectInstance(): void
    {
        $config = new Config(lang: Lang::EN);
        $ago = new Ago($config);

        $config->lang = Lang::RU;
        $config->overwrites = [new LangOverwrite(lang: Lang::EN, ago: 'changed')];

        $this->assertSame('5 minutes ago', $ago->trans('-5 minutes'));
    }
}
