import { createWorker } from 'tesseract.js';

export async function performOCR(imageData) {
    try {
        console.log('Starting OCR process...');
        const worker = await createWorker({
            logger: m => console.log(m)
        });
        
        console.log('Loading language...');
        await worker.loadLanguage('eng');
        
        console.log('Initializing worker...');
        await worker.initialize('eng');
        
        console.log('Starting recognition...');
        const result = await worker.recognize(imageData);
        
        console.log('Recognition complete, terminating worker...');
        await worker.terminate();

        // Extract text between angle brackets
        const text = result.data.text;
        console.log('Raw OCR text:', text);
        const matches = text.match(/<([^>]+)>/g);
        
        if (matches) {
            // Remove angle brackets and return found codes
            return matches.map(match => match.slice(1, -1));
        }

        return [];
    } catch (error) {
        console.error('OCR Error:', error);
        throw error;
    }
}