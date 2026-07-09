# Spatie Guidelines

## Preferred Packages
- DTOs: `spatie/laravel-data` when structured payloads help
- Settings: `spatie/laravel-settings` (see `app/Settings`)
- Media: `spatie/laravel-medialibrary`
- Deleted models: `spatie/laravel-deleted-models` via `KeepsDeletedModels` on `BaseModel` and related models
- Permission: use the project’s existing permission stack (`spatie/laravel-permission` + Filament Shield / company team context)
- Compliance auditing: OwenIt Auditing is already integrated on `BaseModel` / key models — prefer it for audit trails rather than inventing a parallel logger

## Rule Of Thumb
- If an already-installed Spatie (or sibling) package solves the problem, use it instead of inventing a custom subsystem.
- Prefer project path generators and media collections already defined on models/services before adding new storage conventions.
