# Database Guidelines

## Primary Keys
- Prefer `uuid('id')->primary()` for new primary keys (match existing domain tables).
- Use `HasUuids` on the corresponding Eloquent models.

## Foreign Key Columns
- Prefer `foreignUuid('col')` for UUID foreign-key columns.
- Index foreign keys that are used for lookups and scoping (`company_id`, `user_id`, `kod_id`, and similar).

## Integrity Rules
- Prefer application-level integrity over new database cascades when adding domain behavior.
- Avoid introducing new `cascadeOnDelete()` / `cascadeOnUpdate()` unless there is a clear, reviewed reason and sibling tables already do the same.
- Enforce cascades and related cleanup in models, Actions, and services when that is the existing pattern.

## Migrations
- Keep migrations safe and idempotent where practical.
- Name migrations descriptively; put them under `database/migrations`.
- Match column naming already used in the schema (`company_id`, `user_id`, timestamps, boolean `is_*` flags).

## Verification
- Review new migrations for accidental cross-tenant data structures (missing `company_id` / ownership columns when the table is company-scoped).
- Search recent migrations for unexpected cascades: `rg -n -- "cascadeOnDelete\\(|constrained\\(" database/migrations`
