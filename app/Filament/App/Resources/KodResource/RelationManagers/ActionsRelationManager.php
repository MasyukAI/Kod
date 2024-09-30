<?php

namespace App\Filament\App\Resources\KodResource\RelationManagers;

use App\Filament\App\ActionType\DisplayMessage;
use App\Filament\App\ActionType\OpenSecureURL;
use App\Models\Action;
use App\Models\ActionType;
use Filament\Actions\StaticAction;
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
    public static bool $valid = false;

    public static string $actionType = '';

    protected static ?bool $urlFormat = null;

    protected static string $relationship = 'actions';

    protected static ?bool $urlValidity = null;

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return class_basename($pageClass) === 'Actions';
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        $fields = $this->selectField();

        $fields = array_merge($fields, OpenSecureURL::getFields());
        $fields = array_merge($fields, DisplayMessage::getFields());

        // Merge bottom fields
        $fields = array_merge($fields, $this->bottomField());

        return $form
            ->schema(
                $fields
            )->model(Action::class);
    }

    protected function selectField()
    {
        return [
            Forms\Components\Select::make('action_type_id')
                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                ->columnSpan(1)
                ->required()
                ->live()
                ->relationship('type', 'action', fn ($query) => $query->orderBy('id', 'asc'))
                ->afterStateUpdated(function ($state) {
                    self::$actionType = ActionType::find($state)->action;
                })
                ->hiddenOn('edit'),
        ];
    }

    protected function bottomField()
    {
        return [
            Forms\Components\TextInput::make('name')
                ->autocapitalize('words')
                ->columnSpan(1)
                ->columnStart(1)
                ->label('Name'),
            Forms\Components\Toggle::make('is_active')
                ->columnStart(1)
                ->label('Active')
                ->default(true)
                ->before(function ($state) {
                    if ($state) {
                        if ($this->getOwnerRecord()->action) {
                            $this->getOwnerRecord()->action->update(['is_active' => false]);
                        }
                    }
                }),
        ];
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
                                ->searchable()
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
                                            if ($this->getOwnerRecord()->action) {
                                                $this->getOwnerRecord()->action->update(['is_active' => false]);
                                            }
                                        }
                                    })
                                    ->afterStateUpdated(function (Model $record, Livewire $livewire) {
                                        if (empty($this->getOwnerRecord()->action)) {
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
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->hidden(fn () => $this->getOwnerRecord()->preset_id)
                    ->icon('heroicon-m-plus')
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->color(fn (): string => self::$valid ? 'primary' : 'gray');
                        $action->disabled(fn (): bool => ! self::$valid !== false);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->createAnother(false)
                    ->mutateFormDataUsing(function ($data) {
                        //                        if ($data['action_type_id'] == 3) {
                        //                            $data['value'] = $data['value_message'];
                        //                        } elseif ($data['action_type_id'] == 4 || $data['action_type_id'] == 5 || $data['action_type_id'] == 6 || $data['action_type_id'] == 7) {
                        //                            $data['value'] = $data['value_protocol'];
                        //                        } else {
                        //                            $data['value'] = $data['value_url'];
                        //                        }
                        //
                        //                        unset($data['value_protocol']);
                        //                        unset($data['value_message']);
                        //                        unset($data['value_url']);

                        $action = ActionType::find($data['action_type_id']);
                        $className = ucfirst(Str::camel($action->action));
                        $classWithNamespace = "App\\Filament\\App\\ActionTypeInterface\\$className";
                        $data = $classWithNamespace::setMutateDataForm($data);

                        return $data;
                    })
                    ->after(function (Model $record, Livewire $livewire) {
                        if (empty($this->getOwnerRecord()->action)) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                        }
                        $livewire->dispatch('refreshKod');
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mountUsing(function (Form $form, $record) {
                        $className = ucfirst(Str::camel($record->type->action));
                        $classWithNamespace = "App\\Filament\\App\\ActionTypeInterface\\$className";
                        $data = $classWithNamespace::getDataFillForm($record);
                        $form->fill($data);
                    })
                    ->modalHeading(fn ($record) => 'Edit '.($record->name ?? 'Action'))
                    ->mutateFormDataUsing(function ($data, $record) {
                        //                        if ($record['action_type_id'] == 3) {
                        //                            $data['value'] = $data['value_message'];
                        //                        } elseif ($record['action_type_id'] == 4 || $record['action_type_id'] == 5 || $record['action_type_id'] == 6 || $record['action_type_id'] == 7) {
                        //                            $data['value'] = $data['value_protocol'];
                        //                        } else {
                        //                            $data['value'] = $data['value_url'];
                        //                        }
                        //
                        //                        unset($data['value_protocol']);
                        //                        unset($data['value_message']);
                        //                        unset($data['value_url']);
                        $data = OpenSecureURL::setMutateDataForm($data);

                        return $data;
                    })
                    ->after(function ($record, Livewire $livewire) {
                        if (! $record->is_active) {
                            if (empty($this->getOwnerRecord()->action)) {
                                $this->getOwnerRecord()->update(['is_active' => false]);
                                $livewire->dispatch('refreshKod');
                            }
                        }
                    }),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn ($record) => (bool) $record->is_active)
                    ->after(function ($record, Livewire $livewire) {
                        if (empty($this->getOwnerRecord()->action)) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                            $livewire->dispatch('refreshKod');
                        }
                    }),
                //                Tables\Actions\ForceDeleteAction::make(),
                //                Tables\Actions\RestoreAction::make(),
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
                        if (empty($this->getOwnerRecord()->action)) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                        }
                        $livewire->dispatch('refreshKod');
                    }),
            ])
            ->paginated(false);
    }

    protected function mainField()
    {
        return [

            Forms\Components\TextInput::make('value_protocol')
                ->label('Data')
                ->columnSpanFull()
                ->live()
                ->afterStateUpdated(fn ($state) => $state != null ? self::$urlValidity = true : self::$urlValidity = false)
                ->required()
                ->visible(function (Get $get) {
                    $protocol = ActionType::find($get('action_type_id'))?->protocol;

                    return Str::startsWith($protocol, 'facetime') || Str::startsWith($protocol, 'whatsapp') || Str::startsWith($protocol, 'tel') || Str::startsWith($protocol, 'googlemaps');
                }),
            Forms\Components\TextInput::make('name')
                ->autocapitalize('words')
                ->columnSpan(1)
                ->columnStart(1)
                ->label('Name'),
            Forms\Components\Toggle::make('is_active')
                ->columnStart(1)
                ->label('Active')
                ->default(true)
                ->before(function ($state) {
                    if ($state) {
                        if ($this->getOwnerRecord()->action) {
                            $this->getOwnerRecord()->action->update(['is_active' => false]);
                        }
                    }
                }),
        ];
    }
}
