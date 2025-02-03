/*******************************************************************
 * File: resources/js/kod-ocr.js
 * Using the 3-argument createWorker() from api.md
 *******************************************************************/
import { createWorker } from 'tesseract.js';

// We'll keep a single worker instance. If you want multiple workers or
// repeated scans, you can reuse this or create more as needed.
let worker = null;

// Allowed Kod characters: a-z, A-Z, 0-9, -, ., _, ~, /
const VALID_KOD_PATTERN = /^[a-zA-Z0-9\-\._~\/]+$/;

// We’ll store possible bracket chars Tesseract might confuse
const LEFT_BRACKETS  = /[<＜\{｛⟨〈《【［]/g;
const RIGHT_BRACKETS = /[>＞\}｝⟩〉》】］]/g;

/**
 * Initialize the worker using the older 3-argument signature:
 *   createWorker('eng', 1, { logger, errorHandler, ... })
 */
async function initializeWorker() {
    if (!worker) {
        // The second argument '1' sets OEM=1 (LSTM only).
        // The third argument is the options object with logger, paths, etc.
        worker = await createWorker('eng', 1, {
            // If you see a "could not be cloned" error,
            // either remove the logger or define a top-level function, e.g. `myLogger`
            logger: (m) => console.log('[Tesseract Log]', m),
            errorHandler: (err) => console.error('Tesseract Worker Error:', err),
            // Optionally: workerPath, langPath, corePath, etc.
        });

        // The 3-arg approach *automatically* loads & initializes on .recognize() call.
        // If you want to set Tesseract parameters (like a char whitelist), do so now:
        //
        //   await worker.setParameters({
        //       tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-._~/',
        //   });
        //
        // This is optional. You can skip it if default Tesseract behavior is enough.
    }
    return worker;
}

/**
 * Perform OCR on the provided image (File/Blob).
 * The worker automatically loads the language
 * the first time you call `.recognize()`.
 */
export async function performOCR(imageFile) {
    console.log('[kod-ocr.js] Starting OCR process using 3-arg createWorker style...');

    // 1) Ensure we have a worker
    const tesseractWorker = await initializeWorker();

    // 2) Recognize text in the image
    const { data: { text } } = await tesseractWorker.recognize(imageFile);
    console.log('[kod-ocr.js] Raw OCR text:', text);

    // 3) Look for bracketed <kod>
    let matches = text.match(/<[^<>]+>/g);
    if (!matches) {
        // Attempt broader bracket-likes
        const bracketPattern = new RegExp(
            `${LEFT_BRACKETS.source}[^${LEFT_BRACKETS.source}${RIGHT_BRACKETS.source}]+${RIGHT_BRACKETS.source}`,
            'g'
        );
        matches = text.match(bracketPattern);
    }

    if (!matches) {
        // No bracketed content found
        return [];
    }

    // 4) Clean each match, fix OCR confusions, filter by Kod pattern
    const codes = matches.map(match => {
        // Remove bracket-like chars + whitespace
        let code = match
            .replace(LEFT_BRACKETS, '')
            .replace(RIGHT_BRACKETS, '')
            .replace(/\s+/g, '');

        // Fix common OCR mistakes (optional)
        code = code
            .replace(/[0O]/g, '0') // O -> 0
            .replace(/[1I]/g, '1') // I -> 1
            .replace(/[2Z]/g, '2')
            .replace(/[5S]/g, '5')
            .replace(/[8B]/g, '8');

        return code;
    }).filter(code => VALID_KOD_PATTERN.test(code));

    console.log('[kod-ocr.js] Final Kods detected:', codes);

    return codes;
}

/**
 * Cleanup if you really want to free the worker from memory.
 * The next OCR call will re-initialize from scratch.
 */
export async function cleanup() {
    if (worker) {
        await worker.terminate();
        worker = null;
        console.log('[kod-ocr.js] Worker terminated.');
    }
}


// import { createWorker } from 'tesseract.js';
//
// // Initialize worker
// let worker = null;
//
// async function initializeWorker() {
//     if (!worker) {
//         worker = await createWorker('eng', 1, {
//             logger: m => console.log(m),
//             errorHandler: err => console.error('Worker Error:', err)
//         });
//     }
//     return worker;
// }
//
// export async function performOCR(imageFile) {
//     try {
//         console.log('Starting OCR process...');
//
//         // Create an image element
//         const img = document.createElement('img');
//
//         return new Promise((resolve, reject) => {
//             img.onload = async () => {
//                 try {
//                     // Initialize worker
//                     const worker = await initializeWorker();
//
//                     console.log('Starting recognition...');
//                     const { data: { text } } = await worker.recognize(img);
//                     console.log('Raw OCR text:', text);
//
//                     // First try exact pattern <TEXT>
//                     let matches = text.match(/<[^<>]+>/g);
//
//                     // If no matches, try with flexible spacing
//                     if (!matches) {
//                         // This pattern looks for < followed by text and >, allowing for some spacing variations
//                         matches = text.match(/[<＜]\s*[A-Z0-9]+\s*[>＞]/g);
//                     }
//
//                     // If still no matches, try with common OCR misrecognitions
//                     if (!matches) {
//                         // Look for various bracket-like characters that OCR might confuse
//                         const leftBrackets = '[<＜{｛⟨〈《【［]';
//                         const rightBrackets = '[>＞}｝⟩〉》】］]';
//                         const pattern = new RegExp(`[${leftBrackets}]\\s*[A-Z0-9]+\\s*[${rightBrackets}]`, 'g');
//                         matches = text.match(pattern);
//                     }
//
//                     if (matches) {
//                         // Clean up and validate matches
//                         const codes = matches
//                             .map(match => {
//                                 // Remove all bracket variations and whitespace
//                                 let code = match.replace(/[<＜{｛⟨〈《【［>＞}｝⟩〉》】］\s]/g, '');
//                                 // Convert common OCR mistakes
//                                 code = code
//                                     .replace(/[0O]/g, '0')  // Convert O to 0
//                                     .replace(/[1I]/g, '1')  // Convert I to 1
//                                     .replace(/[2Z]/g, '2')  // Convert Z to 2
//                                     .replace(/[5S]/g, '5')  // Convert S to 5
//                                     .replace(/[8B]/g, '8')  // Convert B to 8
//                                     .toUpperCase();
//                                 return code;
//                             })
//                             .filter(code => /^[A-Z0-9]+$/.test(code)); // Only keep valid codes
//
//                         resolve(codes);
//                     } else {
//                         resolve([]);
//                     }
//                 } catch (error) {
//                     console.error('OCR Processing Error:', error);
//                     reject(error);
//                 }
//             };
//
//             img.onerror = () => {
//                 reject(new Error('Failed to load image'));
//             };
//
//             // Create object URL from file
//             img.src = URL.createObjectURL(imageFile);
//         });
//     } catch (error) {
//         console.error('OCR Error:', error);
//         throw error;
//     }
// }
//
// // Cleanup function to terminate worker
// export async function cleanup() {
//     if (worker) {
//         await worker.terminate();
//         worker = null;
//     }
// }
