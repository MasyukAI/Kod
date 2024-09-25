<?php

/** @noinspection DuplicatedCode */

namespace App\Livewire;

use App\Models\Kod;
use App\Models\Kod as KodModel;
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

    protected ?string $theKod = null;

    protected ?string $theSub = null;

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
                    if (Str::length($parts[0]) === 2) {
                        [$this->country, $this->theKod] = $parts;
                    } else {
                        return redirect(config('app.url'));
                    }
                } else {
                    return redirect(config('app.url'));
                }
            } else {
                $this->theKod = $this->inputKod;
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
        $kodWithoutAt = Str::startsWith($this->theKod, '@')
            ? Str::replaceFirst('@', '', $this->theKod)
            : $this->theKod;

        $query = KodModel::withoutGlobalScopes(['user']);

        $query->where('kod', $kodWithoutAt)->where('parent_id')->where('country', $this->country);

        $this->kod = $query->first();
    }
}
