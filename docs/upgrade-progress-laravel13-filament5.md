# Laravel 13 + Filament 5 Upgrade Progress Tracker

Last updated: 2026-05-09

## Scope
- Source blocker inventories: `laravel_blockers.txt`, `filament_blockers.txt`
- Filtered to direct dependencies from `composer.json`
- Research method per blocker package: GitHub tags + branches + README clues

## Snapshot
- Direct blocker packages tracked: **64**
- Blocking Laravel 13: **60**
- Blocking Filament 5: **8**
- With possible support clues: **43**

## Legend
- support values: `yes`, `possible`, `no`, `unclear`
- `possible` = evidence in tags/branches/README but not confirmed in installed constraint

## Blocker Matrix

| package | blocks | installed | support_l13 | support_f5 | recommendation |
|---|---|---:|---|---|---|
| `aaronfrancis/fast-paginate` | laravel13 | `v2.0.0` | no | unclear | wait |
| `andrewdwallo/filament-companies` | filament5, laravel13 | `v5.0.2` | no | possible | test-branch-or-new-tag |
| `awcodes/light-switch` | filament5 | `v2.0.2` | unclear | no | wait |
| `barryvdh/laravel-debugbar` | laravel13 | `v3.16.5` | no | unclear | wait |
| `barryvdh/laravel-ide-helper` | laravel13 | `v3.7.0` | yes | unclear | test-branch-or-new-tag |
| `bezhansalleh/filament-panel-switch` | filament5, laravel13 | `2.1.0` | no | possible | test-branch-or-new-tag |
| `blade-ui-kit/blade-zondicons` | laravel13 | `1.6.0` | no | unclear | wait |
| `calebporzio/sushi` | laravel13 | `v2.5.4` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-carbon-icons` | laravel13 | `2.39.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-clarity-icons` | laravel13 | `1.11.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-element-plus-icons` | laravel13 | `1.2.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-eos-icons` | laravel13 | `1.16.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-fluentui-system-icons` | laravel13 | `1.35.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-google-material-design-icons` | laravel13 | `1.21.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-majestic-icons` | laravel13 | `2.3.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-pepicons` | laravel13 | `1.7.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-phosphor-icons` | laravel13 | `2.4.0` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-simple-icons` | laravel13 | `6.15.0` | no | unclear | wait |
| `codeat3/blade-solar-icons` | laravel13 | `1.4.1` | yes | unclear | test-branch-or-new-tag |
| `codeat3/blade-vaadin-icons` | laravel13 | `1.7.0` | yes | unclear | test-branch-or-new-tag |
| `davidhsianturi/blade-bootstrap-icons` | laravel13 | `v2.2.0` | yes | unclear | test-branch-or-new-tag |
| `eduard9969/blade-polaris-icons` | laravel13 | `2.9.0` | yes | unclear | test-branch-or-new-tag |
| `flowframe/laravel-trend` | laravel13 | `v0.4.0` | no | unclear | wait |
| `google-gemini-php/laravel` | laravel13 | `2.0.4` | yes | unclear | test-branch-or-new-tag |
| `guava/filament-knowledge-base` | filament5, laravel13 | `2.1.2` | no | no | wait |
| `hugomyb/filament-media-action` | filament5 | `v4.1.0.2` | unclear | no | wait |
| `intervention/image-laravel` | laravel13 | `1.5.9` | yes | unclear | test-branch-or-new-tag |
| `jaocero/radio-deck` | laravel13 | `v1.3` | no | unclear | wait |
| `joelwmale/laravel-cart` | laravel13 | `1.2.1` | no | unclear | wait |
| `laradumps/laradumps` | laravel13 | `v4.6.2` | no | unclear | wait |
| `larastan/larastan` | laravel13 | `v3.9.6` | yes | unclear | test-branch-or-new-tag |
| `laravel/boost` | laravel13 | `v1.8.13` | no | unclear | wait |
| `laravel/dusk` | laravel13 | `v8.6.0` | yes | unclear | test-branch-or-new-tag |
| `laravel/horizon` | laravel13 | `v5.46.0` | yes | unclear | test-branch-or-new-tag |
| `laravel/octane` | laravel13 | `v2.17.3` | yes | unclear | test-branch-or-new-tag |
| `laravel/pail` | laravel13 | `v1.2.6` | yes | unclear | test-branch-or-new-tag |
| `laravel/pulse` | laravel13 | `v1.7.3` | yes | unclear | test-branch-or-new-tag |
| `laravel/sail` | laravel13 | `v1.58.0` | yes | unclear | test-branch-or-new-tag |
| `laravel/sanctum` | laravel13 | `v4.3.2` | yes | unclear | test-branch-or-new-tag |
| `laravel/socialite` | laravel13 | `v5.27.0` | yes | unclear | test-branch-or-new-tag |
| `laravel/tinker` | laravel13 | `v2.11.1` | no | unclear | wait |
| `leandrocfe/filament-apex-charts` | laravel13 | `4.0.0` | yes | unclear | test-branch-or-new-tag |
| `malzariey/filament-daterangepicker-filter` | filament5, laravel13 | `4.0.9` | yes | no | test-branch-or-new-tag |
| `mckenziearts/blade-untitledui-icons` | laravel13 | `v1.5.0` | yes | unclear | test-branch-or-new-tag |
| `monicahq/laravel-cloudflare` | laravel13 | `3.8.0` | no | unclear | wait |
| `nunomaduro/collision` | laravel13 | `v8.9.4` | no | unclear | wait |
| `owen-it/laravel-auditing` | laravel13 | `v14.0.3` | yes | unclear | test-branch-or-new-tag |
| `owenvoke/blade-fontawesome` | laravel13 | `v2.9.1` | no | unclear | wait |
| `pestphp/pest-plugin-laravel` | laravel13 | `v4.1.0` | yes | unclear | test-branch-or-new-tag |
| `postare/blade-mdi` | laravel13 | `v1.1.2` | no | unclear | wait |
| `protonemedia/laravel-verify-new-email` | laravel13 | `v1.13.0` | no | unclear | wait |
| `psalm/plugin-laravel` | laravel13 | `v3.9.3` | yes | unclear | test-branch-or-new-tag |
| `qodenl/laravel-posthog` | laravel13 | `1.3.2` | yes | unclear | test-branch-or-new-tag |
| `saade/blade-iconsax` | laravel13 | `v1.2.2` | yes | unclear | test-branch-or-new-tag |
| `secondnetwork/blade-tabler-icons` | laravel13 | `v3.41.0` | yes | unclear | test-branch-or-new-tag |
| `spatie/eloquent-sortable` | laravel13 | `4.5.2` | no | unclear | wait |
| `spatie/laravel-backup` | laravel13 | `9.4.1` | no | unclear | wait |
| `spatie/laravel-data` | laravel13 | `4.23.0` | yes | unclear | test-branch-or-new-tag |
| `spatie/laravel-deleted-models` | laravel13 | `1.2.0` | yes | unclear | test-branch-or-new-tag |
| `spatie/laravel-markdown` | laravel13 | `2.8.0` | yes | unclear | test-branch-or-new-tag |
| `stevebauman/location` | laravel13 | `v7.6.3` | yes | unclear | test-branch-or-new-tag |
| `stevebauman/purify` | laravel13 | `v6.3.2` | yes | unclear | test-branch-or-new-tag |
| `tapp/filament-auditing` | filament5 | `v4.0.9` | unclear | yes | test-branch-or-new-tag |
| `ysfkaya/filament-phone-input` | filament5 | `v4.1.4` | unclear | no | wait |

## Evidence (tags, branches, README clues)

### aaronfrancis/fast-paginate
- Blocks: laravel13
- Installed: `v2.0.0`
- Repo: https://github.com/aarondfrancis/fast-paginate
- Tags checked: v2.0.0, v1.1.1, v1.1.0, v1.0.1, v1.0.0
- Branches checked: af-with-count, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### andrewdwallo/filament-companies
- Blocks: filament5, laravel13
- Installed: `v5.0.2`
- Repo: https://github.com/andrewdwallo/filament-companies
- Tags checked: v5.0.2, v5.0.1, v5.0.0, v4.2.2, v4.2.1
- Branches checked: 1.x, 2.x, 3.x, 4.x, 5.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **possible**
- Recommendation: **test-branch-or-new-tag**

### awcodes/light-switch
- Blocks: filament5
- Installed: `v2.0.2`
- Repo: https://github.com/awcodes/light-switch
- Tags checked: v3.0.0, v2.0.2, v2.0.1, v2.0.0-beta.1, v2.0.0
- Branches checked: 1.x, 2.x, 3.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **unclear**, Filament 5 = **no**
- Recommendation: **wait**

### barryvdh/laravel-debugbar
- Blocks: laravel13
- Installed: `v3.16.5`
- Repo: https://github.com/fruitcake/laravel-debugbar
- Tags checked: v4.2.8, v4.2.7, v4.2.6, v4.2.5, v4.2.4
- Branches checked: 1.8, 2.4, 3.4, 3.9, 3.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### barryvdh/laravel-ide-helper
- Blocks: laravel13
- Installed: `v3.7.0`
- Repo: https://github.com/barryvdh/laravel-ide-helper
- Tags checked: v3.7.0, v3.6.1, v3.6.0, v3.5.5, v3.5.4
- Branches checked: 1.11, 2.15, barryvdh-fix-cs-1, barryvdh-patch-1, barryvdh-patch-2
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### bezhansalleh/filament-panel-switch
- Blocks: filament5, laravel13
- Installed: `2.1.0`
- Repo: https://github.com/bezhanSalleh/filament-panel-switch
- Tags checked: 3.1.0, 3.0.0, 2.1.0, 2.0.0, 1.1.1
- Branches checked: 1.x, 2.x, 3.x, main
- README clue: Explicit mention: filament 5
- Support status: Laravel 13 = **no**, Filament 5 = **possible**
- Recommendation: **test-branch-or-new-tag**

### blade-ui-kit/blade-zondicons
- Blocks: laravel13
- Installed: `1.6.0`
- Repo: https://github.com/codeat3/blade-zondicons
- Tags checked: 1.6.0, 1.5.0, 1.4.0, 1.3.0, 1.2.0
- Branches checked: feature/update-2025-12-15-12-33, feature/update-2025-12-22-12-30, feature/update-2025-12-29-12-31, feature/update-2026-01-05-12-33, feature/update-2026-01-12-12-34
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### calebporzio/sushi
- Blocks: laravel13
- Installed: `v2.5.4`
- Repo: https://github.com/calebporzio/sushi
- Tags checked: v2.5.4, v2.5.3, v2.5.2, v2.5.1, v2.5.0
- Branches checked: main, revert-102-primary-key-string, revert-15-feature/style-ci
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-carbon-icons
- Blocks: laravel13
- Installed: `2.39.0`
- Repo: https://github.com/codeat3/blade-carbon-icons
- Tags checked: 2.39.0, 2.38.0, 2.37.0, 2.36.0, 2.35.0
- Branches checked: feature/update-06330580976a1c3f0ae67aa7bd3d440e855de6d4, feature/update-218bd8140675fd60d9b21eae1a25dd26d5cd8970, feature/update-2434f87565dee7540f7f066cc5b8d13a3a99a229, feature/update-302198e95883dea60313a0d6e59c7c716a543df9, feature/update-36cfdcd58ff5b720e77b7d44cf2de826a1b6795f
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-clarity-icons
- Blocks: laravel13
- Installed: `1.11.0`
- Repo: https://github.com/codeat3/blade-clarity-icons
- Tags checked: 1.11.0, 1.10.0, 1.9.0, 1.8.1, 1.8.0
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-element-plus-icons
- Blocks: laravel13
- Installed: `1.2.0`
- Repo: https://github.com/codeat3/blade-element-plus-icons
- Tags checked: 1.2.0, 1.1.0, 1.0.0
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-eos-icons
- Blocks: laravel13
- Installed: `1.16.0`
- Repo: https://github.com/codeat3/blade-eos-icons
- Tags checked: 1.16.0, 1.15.0, 1.14.0, 1.13.3, 1.13.2
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-fluentui-system-icons
- Blocks: laravel13
- Installed: `1.35.0`
- Repo: https://github.com/codeat3/blade-fluentui-system-icons
- Tags checked: 1.35.0, 1.34.0, 1.33.0, 1.32.1, 1.31.1
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-google-material-design-icons
- Blocks: laravel13
- Installed: `1.21.0`
- Repo: https://github.com/codeat3/blade-google-material-design-icons
- Tags checked: 1.21.0, 1.20.0, 1.19.0, 1.18.2, 1.17.2
- Branches checked: l13-compatibility, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-majestic-icons
- Blocks: laravel13
- Installed: `2.3.0`
- Repo: https://github.com/codeat3/blade-majesticons
- Tags checked: 2.3.0, 2.2.0, 2.1.0, 2.0.0, 1.2.0
- Branches checked: feature/update-c772a3092102c182ada9a9168876181260f14101, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-pepicons
- Blocks: laravel13
- Installed: `1.7.0`
- Repo: https://github.com/codeat3/blade-pepicons
- Tags checked: 1.7.0, 1.6.0, 1.5.0, 1.4.1, 1.3.1
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-phosphor-icons
- Blocks: laravel13
- Installed: `2.4.0`
- Repo: https://github.com/codeat3/blade-phosphor-icons
- Tags checked: 2.4.0, 2.3.0, 2.2.0, 2.1.0, 2.0.2
- Branches checked: 1.x, main, phosphor2
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-simple-icons
- Blocks: laravel13
- Installed: `6.15.0`
- Repo: https://github.com/codeat3/blade-simple-icons
- Tags checked: 8.12.0, 8.11.0, 8.10.0, 8.9.0, 8.8.0
- Branches checked: feature/update-0729136eeb55182260a33604e81ca6fc67997a73, feature/update-0aee803e13c769266fbe97b2a67b22bd534da9e8, feature/update-36de57b96d0f7a42226abd15deed9192e5179a15, feature/update-a766e8488428aed964b3ac2caf54f0b4127ffee6, feature/update-adcd3d223d9224a76e4a096cdcb44469335c13f6
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### codeat3/blade-solar-icons
- Blocks: laravel13
- Installed: `1.4.1`
- Repo: https://github.com/codeat3/blade-solar-icons
- Tags checked: 1.4.1, 1.3.1, 1.3.0, 1.2.0, 1.1.0
- Branches checked: feature/update-416e8fce2ea1d832b1157c6714d0ca3dc8c6c1be, feature/update-419be9ae897733e9e4756c431bc808c29c6d6029, feature/update-4796247bb722693006b5221843993bb79c128b3b, feature/update-4c8fcd16dc9426342253b3bfa1481bdf0d486634, feature/update-58e808be6bb7a0b9b7ac7e51e2ac42a6f84f142b
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### codeat3/blade-vaadin-icons
- Blocks: laravel13
- Installed: `1.7.0`
- Repo: https://github.com/codeat3/blade-vaadin-icons
- Tags checked: 1.7.0, 1.6.0, 1.5.0, 1.4.1, 1.3.1
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### davidhsianturi/blade-bootstrap-icons
- Blocks: laravel13
- Installed: `v2.2.0`
- Repo: https://github.com/davidhsianturi/blade-bootstrap-icons
- Tags checked: v2.2.0, v2.1.0, v2.0.0, v1.5.0, v1.4.0
- Branches checked: bootstrap-icons-v1.10.5, bootstrap-icons-v1.11.3, dependabot/npm_and_yarn/babel/plugin-transform-modules-systemjs-7.29.4, dependabot/npm_and_yarn/follow-redirects-1.16.0, dependabot/npm_and_yarn/lodash-4.18.1
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### eduard9969/blade-polaris-icons
- Blocks: laravel13
- Installed: `2.9.0`
- Repo: https://github.com/Eduard9969/blade-polaris-icons
- Tags checked: 2.9.0, 2.8.0, 2.7.0, 2.6.1, 2.6.0
- Branches checked: feature/update-416f25c4315a159e75b25d233eb95d4e4bd2cfc7, feature/update-4d0badd61114b8258bd08e6f5e6790d3cd7665ae, feature/update-5b9f92e7701780ccdd6e2847564b3f474dbcf5e7, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### flowframe/laravel-trend
- Blocks: laravel13
- Installed: `v0.4.0`
- Repo: https://github.com/Flowframe/laravel-trend
- Tags checked: v0.5.0, v0.4.0, v0.3.0, v0.2.0, v0.1.5
- Branches checked: fixes/date-alias, master
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### google-gemini-php/laravel
- Blocks: laravel13
- Installed: `2.0.4`
- Repo: https://github.com/google-gemini-php/laravel
- Tags checked: 2.0.4, 2.0.3, 2.0.2, 2.0.1, 2.0.0
- Branches checked: beta, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### guava/filament-knowledge-base
- Blocks: filament5, laravel13
- Installed: `2.1.2`
- Repo: https://github.com/GuavaCZ/filament-knowledge-base
- Tags checked: 3.0.1, 3.0.0, 2.1.2, 2.1.1, 2.1.0
- Branches checked: 2.x, beta, develop, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **no**
- Recommendation: **wait**

### hugomyb/filament-media-action
- Blocks: filament5
- Installed: `v4.1.0.2`
- Repo: https://github.com/hugomyb/filament-media-action
- Tags checked: v5.0.0.0, v4.1.0.2, v4.1.0.1, v4.1.0.0, v4.0.0.0
- Branches checked: 3.x, main
- README clue: Readme seems capped below 5 (sample: > composer require hugomyb/filament-media-action:^3.0).
- Support status: Laravel 13 = **unclear**, Filament 5 = **no**
- Recommendation: **wait**

### intervention/image-laravel
- Blocks: laravel13
- Installed: `1.5.9`
- Repo: https://github.com/Intervention/image-laravel
- Tags checked: 4.0.0, 1.5.9, 1.5.8, 1.5.7, 1.5.6
- Branches checked: 1.5, develop, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### jaocero/radio-deck
- Blocks: laravel13
- Installed: `v1.3`
- Repo: https://github.com/199ocero/radio-deck
- Tags checked: v3.1, v3.0, v2.0, v1.4, v1.3
- Branches checked: 3.x, 4.x, dmason30-multiple, feat-description-below-label
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### joelwmale/laravel-cart
- Blocks: laravel13
- Installed: `1.2.1`
- Repo: https://github.com/joelwmale/laravel-cart
- Tags checked: v2.0.0, 1.2.1, 1.2.0, 1.1.0, 1.0.12
- Branches checked: feature/deprecate-old-methods, master
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### laradumps/laradumps
- Blocks: laravel13
- Installed: `v4.6.2`
- Repo: https://github.com/laradumps/laradumps
- Tags checked: v5.3.0, v5.2.0, v5.1.0, v5.0.4, v5.0.3
- Branches checked: 2.x, 277-bug-var_export-does-not-handle-circular-references-actionsconvertarraytophpsyntax, 289-bug-right-click-delete-copies-instead, 3.x, 4.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### larastan/larastan
- Blocks: laravel13
- Installed: `v3.9.6`
- Repo: https://github.com/larastan/larastan
- Tags checked: v3.9.6, v3.9.5, v3.9.4, v3.9.3, v3.9.2
- Branches checked: 1.x, 2.x, 3.x, builder-of, collection-of
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/boost
- Blocks: laravel13
- Installed: `v1.8.13`
- Repo: https://github.com/laravel/boost
- Tags checked: v2.4.6, v2.4.5, v2.4.4, v2.4.3, v2.4.2
- Branches checked: 1.x, feat/pest-plugin-ai, main, skill-writer-fix
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### laravel/dusk
- Blocks: laravel13
- Installed: `v8.6.0`
- Repo: https://github.com/laravel/dusk
- Tags checked: v8.6.0, v8.5.0, v8.4.1, v8.4.0, v8.3.6
- Branches checked: 1.0, 2.0, 3.0, 4.0, 5.0
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/horizon
- Blocks: laravel13
- Installed: `v5.46.0`
- Repo: https://github.com/laravel/horizon
- Tags checked: v5.46.0, v5.45.6, v5.45.5, v5.45.4, v5.45.3
- Branches checked: 1.0, 2.0, 3.0, 4.x, 5.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/octane
- Blocks: laravel13
- Installed: `v2.17.3`
- Repo: https://github.com/laravel/octane
- Tags checked: v2.17.3, v2.17.2, v2.17.1, v2.17.0, v2.16.0
- Branches checked: 1.x, 2.x, fix/cache-touch
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/pail
- Blocks: laravel13
- Installed: `v1.2.6`
- Repo: https://github.com/laravel/pail
- Tags checked: v1.2.6, v1.2.5, v1.2.4, v1.2.3, v1.2.2
- Branches checked: main, phpstan-improvements
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/pulse
- Blocks: laravel13
- Installed: `v1.7.3`
- Repo: https://github.com/laravel/pulse
- Tags checked: v1.7.3, v1.7.2, v1.7.1, v1.7.0, v1.6.0
- Branches checked: 1.x, develop, mysql-9, pest-plugin, phpstan
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/sail
- Blocks: laravel13
- Installed: `v1.58.0`
- Repo: https://github.com/laravel/sail
- Tags checked: v1.58.0, v1.57.0, v1.56.0, v1.55.0, v1.54.0
- Branches checked: 1.x, develop
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/sanctum
- Blocks: laravel13
- Installed: `v4.3.2`
- Repo: https://github.com/laravel/sanctum
- Tags checked: v4.3.2, v4.3.1, v4.3.0, v4.2.4, v4.2.3
- Branches checked: 1.x, 2.x, 3.x, 4.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/socialite
- Blocks: laravel13
- Installed: `v5.27.0`
- Repo: https://github.com/laravel/socialite
- Tags checked: v5.27.0, v5.26.1, v5.26.0, v5.25.0, v5.24.3
- Branches checked: 2.0, 3.0, 4.0, 5.x, master
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### laravel/tinker
- Blocks: laravel13
- Installed: `v2.11.1`
- Repo: https://github.com/laravel/tinker
- Tags checked: v3.0.2, v3.0.1, v3.0.0, v2.11.1, v2.11.0
- Branches checked: 1.x, 2.x, 3.x, master, trust-project
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### leandrocfe/filament-apex-charts
- Blocks: laravel13
- Installed: `4.0.0`
- Repo: https://github.com/leandrocfe/filament-apex-charts
- Tags checked: laravel10-support, 5.1.0, 5.0.0, 4.0.0-beta1, 4.0.0
- Branches checked: 3.x, 4.x, 5.x, dependabot/github_actions/dependabot/fetch-metadata-3.1.0, master
- README clue: Readme seems capped below 5 (sample: composer require leandrocfe/filament-apex-charts:"^4.0").
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### malzariey/filament-daterangepicker-filter
- Blocks: filament5, laravel13
- Installed: `4.0.9`
- Repo: https://github.com/malzariey/filament-daterangepicker-filter
- Tags checked: 5.0.1, 5.0.0, 4.1.beta.2, 4.1.beta.1, 4.1.beta
- Branches checked: x3, x4, x5
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **no**
- Recommendation: **test-branch-or-new-tag**

### mckenziearts/blade-untitledui-icons
- Blocks: laravel13
- Installed: `v1.5.0`
- Repo: https://github.com/mckenziearts/blade-untitledui-icons
- Tags checked: v1.5.0, v1.4.0, v1.3.1, v1.3, v1.2
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### monicahq/laravel-cloudflare
- Blocks: laravel13
- Installed: `3.8.0`
- Repo: https://github.com/monicahq/laravel-cloudflare
- Tags checked: 4.1.0, 4.0.0, 3.8.0, 3.7.1, 3.7.0
- Branches checked: 20240401-readme, main, phpunit
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### nunomaduro/collision
- Blocks: laravel13
- Installed: `v8.9.4`
- Repo: https://github.com/nunomaduro/collision
- Tags checked: v8.9.4, v8.9.3, v8.9.2, v8.9.1, v8.9.0
- Branches checked: fix/test-case-boundary-on-pre-prep-events, v3.x, v4.x, v5.x, v6.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### owen-it/laravel-auditing
- Blocks: laravel13
- Installed: `v14.0.3`
- Repo: https://github.com/owen-it/laravel-auditing
- Tags checked: v14.0.3, v14.0.2, v14.0.1, v14.0.0, v13.7.4
- Branches checked: 10.0, 136, 2.3, 2.4, 3.0
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### owenvoke/blade-fontawesome
- Blocks: laravel13
- Installed: `v2.9.1`
- Repo: https://github.com/owenvoke/blade-fontawesome
- Tags checked: v3.2.2, v3.2.1, v3.2.0, v3.1.0, v3.0.0
- Branches checked: 1.x, 2.x, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### pestphp/pest-plugin-laravel
- Blocks: laravel13
- Installed: `v4.1.0`
- Repo: https://github.com/pestphp/pest-plugin-laravel
- Tags checked: v4.1.0, v4.0.0, v3.2.0, v3.1.0, v3.0.0
- Branches checked: 1.x, 2.x, 3.x, 4.x, 5.x
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### postare/blade-mdi
- Blocks: laravel13
- Installed: `v1.1.2`
- Repo: https://github.com/postare/blade-mdi
- Tags checked: v1.1.2, v1.1.1, v1.1.0, v1.0.0
- Branches checked: master
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### protonemedia/laravel-verify-new-email
- Blocks: laravel13
- Installed: `v1.13.0`
- Repo: https://github.com/protonemedia/laravel-verify-new-email
- Tags checked: v1.13.0, v1.12.0, v1.11.0, v1.10.0, v1.9.0
- Branches checked: feature/notify-old-email, laravel-7.0, master, php-8.0, php-8.1
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### psalm/plugin-laravel
- Blocks: laravel13
- Installed: `v3.9.3`
- Repo: https://github.com/psalm/psalm-plugin-laravel
- Tags checked: untagged-49717094921631792b42, v4.9.3, v4.9.2, v4.9.1, v4.9.0
- Branches checked: 3.x, 634-scope-attribute-static-invocation, backport-827-stub-relocations, copilot/fix-false-positive-tainted-sql, feat/laravel-ai-taint-484
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### qodenl/laravel-posthog
- Blocks: laravel13
- Installed: `1.3.2`
- Repo: https://github.com/QodeNL/Laravel-Posthog
- Tags checked: 1.3.2, 1.3.1, 1.3.0, 1.2.4, 1.2.3
- Branches checked: dependabot/composer/posthog/posthog-php-tw-4.3, dev, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### saade/blade-iconsax
- Blocks: laravel13
- Installed: `v1.2.2`
- Repo: https://github.com/saade/blade-iconsax
- Tags checked: v1.2.2, v1.2.1, v1.2.0, v1.1.0, v1.0.0
- Branches checked: main, patch-1
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### secondnetwork/blade-tabler-icons
- Blocks: laravel13
- Installed: `v3.41.0`
- Repo: https://github.com/secondnetwork/blade-tabler-icons
- Tags checked: v3.41.0, v3.40.1, v3.40.0, v3.39.0, v3.38.0
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### spatie/eloquent-sortable
- Blocks: laravel13
- Installed: `4.5.2`
- Repo: https://github.com/spatie/eloquent-sortable
- Tags checked: 5.0.1, 5.0.0, 4.5.2, 4.5.1, 4.5.0
- Branches checked: fix/consistent-save-in-move-methods, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### spatie/laravel-backup
- Blocks: laravel13
- Installed: `9.4.1`
- Repo: https://github.com/spatie/laravel-backup
- Tags checked: 10.2.1, 10.2.0, 10.1.1, 10.1.0, 10.0.2
- Branches checked: bug/1528-year-week-combo, bug/slack-message-import, dependabot/github_actions/dependabot/fetch-metadata-3, feature/log-channel-config, fix/custom-notification-classes
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **no**, Filament 5 = **unclear**
- Recommendation: **wait**

### spatie/laravel-data
- Blocks: laravel13
- Installed: `4.23.0`
- Repo: https://github.com/spatie/laravel-data
- Tags checked: 4.23.0, 4.22.1, 4.22.0, 4.21.0, 4.20.1
- Branches checked: fix-dependency-issue, fix/bool-required-validation, fix/computed-optional-property-exception, fix/inline-data-specific-rules-and-fix-wildcard-collection-rules, fix/issue-1079-rules-method-skip-validation
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### spatie/laravel-deleted-models
- Blocks: laravel13
- Installed: `1.2.0`
- Repo: https://github.com/spatie/laravel-deleted-models
- Tags checked: 1.2.0, 1.1.2, 1.1.1, 1.1.0, 1.0.5
- Branches checked: main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### spatie/laravel-markdown
- Blocks: laravel13
- Installed: `2.8.0`
- Repo: https://github.com/spatie/laravel-markdown
- Tags checked: 2.8.0, 2.7.1, 2.7.0, 2.6.0, 2.5.2
- Branches checked: l13-compatibility, main, upgrade-commonmark
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### stevebauman/location
- Blocks: laravel13
- Installed: `v7.6.3`
- Repo: https://github.com/stevebauman/location
- Tags checked: v7.6.3, v7.6.2, v7.6.1, v7.6.0, v7.5.1
- Branches checked: BUG-157, BUG-168, BUG-177, BUG-183, analysis-01R53L
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### stevebauman/purify
- Blocks: laravel13
- Installed: `v6.3.2`
- Repo: https://github.com/stevebauman/purify
- Tags checked: v6.3.2, v6.3.1, v6.3.0, v6.2.2, v6.2.1
- Branches checked: laravel13, master, vapour-support
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **yes**, Filament 5 = **unclear**
- Recommendation: **test-branch-or-new-tag**

### tapp/filament-auditing
- Blocks: filament5
- Installed: `v4.0.9`
- Repo: https://github.com/TappNetwork/filament-auditing
- Tags checked: v4.0.9, v4.0.8, v4.0.7, v4.0.6, v4.0.5
- Branches checked: 2.x, 3.x, 4.x, drop-php82-add-laravel13
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **unclear**, Filament 5 = **yes**
- Recommendation: **test-branch-or-new-tag**

### ysfkaya/filament-phone-input
- Blocks: filament5
- Installed: `v4.1.4`
- Repo: https://github.com/ysfkaya/filament-phone-input
- Tags checked: v4.1.4, v4.1.3, v4.1.2, v4.1.1, v4.1.0
- Branches checked: 1.x, 2.x, 3.x, main
- README clue: No explicit support statement for Laravel 13 / Filament 5 found in README.
- Support status: Laravel 13 = **unclear**, Filament 5 = **no**
- Recommendation: **wait**
