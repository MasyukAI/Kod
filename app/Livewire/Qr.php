<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Generator;

class Qr extends Component
{
    public Model $record;

    public function qr()
    {
        if ($this->record->parent_id) {
            return (new Generator())->size(200)->generate(config('app.url').'/'.$this->record->sub);
        }

        return (new Generator())->size(200)->generate(config('app.url').'/'.$this->record->kod);
    }
}
