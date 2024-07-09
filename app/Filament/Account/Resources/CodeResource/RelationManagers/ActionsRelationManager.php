<?php

namespace App\Filament\Account\Resources\CodeResource\RelationManagers;

use App\Enums\CodeType;
use App\Models\Action;
use App\Models\Code;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Livewire\Component as Livewire;

class ActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'actions';

    public function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Forms\Components\Select::make('type')
                    ->required()
                    ->live()
                    ->options(CodeType::class)
                    ->hiddenOn('edit'),
                Forms\Components\RichEditor::make('value')
                    ->disableToolbarButtons(['attachFiles'])
                    ->required()
                    ->visible(fn (Get $get) => $get('type') === 'message'),
                Forms\Components\TextInput::make('value')
                    ->required()
                    ->prefix('https://')
                    ->visible(fn (Get $get) => $get('type') === 'url'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->before(function ($state) {
                        $action = Action::where('code_id', $this->ownerRecord->id)
                            ->where('is_active', true)
                            ->first();

                        if ($action && $state) {
                            $action->is_active = false;
                            $action->save();
                        }
                    }),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('is_active', 'desc')
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\TextColumn::make('type')
                        ->sortable()
                        ->grow(false)
                        ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.CodeType::fromValue($state)->getLabel().'</span>')),
                    Tables\Columns\TextColumn::make('value')
                        ->html()
                        ->lineClamp(1)
                        ->wrap()
                        ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                    Tables\Columns\ToggleColumn::make('is_active')
                        ->grow(false)
                        ->label('Active')
                        ->beforeStateUpdated(function (Model $record) {
                            if (! $record->is_active) {
                                $action = Action::where('code_id', $record->code_id)
                                    ->where('is_active', true)
                                    ->first();

                                if (! empty($action)) {
                                    $action->is_active = false;
                                    $action->save();
                                }
                            }
                        })
                        ->afterStateUpdated(function (Model $record, Livewire $livewire) {
                            $action = Action::where('code_id', $record->code_id)
                                ->where('is_active', true)
                                ->first();

                            if (empty($action)) {
                                Code::find($record->code_id)->update(['is_active' => false]);
                            }

                            $livewire->dispatch('refreshCode');
                        }),
                ])->from('sm'),

            ])
            ->contentGrid([
                'sm' => 1,
            ])
            ->filters([
                //                Tables\Filters\TrashedFilter::make(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add New Action')
                    ->createAnother(false)
                    ->after(function (Model $record, Livewire $livewire) {
                        $action = Action::where('code_id', $record->code_id)
                            ->where('is_active', true)
                            ->first();

                        if (empty($action)) {
                            Code::find($record->code_id)->update(['is_active' => false]);
                        }

                        $livewire->dispatch('refreshCode');
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading(fn (Model $record) => 'Edit '.CodeType::fromValue($record->type)->getLabel())
                    ->after(function (Model $record, Livewire $livewire) {
                        $action = Action::where('code_id', $record->code_id)
                            ->where('is_active', true)
                            ->first();

                        if (empty($action)) {
                            Code::find($record->code_id)->update(['is_active' => false]);
                        }

                        $livewire->dispatch('refreshCode');
                    }),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                    Tables\Actions\RestoreBulkAction::make(),
                //                    Tables\Actions\ForceDeleteBulkAction::make(),
                //                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]));
    }
}
