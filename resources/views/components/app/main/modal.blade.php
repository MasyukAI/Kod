<div>
    <x-filament::modal
        width="max-w-[90vw] sm:max-w-md md:max-w-prose"
        displayClasses="displayClasses"
        id="message-dialog"
    >
        <x-slot name="heading">
            <span class="text-gray-700 dark:text-white">{{ $this->getMessage(true) }}</span>
        </x-slot>
        <div class="text-black dark:text-white">
            {!! $this->getMessage() !!}
        </div>
    </x-filament::modal>

    <x-filament::modal
        width="max-w-[90vw] sm:max-w-md md:max-w-prose"
        displayClasses="displayClasses"
        id="action-unsupported"
    >
        <x-slot name="heading">
        </x-slot>
        {!! $this->getMessageActionUnsupported() !!}
    </x-filament::modal>

    <x-ocr.upload-modal />
    <x-ocr.kod-selection-modal />
</div>
