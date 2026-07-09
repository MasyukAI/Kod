# Multitenancy Guidelines (Company Tenancy)

## Boundary and Trust
- The tenant boundary for company workspaces is `Company` (Filament Companies), typically expressed as `company_id`.
- Filament tenancy is not a security boundary. All queries and action handlers must still enforce company (and user) scoping on the server.
- Filament form options and select lists are not security. Always validate submitted IDs on the server.
- Personal vs company ownership exists on some models (for example `Kod` may be owned by a user or a company). Preserve those rules; do not collapse them without an explicit product decision.

## Runtime Tenancy
- In the company panel, resolve the current tenant with `Filament::getTenant()` (a `Company` instance) when writing UI wiring.
- Never trust a client-supplied `company_id` alone. Prefer assigning from the resolved tenant or re-validating membership/authorization.
- Jobs, commands, schedules, webhooks, and queues must not rely on ambient Filament tenant state. Pass `company_id` / owner explicitly and re-scope queries inside the job or command.
- Spatie permission team context uses companies in places; when touching roles/permissions, keep team/`company_id` context correct.

## Data Model
- Company-owned tables should include `company_id` (UUID FK column, indexed) when the row belongs to a company workspace.
- User-owned or dual-owned tables should use `user_id` / `company_id` consistently with sibling models.
- Non-tenant concepts (actor, payee, earner, connected account holder) must use different column names and relationships when they are not the workspace tenant.

## Query And Write Enforcement
- Reads of company data must be company-scoped on every surface: Filament resources, Livewire, controllers, Actions, jobs, and commands.
- Writes must validate inbound foreign IDs (`kod_id`, `company_id`, related records) belong to the current company or authorized user before attach/update.
- Prefer `getEloquentQuery()` overrides and explicit `where('company_id', ...)` (or ownership helpers on the model) over assuming Filament tenancy filtered everything.
- Aggregates (counts, sums, badges, widgets, exists checks) must be company-scoped when they display tenant data.
- Route model binding and download routes must not resolve another company's rows.
- Cross-company / system operations (HQ panel, directory, admin tooling) are allowed only when the surface is intentionally global and authorization is explicit.

## HTTP, Filament, And Background Work
- Filament resources in the company panel must return tenant-safe queries.
- Validate IDs again inside `->action()` handlers for defense in depth.
- Scope relationship option queries and validate submitted IDs.
- Console commands and queued jobs must apply the same company scoping as HTTP and Filament.
- Prefer iterating companies explicitly for batch work rather than running unscoped queries.

## Shared Infrastructure
- Tenant-sensitive cache keys must include a company (or user) discriminator. Never share raw cache keys across companies.
- Tenant-sensitive file storage paths must not be guessable across companies; follow existing path generators under `app/Services` / media path generators.

## Verification
- Add at least one cross-company regression test proving reads are isolated and unauthorized writes fail when you change tenancy-sensitive code.
- Grep for risky unscoped entry points when touching ownership:
  - `rg -n -- "::query\\(|->query\\(|getEloquentQuery\\(" app`
  - `rg -n -- "count\\(|sum\\(|avg\\(|exists\\(" app/Filament app/Livewire app/Http`
  - `rg -n -- "DB::table\\(" app`
  - `rg -n -- "company_id|Filament::getTenant" app`
