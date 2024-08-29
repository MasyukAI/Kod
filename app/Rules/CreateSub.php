<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CreateSub implements ValidationRule
{
    public function __construct(private $kodId) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isUnique = ! \DB::table('kods')
            ->where('kod', $value)
            ->where('parent_id', $this->kodId)
            ->exists();

        if (! $isUnique) {
            $fail('This Sub has already been created.');
        }

        if (strlen($value) < 1 || strlen($value) > 33) {
            $fail('The Sub must not exceed 33 characters.');
        }

        if (! preg_match('/^[A-Za-z0-9~\-_.]+$/', $value)) {
            $fail('The Sub may only contain letters, numbers, and the symbols ~, -, _, and .');
        }
    }
}
