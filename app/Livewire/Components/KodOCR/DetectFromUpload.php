<?php

/*******************************************************************
 * File: app/Livewire/Components/KodOCR/DetectFromUpload.php
 *******************************************************************/

namespace App\Livewire\Components\KodOCR;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DetectFromUpload extends Component
{
    use WithFileUploads;

    public $image = null;       // Bound to <input type="file">
    public $processing = false; // Track state
    public $detectedKods = [];  // Holds recognized Kods

    // Basic validation rules
    protected $rules = [
        'image' => 'required|image|max:10240', // up to 10MB
    ];

    protected $messages = [
        'image.required' => 'Please select an image to upload.',
        'image.image'    => 'The file must be an image.',
        'image.max'      => 'The image must not be larger than 10MB.',
    ];

    /**
     * Called when the front-end script finishes OCR
     * and has an array (or single string) of codes to pass in.
     */
    public function handleKodDetected($codes)
    {
        if (!is_array($codes)) {
            $codes = [$codes];
        }

        // Append any new Kods to $detectedKods
        foreach ($codes as $kod) {
            if (! in_array($kod, $this->detectedKods)) {
                $this->detectedKods[] = $kod;
                logger()->info('Detected Kod via OCR', [
                    'kod' => $kod,
                    'time' => now()->toDateTimeString(),
                ]);

                // Bubble event up if a parent or something else listens
                $this->dispatch('kod-detected', $kod);
            }
        }

        $count = count($codes);
        $message = $count === 1
            ? "Successfully detected kod: {$codes[0]}"
            : "Successfully detected {$count} kods";

        session()->flash('message', $message);
    }

    /**
     * If an OCR or validation error occurs, you call this
     * from JavaScript using $wire.setError('processing', 'message')
     */
    public function setError($field, $message)
    {
        $this->addError($field, $message);
        $this->processing = false;
        $this->image = null;
    }

    /**
     * Render the Blade view
     */
    public function render()
    {
        return view('livewire.components.kod-ocr.detect-from-upload');
    }
}
