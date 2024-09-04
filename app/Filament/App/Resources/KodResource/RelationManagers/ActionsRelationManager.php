<?php

namespace App\Filament\App\Resources\KodResource\RelationManagers;

use App\Models\Action;
use App\Models\ActionType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Component as Livewire;

class ActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'actions';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        if ($ownerRecord->preset_id) {
            return false;
        }

        return class_basename($pageClass) === 'Actions';
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        return $form
            ->extraAttributes([
                //                'x-data' => 'createAction',
            ])
            ->schema([
                Forms\Components\Select::make('action_type_id')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                    ->columnSpan(1)
                    ->required()
                    ->live()
                    ->relationship('type', 'action', fn ($query) => $query->orderBy('id', 'asc'))
                    ->hiddenOn('edit'),
                Forms\Components\RichEditor::make('value')
                    ->label('Message')
                    ->columnSpanFull()
                    ->disableToolbarButtons(['attachFiles'])
                    ->required()
                    ->visible(fn (Get $get) => $get('action_type_id') == 3),
                Forms\Components\TextInput::make('value')
//                    ->extraAlpineAttributes(['x-model' => 'urlValue', '@input' => 'sanitizeUrl'])
                    ->label('URL')
//                    ->hintAction(Forms\Components\Actions\Action::make('Check URL')
//                        ->label('Check URL')
//                        ->icon('heroicon-m-clipboard')
//                        ->action(function (Get $get, Set $set, $state) {
//                            $protocol = ActionType::find($get('action_type_id'))?->protocol;
//
//                            $url = $state; // Assume 'url' is the field you are validating
//
//                            //                            dd($url);
//
//                            // Perform the HTTP POST request to validate the URL
////                            try {
////                                $response = Http::get($url);
////
////                                if ($response->successful()) {
////                                    // URL is valid, perform your logic here
////                                    $set('urlValidity', true);
////                                } else {
////                                    // URL is not valid
////                                    $set('urlValidity', false);
////                                }
////                            } catch (\Exception $e) {
////                                // Handle exceptions, such as connection failures
////                                $set('urlValidity', false);
////                            }
//
//                            $set('urlStatus', true);
//                        })

                    ->columnSpanFull()
                    ->live(debounce: 500)
                    ->required()
                    ->prefix(fn (Get $get) => ActionType::find($get('action_type_id'))->protocol, isInline: true)
                    ->visible(function (Get $get) {
                        $protocol = ActionType::find($get('action_type_id'))?->protocol;

                        return Str::startsWith($protocol, 'http');
                    }),
                Forms\Components\TextInput::make('facetime_value')
                    ->label('Email OR Phone')
                    ->columnSpanFull()
                    ->required()
                    ->visible(function (Get $get) {
                        $protocol = ActionType::find($get('action_type_id'))?->protocol;

                        return Str::startsWith($protocol, 'facetime');
                    }),
                //                Forms\Components\Hidden::make('urlValidity')
                //                    ->extraFieldWrapperAttributes(['x-model' => 'urlValidity']),
                //                Forms\Components\Placeholder::make('urlStatus')
                //                    ->columnSpanFull()
                //                    ->hiddenLabel()
                //                    ->visible(fn ($state) => $state)
                //                    ->content(function () {
                //                        return new HtmlString(Blade::render(
                //                            '<span x-show="urlValidity" class="text-green-500">URL is valid</span>
                //                                    <span x-show="!urlValidity" class="text-red-500">URL is invalid</span>'
                //                        ));
                //                    }),
                Forms\Components\TextInput::make('name')
                    ->columnSpan(1)
                    ->columnStart(1)
                    ->label('Name'),
                Forms\Components\Toggle::make('is_active')
                    ->columnStart(1)
                    ->label('Active')
                    ->default(true)
                    ->before(function ($state) {
                        if ($state) {
                            if ($this->getOwnerRecord()->action()) {
                                $this->getOwnerRecord()->action()->update(['is_active' => false]);
                            }
                        }
                    }),
            ])->model(Action::class);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(null)
            ->recordClasses('actions-action')
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftJoin('action_types', function (JoinClause $join) {
                    $join->on('actions.action_type_id', '=', 'action_types.id');
                })->select('actions.*', 'action_types.action as action');
            })
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Tables\Columns\TextColumn::make('name')
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style font-bold">'.$state.'</span>')),
                            Tables\Columns\TextColumn::make('action')
                                ->columnStart(1)
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="italic">'.$state.'</span>')),
                            Tables\Columns\TextColumn::make('value')
                                ->html()
                                ->searchable()
                                ->lineClamp(1)
                                ->wrap()
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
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
                    ->hidden(fn () => $this->getOwnerRecord()->preset_id)
                    ->icon('heroicon-m-plus')
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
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
                    ->modalHeading(fn ($record) => 'Edit '.($record->name ?? 'Action'))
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
            ])
//            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
//                SoftDeletingScope::class,
//            ]))
            ->emptyStateHeading('')
            ->emptyStateIcon('eos-keyboard-return')
            ->emptyStateDescription(function () {
                return $this->ownerRecord->parent_id
                    ? new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-eos-keyboard-return class="w-4 h-4" />
                <span class="ml-1 mr-1 align-middle">to start using your</span><x-untitledui-code-snippet-02 class="w-4 h-4" /></span>'))
                    : new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-eos-keyboard-return class="w-4 h-4" />
                <span class="ml-1 mr-1 align-middle">to start using your</span><x-untitledui-code-snippet class="w-4 h-4" /></span>'));
            })
            ->emptyStateActions([
                Tables\Actions\CreateAction::make('create')
                    ->icon('heroicon-m-plus')
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->extraModalWindowAttributes([
                        'class' => 'kods-create',
                    ])
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->createAnother(false)
                    ->after(function (Model $record, Livewire $livewire) {
                        if (empty($this->getOwnerRecord()->action())) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                        }
                        $livewire->dispatch('refreshKod');
                    }),
            ]);
    }
}
