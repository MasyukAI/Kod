<div
    @open-modal="document.body.classList.add('modal-open'); $dispatch('resetOcr');"
    @close-modal="document.body.classList.remove('modal-open'); "
>
    <x-ocr.button />
    <x-ocr.upload-modal />
{{--    <x-ocr.camera-modal />--}}
    <x-ocr.kod-selection-modal />
</div>
