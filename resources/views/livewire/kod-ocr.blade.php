<div
    @open-modal="document.body.classList.add('modal-open')"
    @close-modal="document.body.classList.remove('modal-open')"
>
    <x-kod-ocr.button />
    <x-kod-ocr.upload-modal />
    <x-kod-ocr.camera-modal />
</div>
