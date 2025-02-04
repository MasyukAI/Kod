<div
    @open-modal="document.body.classList.add('modal-open')"
    @close-modal="document.body.classList.remove('modal-open')"
>
    <script src="
        https://cdn.jsdelivr.net/npm/tesseract.js@6.0.0/dist/tesseract.min.js
    "></script>

    <script>
        async function performOCR(file) {
            // 1) Create a Tesseract.js worker for English (eng)
            const worker = await Tesseract.createWorker('eng', 1, {
                logger: (m) => console.log('[Tesseract Log]', m),
            });

            // 2) Run OCR on the file
            const { data: { text } } = await worker.recognize(file);
            console.log('[performOCR] OCR text:', text);

            // 3) Terminate the worker to free resources
            await worker.terminate();

            // 4) Return an array or string, whichever suits your usage
            // If you want to parse "codes", do that here. For now we just return [text]
            return [text];
        }
    </script>
    <x-ocr.button />
    <x-ocr.upload-modal />
    <x-ocr.camera-modal />
</div>
