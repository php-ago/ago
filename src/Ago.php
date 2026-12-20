<?php

declare(strict_types=1);

namespace Serhii\Ago;

use DateTimeInterface;
use InvalidArgumentException;
use RuntimeException;
use Serhii\Ago\Exceptions\InvalidOptionsException;
use Serhii\Ago\Exceptions\MissingRuleException;
use Serhii\Ago\Loader\LangLoader;
use Serhii\Ago\Loader\RuleLoader;

final class Ago
{
    private readonly Config $config;
    private readonly LangLoader $langLoader;
    private readonly RuleLoader $ruleLoader;
    private readonly TimeDecomposer $timeDecomposer;

    public function __construct(Config|null $config = null)
    {
        $this->config = $config !== null ? clone $config : new Config();
        $this->langLoader = new LangLoader(__DIR__ . '/../resources/lang');
        $this->ruleLoader = new RuleLoader(__DIR__ . '/../resources');
        $this->timeDecomposer = new TimeDecomposer();
    }

    /**
     * Takes date string, Unix timestamp, or DateTimeInterface and returns
     * converted and translated date.
     *
     * @throws MissingRuleException
     * @throws InvalidOptionsException
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function trans(int|string|DateTimeInterface $date, Option ...$options): string
    {
        $dateTime = match (true) {
            is_int($date) => $date,
            is_string($date) => strtotime($date),
            $date instanceof DateTimeInterface => $date->getTimestamp(),
        };

        if ($dateTime === false) {
            throw new InvalidArgumentException('[Ago]: Invalid date format');
        }

        return $this->handle($dateTime, $options);
    }

    /**
     * @param Option[] $options
     *
     * @throws MissingRuleException
     * @throws InvalidOptionsException
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    private function handle(int $dateTime, array $options): string
    {
        $this->validateOptions($options);

        [$timeInSec, $isUpcoming] = $this->computeTimeDifference($dateTime);
        $langSet = $this->langLoader->load($this->config->lang);

        if (!empty($this->config->overwrites)) {
            $langSet->applyOverwrites($this->config);
        }

        if ($timeInSec < 60 && $this->isEnabled(Option::ONLINE, $options)) {
            return $langSet->online;
        }

        if ($timeInSec < 60 && $this->isEnabled(Option::JUST_NOW, $options)) {
            return $langSet->justNow;
        }

        [$langForm, $timeNum] = $this->findLangForm($langSet, $timeInSec);

        $timeUnit = $this->computeTimeUnit($langForm, $timeNum);
        $suffix = $this->computeSuffix($langSet, $options, $isUpcoming);

        return $this->mergeFinalOutput($timeNum, $timeUnit, $suffix, $langSet);
    }

    private function mergeFinalOutput(int $timeNum, string $timeUnit, string $suffix, LangSet $langSet): string
    {
        $finalOutput = str_replace(
            ['{timeUnit}', '{num}', '{ago}'],
            [$timeUnit, (string) $timeNum, $suffix],
            $langSet->format,
        );

        return trim($finalOutput);
    }

    /**
     * @return array{int,bool}
     *
     * @throws InvalidArgumentException
     */
    private function computeTimeDifference(int $dateTime): array
    {
        $now = time();

        if ($dateTime < PHP_INT_MIN + $now) {
            throw new InvalidArgumentException('[Ago]: Timestamp is out of supported range');
        }

        $diff = $now - $dateTime;

        if ($diff < 0) {
            return [-$diff, true];
        }

        return [$diff, false];
    }

    /**
     * @param Option[] $options
     */
    private function computeSuffix(LangSet $langSet, array $options, bool $isUpcoming): string
    {
        if ($isUpcoming) {
            return '';
        }

        if ($this->isEnabled(Option::NO_SUFFIX, $options) || $this->isEnabled(Option::UPCOMING, $options)) {
            return '';
        }

        return $langSet->ago;
    }

    /**
     * @return array{LangForm,int}
     */
    private function findLangForm(LangSet $langSet, int $timeInSec): array
    {
        $timeNum = $this->timeDecomposer->calculateTimeNum($timeInSec);

        return match (true) {
            $timeInSec < 60 => [$langSet->second, $timeNum->seconds],
            $timeNum->minutes < 60 => [$langSet->minute, $timeNum->minutes],
            $timeNum->hours < 24 => [$langSet->hour, $timeNum->hours],
            $timeNum->days < 7 => [$langSet->day, $timeNum->days],
            $timeNum->weeks < 4 => [$langSet->week, $timeNum->weeks],
            $timeNum->years === 0 => [$langSet->month, max(1, min($timeNum->months, 11))],
            default => [$langSet->year, $timeNum->years],
        };
    }

    /**
     * @throws MissingRuleException
     */
    private function computeTimeUnit(LangForm $langForm, int $timeNum): string
    {
        $form = $this->timeUnitForm($timeNum);
        $matchedForm = $langForm->{$form};

        return is_string($matchedForm) ? $matchedForm : $langForm->other;
    }

    /**
     * @throws MissingRuleException
     */
    private function timeUnitForm(int $timeNum): string
    {
        $rule = $this->identifyGrammarRules($timeNum);

        return match (true) {
            $rule->zero => 'zero',
            $rule->one => 'one',
            $rule->few => 'few',
            $rule->two => 'two',
            $rule->many => 'many',
            default => 'other',
        };
    }

    /**
     * @throws MissingRuleException
     */
    private function identifyGrammarRules(int $timeNum): Rule
    {
        $rules = $this->ruleLoader->load($timeNum);
        $lang = $this->config->lang;

        foreach ($rules as $languages => $rule) {
            if (str_contains($languages, $lang)) {
                return $rule;
            }
        }

        throw new MissingRuleException($lang);
    }

    /**
     * @param Option[] $options
     */
    private function isEnabled(Option $option, array $options): bool
    {
        return in_array($option, haystack: $options, strict: true);
    }

    /**
     * @param Option[] $options
     *
     * @throws InvalidOptionsException
     */
    private function validateOptions(array $options): void
    {
        if ($this->isEnabled(Option::JUST_NOW, $options) && $this->isEnabled(Option::ONLINE, $options)) {
            $msg = '[Ago]: Option JUST_NOW and ONLINE are incompatible. Use only one of them';
            throw new InvalidOptionsException($msg);
        }
    }
}
