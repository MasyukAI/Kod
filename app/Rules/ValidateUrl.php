<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Exception;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

final class ValidateUrl implements ValidationRule
{
    public function __construct(private $protocol, private $response = null, private $record = null) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $parsedUrl = parse_url($this->protocol.$value);

        $hostAndPath = $parsedUrl['host'].(isset($parsedUrl['path']) ? $parsedUrl['path'] : '');

        $self = config('filament.domain').'/'.$this->record?->fullKod;

        if ($hostAndPath === $self) {
            $fail('The URL is not permitted');

            return;
        }

        if ($this->response) {
            if (! $this->response->successful()) {
                $fail('The URL could not be accessed');

                return;
            }
        }

        if (! filter_var($this->protocol.$value, FILTER_VALIDATE_URL)) {
            $fail('The URL is not in a valid format.');

            return;
        }

        if ($this->record?->preset_id) {
            $url = $this->record->preset->prefix ? $this->protocol.$this->record->preset->prefix.$value : $this->protocol.$value.$this->record->preset->suffix;
        } else {
            $url = $this->protocol.$value;
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Referer' => 'https://www.google.com/',
            ])->get($url);

            if (! $response->successful()) {
                $fail('The URL could not be accessed');
            }
        } catch (Exception $e) {
            $fail('The URL could not be accessed');
        }
    }
}
