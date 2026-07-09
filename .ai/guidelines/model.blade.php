# Model Guidelines

## Base Model Contract
- Prefer extending `App\Models\BaseModel` for domain models so auditing and `KeepsDeletedModels` stay consistent.
- Use `Illuminate\Database\Eloquent\Concerns\HasUuids` when the table primary key is a UUID.
- Prefer standard Eloquent table naming; only set `$table` when the name cannot be inferred.

## Type Safety
- Type relations and collections with PHPDoc generics.
- Prefer explicit return types and `declare(strict_types=1);` to match existing models.

## Relationship Behavior
- Implement application-level cascades in `booted()` or dedicated Actions using delete or null-out behavior when needed.
- Do not rely on database cascades as the only integrity mechanism for domain cleanup.

## Ownership Columns
- Company-scoped rows typically use `company_id`.
- User-scoped rows typically use `user_id`.
- Some entities (for example `Kod`) may allow either user or company ownership; preserve those invariants instead of inventing a second ownership scheme.
- Do not reuse `company_id` / `user_id` for unrelated meanings.

## Lifecycle
- When a model has a status or state machine, keep the enum, transition code, and lifecycle columns in sync.
- Record business-critical terminal transitions in dedicated timestamp columns.
- Use `*_at` for the actual transition time and keep scheduled deadlines such as `expires_at` separate.
- Do not bury lifecycle events in JSON or booleans when the timestamp matters operationally.
- Keep the state-to-timestamp mapping centralised in the transition method or supporting trait.
- Use immutable date casts for lifecycle timestamps when the model supports them.

## Verification
- Confirm new models choose the correct base class and UUID strategy.
- Confirm ownership columns and relationships match how Filament panels and Actions will query the data.
