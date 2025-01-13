<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class ValidateUrl implements ValidationRule
{
    public function __construct(private $protocol, private $record = null) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->record) {
            $parsedUrl = parse_url($this->protocol.$value);

            $hostAndPath = $parsedUrl['host'].($parsedUrl['path'] ?? '');

            $self = config('filament.domain').'/'.$this->record->fullKod;

            if ($hostAndPath === $self) {
                $fail('The URL is not permitted');

                return;
            }
        }

        if (! filter_var($this->protocol.$value, FILTER_VALIDATE_URL)) {
            $fail('The URL is not in a valid format.');
        }
    }
}
