# Laravel 13 dependency audit

This document records a fresh review of the direct dependencies in this repository as of 2026-05-19.
The goal was to determine whether the project can be upgraded to Laravel 13 safely, using current release notes and package metadata rather than older blocker snapshots.

## Executive summary

The repository is **much closer to Laravel 13 readiness than the older blocker notes suggested**.
Several packages that previously looked blocked now have explicit Laravel 13 support in their newer releases.

That said, the upgrade still should be treated as a **staged upgrade**, not a blind version bump, because a handful of packages still need confirmation or real-world testing.

## Confirmed Laravel 13 support

These packages have explicit Laravel 13 support in current release notes or current package metadata:

- `spatie/laravel-deleted-models` — release `1.2.0` says “Laravel 13.x Compatibility” and also references a Laravel 13-specific boot callback requirement.
- `spatie/laravel-markdown` — release `2.8.0` says “Add Laravel 13.x support”.
- `stevebauman/location` — release `7.6.3` says “Laravel 13.x Compatibility”.
- `bezhansalleh/filament-panel-switch` — release `3.1.0` says “Adds Laravel 13 Support”.
- `mckenziearts/blade-untitledui-icons` — release `1.5.0` says “add support for Laravel 13”.
- `secondnetwork/blade-tabler-icons` — release `3.40.1` says “Add support for Laravel 13.x”.
- `joelwmale/laravel-cart` — release `2.0.0` lists framework support as `^11.0|^12.0|^13.0`.
- `barryvdh/laravel-ide-helper` — release `3.7.0` includes “Laravel 13.x Compatibility”.
- `awcodes/light-switch` — release `3.0.0` confirms Filament v5 support, which is relevant for the current stack.
- `andrewdwallo/filament-companies` — release `5.0.2` confirms Filament v5 and Livewire v4 support, which reduces one major concern in the Filament layer.
- `qodenl/laravel-posthog` — release `1.3.0` says “Laravel 13 support, Groups, quality improvements”.
- `ysfkaya/filament-phone-input` — `composer.json` allows `filament/filament` `^4.0|^5.0`, which is the correct compatibility signal for this repo’s Filament 5 stack.

## Likely compatible / actively maintained

These packages do not have a release-note confirmation captured here, but the current maintenance state looks reasonable and they are not obvious blockers from the fresh evidence reviewed:

- `barryvdh/laravel-debugbar` — `composer.json` allows `illuminate/routing` `^11|^12|^13.0...`, which is strong compatibility evidence.
- `postare/blade-mdi` — `composer.json` only allows `illuminate/support` through `^12.0`.
- `protonemedia/laravel-verify-new-email` — `composer.json` only allows `illuminate/support` through `^12.0`.
- `tapp/filament-auditing` — the `4.x` branch notes that Laravel 13 was removed from the test matrix until `pest-plugin-laravel` supports it.
- `aaronfrancis/fast-paginate` — `composer.json` only advertises `illuminate/database` through `^12.0`.
- `codeat3/blade-simple-icons` — `composer.json` allows `illuminate/support` `^8.0|^9.0|^10.0|^11.0|^12.0|^13.0`.
- `spatie/laravel-data`
- `spatie/laravel-backup`
- `spatie/eloquent-sortable`
- `intervention/image-laravel`
- `laravel/horizon`
- `laravel/octane`
- `laravel/pulse`
- `laravel/sanctum`
- `laravel/socialite`
- `pestphp/pest-plugin-laravel`
- `psalm/plugin-laravel`
- `larastan/larastan`

## Still worth verifying before calling it safe

These packages are the remaining ones I would verify in an actual upgrade branch or with a final release-note check before declaring the upgrade low-risk:

- `aaronfrancis/fast-paginate`

## Temporary compatibility vs native support

Sometimes a package can be made usable on Laravel 13 through a Laravel Shift-generated fork or compatibility branch before the upstream package itself is updated.
That can be a useful temporary bridge, but it is not the same as native upstream support.

For this audit, I only counted packages as **native Laravel 13 support** when their own upstream `composer.json` or release notes explicitly allowed Laravel 13.

That means:

- `codeat3/blade-simple-icons` — native Laravel 13 support confirmed by `composer.json`.
- `barryvdh/laravel-debugbar` — strong native compatibility signal from `composer.json`.
- `qodenl/laravel-posthog` — native Laravel 13 support confirmed by release note.
- `ysfkaya/filament-phone-input` — compatible with this repo’s Filament 5 stack via `composer.json`.
- `pestphp/pest-plugin-laravel` — there are no GitHub releases, and the Tapp Network audit notes suggest this is the reason `filament-auditing` temporarily removed Laravel 13 from its test matrix.

And these still look **not yet natively Laravel 13-ready upstream** based on the evidence checked here:

- `postare/blade-mdi`
- `protonemedia/laravel-verify-new-email`
- `tapp/filament-auditing`
- `aaronfrancis/fast-paginate`

## Revised conclusion

The earlier conclusion that this repo was broadly blocked was too pessimistic.
Based on the fresh release evidence, the project appears to be **very plausible to upgrade to Laravel 13**.

The honest answer is now:

- **Core framework readiness:** good
- **Filament ecosystem readiness:** mostly good
- **Package ecosystem readiness:** mixed, but far better than the older blocker snapshot implied
- **Overall upgrade posture:** **reasonable to begin a staged upgrade now**

## Package-specific notes

- `qodenl/laravel-posthog` should be treated as confirmed compatible for Laravel 13 based on its `1.3.0` release note.
- `ysfkaya/filament-phone-input` should be treated as compatible with this repo’s Filament v5 stack based on its `composer.json` constraint.
- `aaronfrancis/fast-paginate` is the clearest remaining gap in this mini-audit because its `composer.json` only advertises `illuminate/database` through `^12.0`.
- `codeat3/blade-simple-icons` is confirmed for Laravel 13 because its `composer.json` explicitly includes `illuminate/support: ^8.0|^9.0|^10.0|^11.0|^12.0|^13.0`.

## Recommended next step

The safest path is to:

1. Create a Laravel 13 upgrade branch.
2. Bump the framework and the obvious Laravel-13-ready packages together.
3. Run the test suite and fix the remaining package-specific failures.
4. Replace or upgrade any packages that still fail under Laravel 13.

## Notes

This document intentionally supersedes older blocker snapshots where newer release notes now show Laravel 13 support.
When in doubt, prefer the package’s latest release notes over older lockfile constraints.
