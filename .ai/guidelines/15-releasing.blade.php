{{--
    Versioning and release rules. Boost composes them into every agent
    guideline file. The full procedure is "Releasing" in README.md.
--}}
## Versioning and releases

- The version is defined only in `package.json` (`config('app.version')`). Do not add it to `.env` or to code.
- `config('app.commit')` is the short deployed commit (`App\Support\DeployedCommit`): a `REVISION` file, if a deploy writes one, or `.git`. `components/layout/version.blade.php` shows both in the landing and in-game footers; `tests/Feature/AppVersionTest.php` checks them.
- Every user-visible or deployment-relevant change gets an entry under `## [Unreleased]` in `CHANGELOG.md`. Releases follow "Releasing" in `README.md`.
