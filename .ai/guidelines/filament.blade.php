# Filament Guidelines

## Platform Rules
- Use Filament v5 APIs.
- Filament v5 is the target surface. If v5 documentation is thin, the equivalent v4 examples are acceptable because the APIs are compatible.
- Use the official Filament plugins for Tags, Settings, Media, and Fonts when those capabilities are needed.
- Use the built-in `Import` and `Export` actions only when import/export is required.
- Match existing resource structure under `app/Filament/{App,Directory,Hq,Company}` and sibling resource folders (Resources, Pages, Tables, Schemas).

## Tenancy
- Filament tenancy is not a security boundary. All queries and all action handlers must still enforce company/user ownership.
- Company panel tenant is `App\Models\Company`. Prefer assigning `company_id` from `Filament::getTenant()` (or validated server state), not from untrusted form input alone.
- HQ / Directory panels may be intentionally global or differently scoped; follow the panel’s existing authorization model and do not copy company-panel assumptions blindly.

## Resources And Pages
- Prefer the patterns already used by sibling resources in the same panel.
- Keep form/table closures thin: call Actions/Services for multi-step work.
- Override `getEloquentQuery()` when default tenancy or base query is insufficient for ownership rules.
- Scope relationship selects and re-validate IDs inside action handlers.

## Navigation
- Prefer matching the panel’s existing navigation style (group, sort, icon).
- When introducing a new navigation group, stay consistent with nearby resources/pages in that panel.
- Do not invent a parallel navigation system unless the product needs runtime overrides.

## Verification
- Double-check method signatures in the installed Filament version before shipping.
- Smoke-test the affected panel resource after structural changes.
- Confirm company-scoped resources cannot list or mutate another company’s records.
