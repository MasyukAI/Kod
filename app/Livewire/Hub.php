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
            $kodWithoutAt = preg_replace('/^@/', '', $this->inputKod);

            if (str_contains($kodWithoutAt, '/')) {
                $parts = explode('/', $kodWithoutAt);

                if (count($parts) === 2) {
                    if (Str::length($parts[0]) === 2) {
                        [$this->country, $this->theKod] = $parts;
                    } else {
                        redirect('/');
                    }
                } elseif (count($parts) >= 3) {
                    redirect('/');
                }
            } else {
                $this->theKod = $kodWithoutAt;
            }

            $this->validate();
            $this->query();
        }

        if (is_null($this->kod)) {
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
        $query = KodModel::withoutGlobalScopes(['user'])
            ->where('kod', $this->theKod)->where('parent_id')
            ->where('country', $this->country)
            ->where('is_active', true);

        $this->kod = $query->first();
    }
}
