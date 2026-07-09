# Architecture Guidelines

## Application Boundaries
- Keep domain logic in the application (`app/`), not in Blade views or Filament form closures beyond thin wiring.
- Prefer composition over growing mega-models: extract Actions, Services, and Support helpers when a concern repeats.
- Optional third-party integrations should fail gracefully when a package is absent only if the product already treats them as optional; otherwise keep hard dependencies explicit in `composer.json`.

## Shared Foundations
- Check `app/Actions`, `app/Services`, `app/Support`, and existing traits/contracts before inventing new abstractions or pulling in a new package.
- When a capability may grow variants, prefer stable seams: contracts, enums, metadata, events, resolvers, and support classes.
- Keep service providers lean. Register bindings and boot hooks; put orchestration elsewhere.
- When the same workflow is reached from HTTP, jobs, Livewire, Filament, or commands, extract a reusable Action or Service.

## Layering
- **Models**: relationships, casts, simple accessors, domain invariants that belong on the entity.
- **Actions**: multi-step orchestration, transactions, authorization side-effects that span entry points.
- **Services**: external systems, OCR, QR rendering, path generation, parsers.
- **Filament / Livewire / Controllers**: validation wiring, UI state, and calling Actions/Services — not business rules.
- **Policies**: authorization decisions for models and features.

## Money And Storage
- Treat money as integer minor units plus an explicit currency code when money is stored.
- Prefer existing formatters/helpers over hand-rolled `number_format()` display logic.
- Soft-delete / keep-deleted behavior uses Spatie `KeepsDeletedModels` via `BaseModel` where applicable. Do not introduce Laravel `SoftDeletes` on models that already use `KeepsDeletedModels` without an explicit decision.

## Verification
- Confirm new orchestration is reachable from the intended entry points only.
- Confirm company/user scoping still holds after extracting shared helpers.
