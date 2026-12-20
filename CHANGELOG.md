# Release Notes

## v5.0.0 (2026-12-20)

[Full Upgrade Guide](https://php-ago.serhiicho.com/5.x/upgrade).

- 💥 BREAKING CHANGE! Drop support for PHP `8.1` and `8.2` (requires PHP `^8.3`).
- 💥 BREAKING CHANGE! Unsupported language codes now throw `InvalidArgumentException` in `Config` instead of triggering a deprecation. Closes [#69](https://github.com/php-ago/ago/issues/69) by [@SerhiiCho](https://github.com/SerhiiCho).
- 💥 BREAKING CHANGE! Remove `Option::RESET_CONF`. Use `TimeAgo::reconfigure()` or the new immutable `Ago` class instead.
- ✨ Add immutable `Ago` class for instance-scoped configuration in long-running PHP workers, with `TimeAgo` delegating to it as a static facade. Closes [#61](https://github.com/php-ago/ago/issues/61) by [@SerhiiCho](https://github.com/SerhiiCho).

## v4.3.6 (2026-12-16)

- 🐛 Fix Russian and Ukrainian plural forms for numbers ending in 11-14 (like 111-114). Closes [#62](https://github.com/php-ago/ago/issues/62) by [@SerhiiCho](https://github.com/SerhiiCho).
- 🐛 Throw `InvalidArgumentException` instead of `TypeError` for timestamps too far in the past to fit in an integer difference. Closes [#64](https://github.com/php-ago/ago/issues/64) by [@SerhiiCho](https://github.com/SerhiiCho).
- 🐛 Round down months and years instead of rounding to the nearest whole number (using 30-day months and 365-day years), matching minutes, hours, days, and weeks. Closes [#65](https://github.com/php-ago/ago/issues/65) by [@SerhiiCho](https://github.com/SerhiiCho).

## v4.3.5 (2026-12-15)

- 🐛 Reject unsupported language codes in `LangLoader` before loading translation files, preventing path traversal via `require`, and emit a deprecation notice in `Config` (will throw in v5.0.0). Closes [#60](https://github.com/php-ago/ago/issues/60) by [@SerhiiCho](https://github.com/SerhiiCho).
- 🐛 Month and year counts no longer depend on the current month or leap year. Fixed average Gregorian lengths are used now, so the same time span always gives the same result. Closes [#63](https://github.com/php-ago/ago/issues/63) by [@SerhiiCho](https://github.com/SerhiiCho).

## v4.3.4 (2026-12-02)

- 🐛 CI now runs checks on all PHP versions. Before, it was running all of them only on the same version.

## v4.3.3 (2026-11-23)

- 🐛 Setting a translation overwrite to '' had no effect, so you couldn't blank out a word such as the suffix. Closes [#66](https://github.com/php-ago/ago/issues/66) by [@OpenDeernet](https://github.com/OpenDeernet).

## v4.3.2 (2026-11-18)

- 🧑‍💻 Moved repository from Codeberg to GitHub

## v4.3.1 (2026-09-29)

- 💻 Changed documentation URL to https://php-ago.serhiicho.com

## v4.3.0 (2026-08-10)

- 🧑‍💻 Moved repository from GitHub to Codeberg

## v4.2.0 (2025-11-26)

- ✨ Added support for PHP 8.5

## v4.1.0 (2025-06-18)

- 💻 Added Container Engines (like Podman and Docker) support to the project

## v4.0.1 (2025-01-18)

- 🐛 Bug fix with incorrect days in a year

## v4.0.0 (2024-12-11)

> 🚀 [Upgrade Guide from v3 to v4](https://php-ago.serhiicho.com/4.x/upgrade)

- Breaking changes
  - ⚠️ Drop support for PHP `7.1`, `7.2`, `7.3`, `7.4`, `8.0`
  - ⚠️ The `Option` class is now an enum type
  - ⚠️ Remove second parameter from `Serhii\TimeAgo\Lang::set()` method, which was `$overwrites`. Now, overwrites are defined through the configuration
- Improvements
  - ♻️ Codebase refactoring and cleanup
  - 🧑‍💻 Remove `InvalidDateFormatException` exception that was thrown from `TimeAgo::trans()` in the version `3`
  - ✨ Added support for PHP 8.4
  - ✨ Added new option `Option::RESET_CONF` to reset the configuration to default values
  - 🧑‍💻 Added `configure` and `reconfigure` methods to the `TimeAgo` class, you can read about them in the [documentation](https://php-ago.serhiicho.com/v4/configurations#configuration-options)
  - 🧑‍💻 Improve time calculation including leap years
  - 🇨🇳 Add Chinese Simplified language support

## [Release Notes 3.x](.forgejo/CHANGELOG_3x.md)

## [Release Notes 2.x](.forgejo/CHANGELOG_2x.md)

## [Meaning of Emojis in Changelog](.forgejo/EMOJIS.md)
