# Development Guidelines

## Tooling and Scope
- Run tools such as Pint, PHPStan, and Pest only on the paths you changed.
- Prefer project-local binaries: `./vendor/bin/pest`, `./vendor/bin/phpstan`, `./vendor/bin/rector`, `./vendor/bin/pint`.
- Do not open style-only PRs.
- Never run Pint or PHPStan repo-wide "just to be safe" when a path-scoped run is enough.
- Do not add or commit machine-specific launcher files or symlinks such as `php-local`; personal PHP/Herd wrappers belong in local shell config, not the repository.
- Keep tracked agent and MCP config repo-safe. Local credential files (`.env`, `auth.json`) must stay ignored and never be committed.
- Do not commit absolute home-directory paths, personal `SITE_PATH` values, or other machine-specific local tool wiring.

## Code Conventions
- Prefer Laravel-native helpers, collections, and the service container when the framework already provides the right abstraction.
- Use modern PHP 8.4+ features and explicit typing.
- Prefer `declare(strict_types=1);` to match existing app files.
- Use `CarbonImmutable` or other immutable date/time objects wherever possible; avoid mutable `Carbon` unless you have a strong reason.
- Keep business logic out of controllers and models. Put orchestration in Actions; put reusable collaborators in Services.
- Use SOLID principles, and introduce repositories or factories only when they improve clarity.

## Naming
- Classes: `PascalCase`.
- Methods and variables: `camelCase`.
- Constants: `SCREAMING_SNAKE`.
- Database tables and columns: `snake_case`.
- Boolean names: `is_`, `has_`, `can_`.

## Compatibility Policy
- Breaking changes are allowed when they improve the system. Backward compatibility is not required unless a task explicitly asks for it.
