<div>
        <x-filament::modal
            width="max-w-[90vw] sm:max-w-md md:max-w-prose"
            displayClasses="displayClasses"
            id="message-dialog"
            :extraModalWindowAttributeBag="(new \Illuminate\View\ComponentAttributeBag)->merge([
                'x-bind:class' => '{\'dark-mode\': $store.theme.dark, \'light-mode\': !$store.theme.dark}'
            ])"
    >
        <x-slot name="heading">
            {{ $this->getMessage(true) }}
        </x-slot>
        {!! $this->getMessage() !!}
    </x-filament::modal>

    <x-filament::modal
            width="max-w-[90vw] sm:max-w-md md:max-w-prose"
            displayClasses="displayClasses"
            id="action-unsupported"
            :extraModalWindowAttributeBag="(new \Illuminate\View\ComponentAttributeBag)->merge([
                'x-bind:class' => '{\'dark-mode\': $store.theme.dark, \'light-mode\': !$store.theme.dark}'
            ])"
    >
        {!! $this->getMessageActionUnsupported() !!}
    </x-filament::modal>
</div>
