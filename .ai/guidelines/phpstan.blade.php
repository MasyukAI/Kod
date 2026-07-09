# PHPStan Guidelines

## Baseline
- Project config is `phpstan.neon` (Larastan), currently level 5, paths under `app/`.
- Prefer analysing changed paths when possible: `./vendor/bin/phpstan analyse path/to/File.php`.
- Full app analysis: `./vendor/bin/phpstan analyse` (uses `phpstan.neon`).

## Rules
- Respect `phpstan.neon`.
- Do not add new `ignoreErrors` entries unless root-cause fixes are exhausted.
- Prefer real fixes over suppression.
- If a method is provided at runtime (macros, package mixins), fix analysis narrowly rather than deleting the call site.

## Verification
- Run PHPStan on touched code before declaring done when types or public APIs changed.
