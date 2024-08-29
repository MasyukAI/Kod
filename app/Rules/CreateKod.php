<?php

namespace App\Rules;

use App\Models\Kod;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CreateKod implements ValidationRule
{
    public function __construct(private $affix) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $kod = ($this->affix === 'postfix') ? $value.'kod' : 'kod'.$value;

        if (Kod::withoutGlobalScopes(['user'])->where('kod', $kod)->where('parent_id')->exists()) {
            $fail('The Kod has already been taken.');
        }

        if (strlen($value) < 5 || strlen($value) > 33) {
            $fail('The Kod must be between 5 and 30 characters.');
        }

        if (! preg_match('/^[A-Za-z0-9~\-_.]+$/', $value)) {
            $fail('The Kod may only contain letters, numbers, and the symbols ~, -, _, and ., and must be between 5 and 33 characters.');
        }
    }
}
