@php
    use Wallo\FilamentCompanies\Enums\Provider;
@endphp

@props([
    'errorMessage' => null,
])

<div class="mt-6 filament-companies-socialite">
    <div
        class="filament-companies-socialite-divider flex flex-row items-center justify-between py-4 text-gray-900 dark:text-white">
        <hr class="w-full mr-2">
        {{ __('filament-companies::default.subheadings.auth.login') }}
        <hr class="w-full ml-2">
    </div>

    @if ($errorMessage)
        <div class="mt-6 text-center text-sm text-danger-600 dark:text-danger-500">{!! $errorMessage !!}</div>
    @endif

    <div class="filament-companies-socialite-button-container flex flex-wrap items-center justify-center gap-6">
        @foreach (Provider::cases() as $provider)
            @if ($provider->isEnabled())
                <a href="https://{{ config('filament.app_domain').'/oauth/'.$provider->value }}">
                    @if($provider->value === 'google')
                        {{ view('filament-companies::components.socialite-icons.google') }}
                    @else
                        {{ $provider->getIconView() }}
                    @endif
                </a>
            @endif
        @endforeach
    </div>
</div>

