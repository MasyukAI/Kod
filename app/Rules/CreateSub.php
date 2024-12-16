<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\Kod;
use App\Models\Preset;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class CreateSub implements ValidationRule
{
    public function __construct(private $kodId) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (strlen($value) < 1 || strlen($value) > 33) {
            $fail('The Sub must not exceed 33 characters.');
        }

        if (! preg_match('/^[A-Za-z0-9~\-_.]+$/', $value)) {
            $fail('The Sub may only contain letters, numbers, and the symbols ~, -, _, and .');
        }

        $exists = Kod::where('kod', $value)
            ->where('parent_id', $this->kodId)
            ->exists();

        if ($exists) {
            $fail('This Sub has already been created.');
        }

        $preset = Preset::where('sub', $value)->exists();

        if ($preset) {
            $fail('This Sub is reserved for a preset.');
        }
    }
}
