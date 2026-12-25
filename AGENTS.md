# AGENTS.md

## Setup

- Install project dependencies with `composer install` from the repository root.
- Install documentation generator dependencies with `composer install` from `build/`.

## Validation

- Run the test suite with `php vendor/bin/phpunit -c phpunit.xml`.
- Run static analysis with `sh build/phpstan.sh`. It runs both configs, `phpstan.neon` and the PHP 7-targeted `phpstan-php7.neon`, and CI runs the same script. PHPStan is not part of the committed root `require-dev` set: the first run installs it outside of the repository, so `composer.json` stays unchanged. Several checkouts and agents can use it at the same time.
- The installation stays at the version of the first run, and CI always takes the newest one. If CI reports something that the local run does not, delete `${XDG_CACHE_HOME:-$HOME/.cache}/phpstan-ascii/install` and run the script again. The result cache of PHPStan is separate and never needs to be deleted for this.
- After changing PHP code, run PHPUnit and `sh build/phpstan.sh` before wrapping up.

## Performance Comparison

- Use `PORTABLE_ASCII_RUN_PERFORMANCE_TESTS=1 ./vendor/bin/phpunit --filter PerformanceRegressionTest` to collect the benchmark profile for the current worktree.
- When comparing the current `ASCII.php` against `master`, back up the current file first, e.g. `cp src/voku/helper/ASCII.php /tmp/portable-ascii-ASCII.php.backup`.
- Then run the benchmark twice:
  1. once with the current `ASCII.php`
  2. once after temporarily restoring only `src/voku/helper/ASCII.php` from `master`
- Restore the file from the backup copy after the `master` run instead of restoring from `HEAD`.
- Do it this way because `ASCII.php` may contain important unstaged local edits. A temporary `git restore --source master --worktree -- src/voku/helper/ASCII.php` is fine for the comparison run, but restoring from `HEAD` afterwards can silently discard local uncommitted performance fixes. Restoring from the backup gives a byte-for-byte return to the original local file.
- Use the `portable-ascii performance profile` block from PHPUnit for the actual comparison.
- Do not assume `master` will pass the current benchmark thresholds. The comparison may still be valid even if the `master` run fails an assertion, as long as the benchmark profile was printed.

## Documentation

- `README.md` is generated. Do not edit the generated API section by hand.
- Regenerate it from the repository root with `php build/generate_docs.php`, after `composer install --working-dir=build`. The generator version is pinned in `build/composer.lock`, and the CI job `readme` fails when `README.md` is outdated.
- Edit the text around the API section in `build/docs/base.md`, not in `README.md`: the next regeneration overwrites `README.md`.
- The generator reads `build/docs/base.md` and `src/voku/helper/ASCII.php`.

## Generated data

- All files in `src/voku/helper/data/` (`ascii_*.php`) are generated. Never edit them by hand.
- Edit the readable sources in `build/by_languages.php`, `build/extras_by_languages.php`, `build/compositions.php`, or `build/word_rules.php` (and `build/generate_devanagari_map.php` / `build/generate_ckb_sequences.php` for `hi`/`ckb`), then run `php build/generate_data.php`. `GeneratedDataTest` fails while any generated file is outdated.
- Keep data files as plain array literals (no closures, loops or `array_map()`), so OPcache can store them as immutable arrays.
- See `build/README.md` for details on all build scripts.

## Transliteration banks

- The Unicode banks (`x*.php`) live in `voku/portable-ascii-mapping-data`, not in this repository. `ASCII::to_transliterate()` must keep working without that package (opt-out via root `replace`); `tests/MappingDataOptOutTest.php` covers that mode and runs in CI's `tests-without-mapping-data` job.

## Notes

- Keep changes focused and minimal.
- When updating public ASCII APIs, regenerate `README.md` if the API documentation changes.
