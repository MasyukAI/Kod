<?php

namespace App\Filament\Account\Resources\KodResource\RelationManagers;

use App\Enums\KodType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Livewire\Component as Livewire;

class ActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'actions';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return class_basename($pageClass) === 'KodAction';
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        return $form
            ->columns(2)
            ->schema([
                Forms\Components\TextInput::make('name'),
                Forms\Components\Select::make('type')
                    ->columnStart(1)
                    ->columns(1)
                    ->required()
                    ->markAsRequired(false)
                    ->live()
                    ->options(KodType::class)
                    ->hiddenOn('edit'),
                Forms\Components\RichEditor::make('value')
                    ->columnSpanFull()
                    ->markAsRequired(false)
                    ->disableToolbarButtons(['attachFiles'])
                    ->required()
                    ->visible(fn (Get $get) => $get('type') === 'message'),
                Forms\Components\TextInput::make('value')
                    ->columnSpanFull()
                    ->markAsRequired(false)
                    ->required()
                    ->prefix('https://')
                    ->visible(fn (Get $get) => $get('type') === 'url'),
                Forms\Components\Toggle::make('is_active')
                    ->columnStart(1)
                    ->label('Active')
                    ->before(function ($state) {
                        if ($state) {
                            if ($this->getOwnerRecord()->action()) {
                                $this->getOwnerRecord()->action()->update(['is_active' => false]);
                            }
                        }
                    }),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordClasses('actions-action')
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Tables\Columns\TextColumn::make('name')
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="font-bold">'.$state.'</span>')),
                            Split::make([
                                Tables\Columns\TextColumn::make('type')
                                    ->columnStart(1)
                                    ->grow(false)
                                    ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-type-style">'.KodType::fromValue($state)->getLabel().'</span>')),
                                Tables\Columns\TextColumn::make('value')
                                    ->html()
                                    ->searchable()
                                    ->lineClamp(1)
                                    ->wrap()
                                    ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                            ]),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                Tables\Columns\ToggleColumn::make('is_active')
                                    ->alignEnd()
                                    ->label('Active')
                                    ->beforeStateUpdated(function ($record) {
                                        if (! $record->is_active) {
                                            if ($this->getOwnerRecord()->action()) {
                                                $this->getOwnerRecord()->action()->update(['is_active' => false]);
                                            }
                                        }
                                    })
                                    ->afterStateUpdated(function (Model $record, Livewire $livewire) {
                                        if (empty($this->getOwnerRecord()->action())) {
                                            $this->getOwnerRecord()->update(['is_active' => false]);
                                        }
                                        //                                        $livewire->dispatch('open-modal', id: 'action');
                                        $livewire->dispatch('refreshKod');
                                    }),
                            ]),
                    ]),
            ])
            ->contentGrid([
                'sm' => 1,
            ])
            ->filters([
                //                Tables\Filters\SelectFilter::make('type')
                //                    ->options(KodType::class),
                //                Tables\Filters\TrashedFilter::make(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->modalHeading('Create Action')
                    ->label('Create Action')
                    ->createAnother(false)
                    ->after(function (Model $record, Livewire $livewire) {
                        if (empty($this->getOwnerRecord()->action())) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                        }
                        $livewire->dispatch('refreshKod');
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading(fn ($record) => 'Edit '.KodType::fromValue($record->type)->getLabel())
                    ->after(function ($record, Livewire $livewire) {
                        if (! $record->is_active) {
                            if (empty($this->getOwnerRecord()->action())) {
                                $this->getOwnerRecord()->update(['is_active' => false]);
                            }
                        }
                        $livewire->dispatch('refreshKod');
                    }),
                Tables\Actions\DeleteAction::make(),
                //                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                //                Tables\Actions\BulkActionGroup::make([
                //                    Tables\Actions\DeleteBulkAction::make(),
                //                    Tables\Actions\RestoreBulkAction::make(),
                //                    Tables\Actions\ForceDeleteBulkAction::make(),
                //                ]),
            ])
//            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
//                SoftDeletingScope::class,
//            ]))
            ->emptyStateHeading('No action yet')
            ->emptyStateDescription(function () {
                return $this->ownerRecord->parent_id ? 'Create an action to start using your Sub' : 'Create an action to start using your Kod';
            })
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Create Action')
                    ->icon('heroicon-m-plus')
                    ->button(),
            ]);
    }
}
