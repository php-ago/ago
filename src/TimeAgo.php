<?php

declare(strict_types=1);

namespace Serhii\Ago;

use DateTimeInterface;
use InvalidArgumentException;
use RuntimeException;
use Serhii\Ago\Exceptions\InvalidOptionsException;
use Serhii\Ago\Exceptions\MissingRuleException;

/**
 * Static singleton facade over {@see Ago}.
 *
 * Holds process-wide mutable configuration. In long-running PHP workers
 * (FrankenPHP, RoadRunner, Swoole, Laravel Octane), prefer creating an
 * immutable {@see Ago} instance per request or explicitly calling
 * {@see TimeAgo::reconfigure()} at request boundaries, including error paths.
 */
final class TimeAgo
{
    private static ?self $instance = null;

    private Config $config;
    private Ago $ago;

    private function __construct()
    {
        $this->config = new Config();
        $this->ago = new Ago($this->config);
    }

    public static function singleton(): self
    {
        return self::$instance ??= new self();
    }

    /**
     * Takes date string and returns converted and translated date
     *
     * @throws MissingRuleException
     * @throws InvalidOptionsException
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public static function trans(int|string|DateTimeInterface $date, Option ...$options): string
    {
        return self::singleton()->ago->trans($date, ...$options);
    }

    public static function configure(Config $config): void
    {
        $inst = self::singleton();

        if ($config->hasCustomLang) {
            $inst->config->lang = $config->lang;
        }

        if ($config->hasCustomOverwrites) {
            $inst->config->overwrites = array_merge($inst->config->overwrites, $config->overwrites);
        }

        $inst->ago = new Ago($inst->config);
    }

    public static function reconfigure(Config|null $config = null): void
    {
        $inst = self::singleton();
        $inst->config = $config !== null ? clone $config : new Config();
        $inst->ago = new Ago($inst->config);
    }
}
