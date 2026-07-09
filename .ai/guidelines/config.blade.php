# Config Guidelines

## Key Discipline
- Keep config keys minimal. If a key is defined but never read, remove it.
- Prefer opinionated defaults over excessive `env()` usage. Use env vars only for secrets or deploy-time values.
- Comments should be section headers only; inline comments are only for non-obvious values.

## Location
- Application config lives in `config/*.php`.
- Read config with `config('file.key')` or `Config::get(...)`. Do not hardcode env reads outside config files.

## Section Order
- Prefer a consistent section order for new or rewritten config files: Database -> Credentials/API -> Defaults -> Features/Behavior -> Integrations -> HTTP -> Webhooks -> Cache -> Logging.
- Filament-related config: Navigation -> Tables -> Features -> Resources when those sections apply.

## Verification
- Find config reads: `rg -n -- "config\\('" app config`
- Prefer deleting unused keys rather than leaving dead configuration behind.
