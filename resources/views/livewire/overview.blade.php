<div>
    {{-- PAGE HEADER / INTRO --}}
    <x-filament::card>
        <div class="space-y-1">
            <h2 class="text-xl font-bold">
                {{ __('Kod Overview') }}: {{ $record->name }}
            </h2>
            <p class="text-sm text-gray-600">
                {{ $record->description ?? 'No description provided.' }}
            </p>
        </div>
    </x-filament::card>

    {{-- 1. BASIC INFO & STATUS --}}
    <x-filament::card class="mt-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- LEFT COLUMN: BASIC INFO -->
            <div>
                <h3 class="text-md font-semibold mb-2">Basic Information</h3>
                <div class="text-sm text-gray-700 space-y-1">
                    <p><strong>Kod Name:</strong> {{ $record->name }}</p>
                    <p><strong>Slug:</strong> {{ $record->kod }}</p>
                    <p>
                        <strong>Variant:</strong>
                        @if ($record->name === 'premium')
                            <span class="text-pink-600 font-semibold">Premium</span>
                        @elseif($record->name === 'general')
                            <span class="text-blue-600 font-semibold">General</span>
                        @else
                            <span class="text-gray-600">Free</span>
                        @endif
                    </p>
                    <p>
                        <strong>Active:</strong>
                        @if ($record->is_active)
                            <span class="text-green-600 font-semibold">Yes</span>
                        @else
                            <span class="text-red-600 font-semibold">No</span>
                        @endif
                    </p>
                    <p>
                        <strong>List in Public Directory:</strong>
                        @if (!$record->is_private)
                            <span class="text-green-600 font-semibold">Yes</span>
                        @else
                            <span class="text-gray-500">No</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- RIGHT COLUMN: DATES & SECURITY -->
            <div>
                <h3 class="text-md font-semibold mb-2">Dates & Security</h3>
                <div class="text-sm text-gray-700 space-y-1">
                    <p><strong>Created At:</strong> {{ $record->created_at->format('d M Y, H:i') }}</p>
                    <p>
                        <strong>Expiry Date:</strong>
                        @if ($record->updated_at)
                            {{ $record->updated_at->format('d M Y') }}
                        @else
                            <em class="text-gray-500">Not set</em>
                        @endif
                    </p>
                    <p>
                        <strong>Renewal Date:</strong>
                        @if ($record->updated_at)
                            {{ $record->updated_at->format('d M Y') }}
                        @else
                            <em class="text-gray-500">Not set</em>
                        @endif
                    </p>
                    <p><strong>Has Password:</strong>
                        @if ($record->is_secure)
                            <span class="text-green-600 font-semibold">Yes</span>
                        @else
                            <span class="text-gray-500">No</span>
                        @endif
                    </p>
                    <p><strong>Has Passcode:</strong>
                        @if ($record->is_secure)
                            <span class="text-green-600 font-semibold">Yes</span>
                        @else
                            <span class="text-gray-500">No</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </x-filament::card>

    {{-- 2. ACTIONS OVERVIEW --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Current Action Setup</h3>
        <p class="text-sm text-gray-600">
            Only one action can be active at a time. Below is a summary of all configured actions.
        </p>

        @php
            // Example: Suppose you load actions with $record->actions
            // Each action has: name, type (Open URL, Display Message, etc.), status (active/inactive), updated_at, etc.
            $actions = $record->actions ?? [];
        @endphp

        @if (count($actions) > 0)
            <div class="overflow-x-auto mt-4">
                <table class="min-w-full text-sm">
                    <thead>
                    <tr class="bg-gray-100">
                        <th class="px-3 py-2 text-left">Action Name</th>
                        <th class="px-3 py-2 text-left">Type</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Last Updated</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($actions as $action)
                        <tr class="border-b last:border-0">
                            <td class="px-3 py-2">
                                {{ $action->name ?? $action->type }}
                            </td>
                            <td class="px-3 py-2">
                                {{ $action->type }}
                            </td>
                            <td class="px-3 py-2">
                                @if ($action->is_active)
                                    <span class="text-green-600 font-semibold">Active</span>
                                @else
                                    <span class="text-gray-500">Inactive</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                {{ $action->updated_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500 mt-2">
                No actions configured yet.
            </p>
        @endif
    </x-filament::card>

    {{-- 3. SUBS (CHILD KODS) & PRESETS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Subs & Presets</h3>
        <p class="text-sm text-gray-600">
            Each sub is a Kod appended with <code>/subname</code>. Presets are standardized subs (like /facebook).
        </p>

        {{-- SUB LIMIT & COUNT --}}
        <div class="text-sm text-gray-700 mt-2 mb-4">
            <p>
                <strong>Sub Limit:</strong> {{ $record->kod }}
            </p>
            <p>
                <strong>Subs Used:</strong> {{ $record->subs->count() }}
            </p>
            <p>
                <strong>Subs Remaining:</strong> {{ $record->count() - $record->subs->count() >= 0
                    ? $record->count() - $record->subs->count()
                    : 0
                }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Subs LIST -->
            <div>
                <h4 class="font-semibold">Sub Kods</h4>
                @if ($record->subs->count() > 0)
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($record->subs as $sub)
                            <li class="mb-1">
                                <code>{{ $record->kod }}/{{ $sub->kod }}</code>
                                -
                                @if ($sub->is_active)
                                    <span class="text-green-600">Active</span>
                                @else
                                    <span class="text-red-600">Inactive</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-2">
                        <x-filament::button
{{--                            href="{{ route('filament.pages.manage-subs', ['kodSlug' => $record->kod]) }}"--}}
                            color="secondary"
                            tag="a"
                        >
                            Manage Subs
                        </x-filament::button>
                    </div>
                @else
                    <p class="text-gray-500 text-sm mt-1">
                        No subs created yet.
                    </p>
                @endif
            </div>

            <!-- PRESETS LIST -->
            <div>
                <h4 class="font-semibold">Preset Subs</h4>
                @php
                    // Example: Suppose $record->presets is a relationship or a collection
                    // representing the standard sub + action combos like /facebook, /instagram, etc.
                    $presets = $record->presets ?? [];
                @endphp

                @if (count($presets) > 0)
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($presets as $preset)
                            <li class="mb-1">
                                <code>{{ $record->kod }}/{{ $preset->kod }}</code>
                                ({{ $preset->type }})
                                @if ($preset->is_active)
                                    <span class="text-green-600">Active</span>
                                @else
                                    <span class="text-red-600">Inactive</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-2">
                        <x-filament::button
{{--                            href="{{ route('filament.pages.manage-presets', ['kodSlug' => $record->kod]) }}"--}}
                            color="secondary"
                            tag="a"
                        >
                            Manage Presets
                        </x-filament::button>
                    </div>
                @else
                    <p class="text-gray-500 text-sm mt-1">
                        No presets set up for this Kod.
                    </p>
                @endif
            </div>
        </div>
    </x-filament::card>

    {{-- 4. HUB STATUS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Hub (@{{ $record->kod }})</h3>
        @if ($record->is_active)
            <p class="text-sm text-gray-600">
                This Kod has a Hub page enabled.
                <br>
                <strong>Hub Link:</strong>
                <a href="https://kod.to/@{{ $record->kod }}" target="_blank" class="text-blue-600 underline">
                    https://kod.to/@{{ $record->kod }}
                </a>
            </p>
            <div class="mt-3 space-x-2">
                <x-filament::button
                    color="secondary"
                    tag="a"
{{--                    href="{{ route('filament.pages.hub-settings', ['kodSlug' => $record->kod]) }}"--}}
                >
                    Manage Hub
                </x-filament::button>

                <x-filament::button
                    color="danger"
                    tag="a"
{{--                    href="{{ route('filament.pages.disable-hub', ['kodSlug' => $record->kod]) }}"--}}
                >
                    Disable Hub
                </x-filament::button>
            </div>
        @else
            <p class="text-gray-500 text-sm">
                Hub is currently disabled for this Kod.
            </p>
            <div class="mt-3">
                <x-filament::button
                    color="success"
                    tag="a"
{{--                    href="{{ route('filament.pages.enable-hub', ['kodSlug' => $record->kod]) }}"--}}
                >
                    Enable Hub
                </x-filament::button>
            </div>
        @endif
    </x-filament::card>

    {{-- 5. ANALYTICS & INSIGHTS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Analytics & Insights</h3>
        <div class="text-sm text-gray-700 space-y-1">
            <p>
                <strong>Analytics:</strong>
                @if ($record->kod)
                    <span class="text-green-600 font-semibold">Enabled</span>
                @else
                    <span class="text-gray-500">Disabled</span>
                @endif
            </p>
            <p>
                <strong>Insights (AI):</strong>
                @if ($record->kod)
                    <span class="text-green-600 font-semibold">Enabled</span>
                @else
                    <span class="text-gray-500">Disabled</span>
                @endif
            </p>
        </div>

        <div class="mt-3">
            @if ($record->kod)
                <x-filament::button
                    color="secondary"
                    tag="a"
{{--                    href="{{ route('filament.pages.analytics', ['kodSlug' => $record->kod]) }}"--}}
                >
                    View Analytics
                </x-filament::button>
            @endif

            @if ($record->kod)
                <x-filament::button
                    color="secondary"
                    tag="a"
{{--                    href="{{ route('filament.pages.insights', ['kodSlug' => $record->kod]) }}"--}}
                >
                    View Insights
                </x-filament::button>
            @endif
        </div>
    </x-filament::card>

    {{-- 6. TEAM / MULTI-TENANCY (OPTIONAL) --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Team & Ownership</h3>
        @php
            // Example: If your Kod is owned by a user or a team, show that here
            $owner = $record->owner ?? null; // e.g. belongsTo(User::class)
            $team = $record->team ?? null;   // e.g. belongsTo(Team::class)
        @endphp

        @if ($owner)
            <p class="text-sm text-gray-600">
                <strong>Owner:</strong> {{ $owner->name ?? 'N/A' }}
            </p>
        @endif

        @if ($team)
            <p class="text-sm text-gray-600">
                <strong>Team:</strong> {{ $team->name }}
            </p>
            <div class="mt-2">
                <x-filament::button
                    color="secondary"
                    tag="a"
{{--                    href="{{ route('filament.pages.team-management', ['teamId' => $team->id]) }}"--}}
                >
                    Manage Team
                </x-filament::button>
            </div>
        @else
            <p class="text-gray-500 text-sm">
                This Kod is not assigned to any team.
            </p>
        @endif
    </x-filament::card>

    {{-- 7. ACTIONS FOOTER: TOGGLE ACTIVE, UPGRADE, ETC. --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold mb-2">Kod Actions</h3>
        <p class="text-sm text-gray-600">
            Manage Kod status, upgrade/downgrade, or remove.
        </p>
        <div class="mt-3 flex items-center flex-wrap gap-2">
            <!-- Toggle Active -->
            @if ($record->is_active)
                <form
{{--                    action="{{ route('kod.deactivate', ['id' => $record->id]) }}"--}}
                    method="POST"
                >
                    @csrf
                    <x-filament::button color="danger">
                        Deactivate Kod
                    </x-filament::button>
                </form>
            @else
                <form
{{--                    action="{{ route('kod.activate', ['id' => $record->id]) }}"--}}
                    method="POST"
                >
                    @csrf
                    <x-filament::button color="success">
                        Activate Kod
                    </x-filament::button>
                </form>
            @endif

            <!-- Example: Upgrade or Renew -->
            <x-filament::button
                color="primary"
                tag="a"
{{--                href="{{ route('filament.pages.renew-kod', ['kodSlug' => $record->kod]) }}"--}}
            >
                Renew / Upgrade
            </x-filament::button>

            <!-- Example: Delete Kod -->
            <form
                onsubmit="return confirm('Are you sure you want to delete this Kod? This action cannot be undone.');"
{{--                action="{{ route('kod.delete', ['id' => $record->id]) }}"--}}
                method="POST"
            >
                @csrf
                @method('DELETE')
                <x-filament::button color="danger" outlined>
                    Delete Kod
                </x-filament::button>
            </form>
        </div>
    </x-filament::card>
</div>
