<?php

/** @noinspection DuplicatedCode */

namespace App\Livewire;

use App\Models\Kod;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.hub')]
class Hub extends Component
{
    public ?Kod $kod;

    public $subs;

    #[Validate('max:71|regex:/^[a-zA-Z0-9~._@\/-]+$/')]
    public string $inputKod;

    protected ?string $first = null;

    protected ?string $second = null;

    protected ?string $country = null;

    public function mount($inputKod)
    {
        $tempInputKod = $this->sanitize($inputKod);

        if ($tempInputKod === $inputKod) {
            $this->inputKod = $inputKod;
        } else {
            return redirect(config('app.url'));
        }

        if (! empty($this->inputKod)) {
            if (str_contains($this->inputKod, '/')) {
                $parts = explode('/', $this->inputKod);

                if (count($parts) === 2) {
                    [$this->first, $this->second] = $parts;
                } elseif (count($parts) === 3) {
                    [$this->country, $this->first, $this->second] = $parts;
                }
            }

            $this->validate();
            $this->query();
        }

        if (is_null($this->kod) || ! $this->kod->is_active) {
            return redirect(config('app.url'));
        }

        $this->subs = $this->kod->hub()
            ->with('actions')
            ->whereIsActive(true)
            ->orderBy('sort', 'asc') // Replace 'column_name' with your actual column name
            ->get();
    }

    protected function sanitize(string $inputKod): string
    {
        return preg_replace('/[^a-zA-Z0-9~._@\/-]/', '', $inputKod);
    }

    protected function query(): void
    {
        $tempInputKod = Str::startsWith($this->inputKod, '@')
            ? Str::replaceFirst('@', '', $this->inputKod)
            : $this->inputKod;

        $query = Kod::withoutGlobalScopes(['user']);

        if ($this->first && $this->second) {
            $query = Str::length($this->first) === 2
                ? $query->where('kod', $this->second)->where('country', $this->first)
                : $query->where('sub', $tempInputKod)->where('country', $this->country);
        } else {
            $query = $query->where('kod', $tempInputKod)->where('parent_id')->where('country', $this->country);
        }

        $this->kod = $query->first();
    }
}
