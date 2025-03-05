<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\Kod;
use App\Models\ReservedKod;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class CreateKod implements ValidationRule
{
    public function __construct(private bool $country, private string $affix, private ?bool $exists = null, private ?bool $reserved = null) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (mb_strlen((string) $value) < 5 || mb_strlen((string) $value) > 30) {
            $fail('The Kod must be between 5 and 30 characters.');

            return;
        }

        if (! preg_match('/^[A-Za-z0-9~\-_.]+$/', (string) $value)) {
            $fail('The Kod may only contain letters, numbers, and the symbols ~, -, _, and .');

            return;
        }

        if ($this->exists) {
            $fail('This Kod has already been taken.');

            return;
        }

        if ($this->reserved) {
            $fail('This Kod is reserved.');

            return;
        }

        $kod = ($this->affix === 'suffix') ? $value.'kod' : 'kod'.$value;

        $country = $this->country ? auth()->user()?->country?->iso2 : null;

        $exists = Kod::withoutGlobalScopes(['owner'])
            ->where('kod', $kod)
            ->whereNull('parent_id')
            ->where('country', $country)
            ->exists();

        if ($exists) {
            $fail('This Kod has already been taken.');

            return;
        }

        if ($country) {
            $reserved = ReservedKod::where('kod', $value)
                ->whereNull('country')
                ->exists() || ReservedKod::where('kod', $value)->where('country', $country)->exists();
        } else {
            $reserved = ReservedKod::where('kod', $value)
                ->whereNull('country')
                ->exists();
        }

        if ($reserved) {
            $fail('This Kod is reserved.');

            return;
        }

        if (! preg_match('/^[A-Za-z0-9~\-_.]+$/', (string) $value)) {
            $fail('The Kod may only contain letters, numbers, and the symbols ~, -, _, and .');
        }
    }
}
