<div
    @open-modal="document.body.classList.add('modal-open')"
    @close-modal="document.body.classList.remove('modal-open')"
>
    <x-image-upload.button />
    <x-image-upload.upload-modal />
    <x-image-upload.camera-modal />
</div>
