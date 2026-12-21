# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project follows
[Semantic Versioning](https://semver.org/spec/v2.0.0.html). See "Releasing" in `README.md`.

## [Unreleased]

### Added

- The footers of the landing, login and settings pages show the version and the short hash of the deployed commit, for example `v1.1.1 (abc1234)`.
  The version comes only from `package.json` (`config('app.version')`). The hash comes from a `REVISION` file, if a
  deploy writes one, or from `.git` (`config('app.commit')`).
- `GET /health` endpoint for monitoring. See "Health endpoint" in `README.md`.

### Changed

- Node.js 26.15.1 in `.nvmrc`. Composer 2.11 or newer is required, with a 7-day cooldown for new package releases.

### Security

- Security updates for Symfony, Laravel, Guzzle, `ws` and `semver`, and the October 2026 security updates.

## [1.1.1] - 2026-09-30

Maintenance release. The game is unchanged.

### Changed

- The routes can now be cached, which lets `php artisan optimize` run in full. Run `php artisan optimize:clear` and
  then `php artisan optimize` after each deploy.

## [1.1.0] - 2026-09-21

Maintenance release. The game is unchanged.

### Changed

- PHP 8.4 is required.
- Vite builds the assets instead of Laravel Mix. You can delete the old `public/css`, `public/js`, `public/fonts` and
  `public/mix-manifest.json`.

## [1.0.2] - 2023-03-03

First full version, with the landing page and 3 boards (solo and against the computer).

[Unreleased]: https://github.com/scify/game-travelers-laravel/compare/v1.1.1...HEAD
[1.1.1]: https://github.com/scify/game-travelers-laravel/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/scify/game-travelers-laravel/compare/v1.0.2...v1.1.0
[1.0.2]: https://github.com/scify/game-travelers-laravel/releases/tag/v1.0.2
