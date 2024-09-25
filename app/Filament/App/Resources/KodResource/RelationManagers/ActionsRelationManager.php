<?php

namespace App\Filament\App\Resources\KodResource\RelationManagers;

use App\Models\Action;
use App\Models\ActionType;
use Filament\Actions\StaticAction;
use Filament\Forms;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Component as Livewire;

class ActionsRelationManager extends RelationManager
{
    protected static ?bool $urlFormat = null;

    protected static string $relationship = 'actions';

    protected static ?bool $urlValidity = null;

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        //        if ($ownerRecord->preset_id) {
        //            return false;
        //        }

        return class_basename($pageClass) === 'Actions';
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('action_type_id')
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                    ->columnSpan(1)
                    ->required()
                    ->live()
                    ->relationship('type', 'action', fn ($query) => $query->orderBy('id', 'asc'))
                    ->hiddenOn('edit'),
                Forms\Components\RichEditor::make('value_message')
                    ->label('Message')
                    ->columnSpanFull()
                    ->live(debounce: 500)
                    ->afterStateUpdated(fn ($state) => $state != null ? self::$urlValidity = true : self::$urlValidity = false)
                    ->disableToolbarButtons(['attachFiles'])
                    ->required()
                    ->visible(fn (Get $get) => $get('action_type_id') == 3),
                Forms\Components\TextInput::make('value_url')
                    ->autocapitalize(false)
                    ->afterStateUpdated(function (Set $set, $state) {
                        $newState = $this->processUrl($state);

                        $set('value_url', $newState);
                    })
//                    ->extraAlpineAttributes(['x-' => 'urlValue', '@input' => 'sanitizeUrl'])
                    ->label('URL')
                    ->hintAction(Forms\Components\Actions\Action::make('validateURL')
                        ->label('Validate URL')
                        ->color(function () {
                            return self::$urlFormat ? 'success' : 'grey';
                        })
                        ->icon('heroicon-m-clipboard')
                        ->action(function (Get $get, Set $set, $state) {
                            if ($state === null) {
                                self::$urlValidity = false;

                                return;
                            }
                            $protocol = ActionType::find($get('action_type_id'))?->protocol;

                            $url = $state;

                            try {
                                $response = Http::get($url);

                                if ($response->successful()) {
                                    // URL is valid, perform your logic here
                                    self::$urlValidity = true;
                                } else {
                                    // URL is not valid
                                    self::$urlValidity = false;
                                }
                            } catch (\Exception $e) {
                                // Handle exceptions, such as connection failures
                                self::$urlValidity = false;
                            }
                        }))
                    ->columnSpanFull()
                    ->suffixIcon(fn () => self::$urlValidity === true
                        ? 'heroicon-o-link'
                        : (self::$urlValidity === false ? 'bx-unlink' : null),
                        isInline: true
                    )
                    ->suffixIconColor(fn () => self::$urlValidity ? 'success' : 'danger')
                    ->live(debounce: 500)
                    ->required()
                    ->prefix(fn (Get $get) => ActionType::find($get('action_type_id'))->protocol, isInline: true)
                    ->visible(function (Get $get) {
                        $protocol = ActionType::find($get('action_type_id'))?->protocol;

                        return Str::startsWith($protocol, 'http');
                    }),
                Placeholder::make('test_link')
                    ->label('Test Link')
                    ->columnStart(1)
                    ->visible(fn (Get $get) => $get('action_type_id') == 1 || $get('action_type_id') == 2)
                    ->content(function (Get $get, Set $set): HtmlString {
                        $link = ActionType::find($get('action_type_id'))?->protocol.$get('value_url');

                        return new HtmlString(Blade::render('<a target="_blank" href="'.$link.'">'.$link.'</a>'));
                    }),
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
                            if ($this->getOwnerRecord()->action()) {
                                $this->getOwnerRecord()->action()->update(['is_active' => false]);
                            }
                        }
                    }),
            ])->model(Action::class);
    }

    protected function processUrl($url): ?string
    {
        $url = rtrim($url, '/');

        $urlWithoutProtocol = preg_replace('(^https?://)', '', $url);

        $validator = Validator::make(
            ['url' => 'http://'.$urlWithoutProtocol],
            ['url' => 'url']
        );

        if ($validator->fails()) {
            self::$urlFormat = false;
        } else {
            self::$urlFormat = true;
        }

        return $urlWithoutProtocol;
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
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->color(fn (): string => self::$urlValidity ? 'primary' : 'gray');
                        $action->disabled(fn (): bool => ! self::$urlValidity !== false);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->createAnother(false)
                    ->mutateFormDataUsing(function ($data) {
                        if ($data['action_type_id'] == 3) {
                            $data['value'] = $data['value_message'];
                        } elseif ($data['action_type_id'] == 4 || $data['action_type_id'] == 5 || $data['action_type_id'] == 6 || $data['action_type_id'] == 7) {
                            $data['value'] = $data['value_protocol'];
                        } else {
                            $data['value'] = $data['value_url'];
                        }

                        unset($data['value_protocol']);
                        unset($data['value_message']);
                        unset($data['value_url']);

                        return $data;
                    })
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
                    ->mutateFormDataUsing(function ($data, $record) {
                        if ($record['action_type_id'] == 3) {
                            $data['value'] = $data['value_message'];
                        } elseif ($record['action_type_id'] == 4 || $record['action_type_id'] == 5 || $record['action_type_id'] == 6 || $record['action_type_id'] == 7) {
                            $data['value'] = $data['value_protocol'];
                        } else {
                            $data['value'] = $data['value_url'];
                        }

                        unset($data['value_protocol']);
                        unset($data['value_message']);
                        unset($data['value_url']);

                        return $data;
                    })
                    ->after(function ($record, Livewire $livewire) {
                        if (! $record->is_active) {
                            if (empty($this->getOwnerRecord()->action())) {
                                $this->getOwnerRecord()->update(['is_active' => false]);
                                $livewire->dispatch('refreshKod');
                            }
                        }
                    }),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn ($record) => (bool) $record->is_active)
                    ->after(function ($record, Livewire $livewire) {
                        if (empty($this->getOwnerRecord()->action())) {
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
                        if (empty($this->getOwnerRecord()->action())) {
                            $this->getOwnerRecord()->update(['is_active' => false]);
                        }
                        $livewire->dispatch('refreshKod');
                    }),
            ])
            ->paginated(false);
    }
}
