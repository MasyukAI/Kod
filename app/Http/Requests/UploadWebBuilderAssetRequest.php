<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

final class UploadWebBuilderAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif'],
        ];
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    public function messages(): array
    {
        return [
            'file.required' => 'Please choose an image to upload.',
            'file.file' => 'The uploaded asset must be a valid file.',
            'file.max' => 'Builder uploads must be 5 MB or smaller.',
            'file.mimes' => 'Only JPG, PNG, WEBP, and GIF images are allowed.',
        ];
    }
}
