# Testing Guidelines

## Goal
- Eliminate bugs.

## Parallelism
- Prefer Pest with `--parallel` when the suite supports it reliably in this project.
- Every Pest or PHPUnit invocation should include `--parallel` when running multi-test scopes.
- If a command does not support `--parallel`, use the closest parallel-capable equivalent instead of omitting it without reason.

## References
- [Overview](https://filamentphp.com/docs/5.x/testing/overview)
- [Resources](https://filamentphp.com/docs/5.x/testing/testing-resources)
- [Tables](https://filamentphp.com/docs/5.x/testing/testing-tables)
- [Schemas](https://filamentphp.com/docs/5.x/testing/testing-schemas)
- [Actions](https://filamentphp.com/docs/5.x/testing/testing-actions)
- [Notifications](https://filamentphp.com/docs/5.x/testing/testing-notifications)

## Execution
- Do not run everything by default. Run tests for the area you changed.
- Single file: `./vendor/bin/pest --parallel tests/Feature/ExampleTest.php`
- Directory: `./vendor/bin/pest --parallel tests/Feature`
- Filter: `./vendor/bin/pest --parallel --filter=SomeTestName`
- Browser/Dusk tests live under `tests/Browser` and may need a separate Dusk run.
- Full suite only for final verification or when the change is cross-cutting.

## Coverage
- Prefer targeted coverage of changed behavior over full-suite coverage reports.
- When generating coverage: `./vendor/bin/pest --coverage --parallel`
- Pipe long output when useful: `2>&1 | tee /tmp/out.txt`

## What To Test
- Company isolation for tenant-owned features.
- Ownership invariants (user vs company) on domain models such as `Kod`.
- Actions and Services that orchestrate multi-step work.
- Filament resource authorization and query scoping when resources change.
