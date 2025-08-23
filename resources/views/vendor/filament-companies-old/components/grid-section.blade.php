@props(['title','description'])

<x-filament-schemas::grid
    :default="1" :md="2"
    {{ $attributes->class(['pt-6 gap-4 filament-companies-old-grid-section']) }}
>
    <div class="col-span-1">
        <h3 class="text-lg font-medium filament-companies-grid-title">{{ $title }}</h3>
        <p class="mt-1 text-sm text-gray-500 filament-companies-grid-description">
            {{ $description }}
        </p>
    </div>

    <div class="col-span-1">
        {{ $slot }}
    </div>
</x-filament-schemas::grid>
