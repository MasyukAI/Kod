<div
    @open-modal="document.body.classList.add('modal-open')"
    @close-modal="document.body.classList.remove('modal-open')"
>
    <x-ocr.button />
    <x-ocr.upload-modal />
    <x-ocr.camera-modal />
</div>
