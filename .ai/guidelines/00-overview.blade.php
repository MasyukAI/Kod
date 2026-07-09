# AI Guidelines Overview (Application Contract)

These files are intentionally split by concern for easier maintenance. Read and apply all of them, and keep each rule in the narrowest subject file that fits it.

## Rule Hierarchy
- Follow the strictest rule when guidance overlaps: security > data isolation > correctness > style.
- If instructions conflict or cannot both be satisfied, say so explicitly, explain the conflict, and choose the safest alternative.
- Never assume UI scoping is security. Server-side enforcement and validation are mandatory.

## Runtime Baseline
- Target PHP 8.4+ only.
- Use Filament v5 APIs.
- Assume long-lived workers (Horizon, Octane). Avoid request-leaking static mutable state, prefer request-scoped or container-scoped state, and keep code safe under Laravel Octane.

## Application Shape
- This is a single Laravel application, not a package monorepo.
- Primary code lives under `app/` (`Actions`, `Models`, `Filament`, `Services`, `Support`, `Livewire`, `Http`, `Console`).
- Tests live under `tests/` (`Feature`, `Unit`, `Browser`).
- Config lives under `config/`. Migrations live under `database/migrations`.
- Prefer the smallest change that fits existing app structure and sibling patterns.

## Verification Baseline
- Prefer scoped checks over full-suite runs: target the files, classes, or test directories you touched.
- When a guideline requires verification, run it if feasible. If not, say exactly what the user must run.

## Domain Surfaces
- **Company panel (tenant)**: Filament company panel with `Company` as tenant (`FilamentCompanies` + company-scoped resources).
- **App / Directory / HQ panels**: separate Filament panels under `app/Filament/{App,Directory,Hq}`; respect each panel’s auth and tenancy model.
- **Domain models**: `Kod`, `Qr`, `Action`, earn/referral, OCR, and related company/user ownership rules.
- When a change spans panels or ownership boundaries, re-check company and user scoping on every read and write path.
