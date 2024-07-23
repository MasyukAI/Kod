<?php

namespace App\Filament\Account\Resources\KodResource\Pages;

use App\Filament\Account\Resources\KodResource;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class LinksKod extends EditRecord
{
    protected static string $resource = KodResource::class;

    protected static ?string $navigationLabel = 'Links';

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public function getTitle(): string
    {
        return $this->getRecord()->parent_id ? '< '.$this->getRecord()->primary->kod.'/'.$this->getRecord()->kod.' > ' : '< '.$this->getRecord()->kod.' > Overview';
    }

    public function form(Form $form): Form
    {
        return static::getResource()::links($form);
    }

    public function getRecordTitle(): string
    {
        return $this->record->kod;
    }
}
