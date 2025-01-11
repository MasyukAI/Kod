<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\RelationManagers;

use App\Filament\App\ActionType\ComposeEmail;
use App\Filament\App\ActionType\ConnectwithFaceTime;
use App\Filament\App\ActionType\ConnectwithiMessage;
use App\Filament\App\ActionType\ConnectwithWhatsApp;
use App\Filament\App\ActionType\DisplayMessage;
use App\Filament\App\ActionType\MakeCall;
use App\Filament\App\ActionType\OpenSecureURL;
use App\Filament\App\ActionType\OpenURL;
use App\Filament\App\ActionType\SendSMS;
use App\Models\Action;
use App\Models\ActionType;
use App\Notifications\Actions\ActionCreatedNotification;
use App\Notifications\Actions\ActionDeletedNotification;
use App\Notifications\Actions\ActionUpdatedNotification;
use App\Services\ActionTypeParser;
use Filament\Actions\StaticAction;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\IconSize;
use Filament\Tables;
use Filament\Tables\Actions\HeaderActionsPosition;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use JaOcero\RadioDeck\Forms\Components\RadioDeck;
use Livewire\Component as Livewire;

final class ActionsRelationManager extends RelationManager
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

        $fields = array_merge($fields, OpenURL::getFields($this->ownerRecord));
        $fields = array_merge($fields, OpenSecureURL::getFields($this->ownerRecord));
        $fields = array_merge($fields, DisplayMessage::getFields($this->ownerRecord));
        $fields = array_merge($fields, MakeCall::getFields($this->ownerRecord));
        $fields = array_merge($fields, ConnectwithFaceTime::getFields($this->ownerRecord));
        $fields = array_merge($fields, ConnectwithWhatsApp::getFields($this->ownerRecord));
        $fields = array_merge($fields, ComposeEmail::getFields($this->ownerRecord));
        $fields = array_merge($fields, ConnectwithiMessage::getFields($this->ownerRecord));
        $fields = array_merge($fields, SendSMS::getFields($this->ownerRecord));

        // Merge bottom fields
        $fields = array_merge($fields, $this->bottomField());

        return $form
            ->schema(
                $fields
            )->model(Action::class);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('is_active', 'desc')
            ->recordAction(null)
            ->heading(null)
            ->recordClasses('actions-action')
            ->modifyQueryUsing(function (Builder $query) {
                $query->leftJoin('action_types', function (JoinClause $join) {
                    $join->on('actions.action_type_id', '=', 'action_types.id');
                })->select('actions.*', 'action_types.action as action_type');
            })
            ->columns([
                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])->extraAttributes(['class' => 'kods-grid'])
                    ->schema([
                        Stack::make([
                            Tables\Columns\TextColumn::make('name')
                                ->searchable($this->getOwnerRecord()->preset_id ? false : true)
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style font-bold">'.$state.'</span>')),
                            Tables\Columns\TextColumn::make('action_type')
                                ->columnStart(1)
                                ->formatStateUsing(fn ($state) => new HtmlString('<span class="italic">'.$state.'</span>')),
                            Tables\Columns\TextColumn::make('value')
                                ->html()
                                ->searchable($this->getOwnerRecord()->preset_id ? false : true)
                                ->lineClamp(1)
                                ->wrap()
                                ->url(function ($state, $record) {
                                    $classWithNamespace = (new ActionTypeParser($record->action_type))();

                                    return $classWithNamespace::url($state, $this->ownerRecord->preset);
                                }, true)
                                ->formatStateUsing(function ($state, $record) {
                                    $classWithNamespace = (new ActionTypeParser($record->action_type))();
                                    $data = $classWithNamespace::display($state, $this->ownerRecord);

                                    return new HtmlString('<span class="kod-value-style">'.$data.'</span>');
                                }),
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
                                        $this->forgetCache();
                                    })
                                    ->afterStateUpdated(function (Model $record, Livewire $livewire) {
                                        if (empty($this->getOwnerRecord()->action)) {
                                            $this->getOwnerRecord()->update(['is_active' => false]);
                                            if ($this->getOwnerRecord()->sub) {
                                                $this->getOwnerRecord()->primary->hub()->detach($this->getOwnerRecord()->id);
                                            }
                                        }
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
                        //                        $action->disabled(fn (): bool => ! self::$valid !== false);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->createAnother(false)
                    ->mutateFormDataUsing(function ($data) {
                        $classWithNamespace = (new ActionTypeParser($data['action_type']))();
                        $data = $classWithNamespace::setMutateDataForm($data);
                        unset($data['action_type']);

                        return $data;
                    })
                    ->successNotification(fn ($data) => (new ActionCreatedNotification($data))())
                    ->after(function (Model $record, Livewire $livewire) {
                        if ($record->is_active) {
                            $livewire->dispatch('refreshKod');
                            $this->forgetCache();
                        }
                    }),
            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->headerActionsPosition(HeaderActionsPosition::Adaptive)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->extraAttributes(['dusk' => 'action-edit'])
                        ->icon('far-edit')
                        ->color('primary')
                        ->mountUsing(function (Form $form, $record) {
                            $classWithNamespace = (new ActionTypeParser($record->action_type))();
                            $data = $classWithNamespace::getDataFillForm($record);
                            self::$valid = true;
                            $form->fill($data);
                        })
                        ->modalSubmitAction(function (StaticAction $action, $livewire) {
                            $action->color(fn (): string => self::$valid ? 'primary' : 'gray');
                            //                            $action->disabled(fn (): bool => ! self::$valid !== false);
                            $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Save</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                        })
                        ->modalHeading(fn ($record) => 'Edit '.$record->action_type)
                        ->mutateFormDataUsing(function ($data, $record) {
                            $classWithNamespace = (new ActionTypeParser($record->action_type))();
                            $data = $classWithNamespace::setMutateDataForm($data);

                            return $data;
                        })
                        ->successNotification(fn ($record) => (new ActionUpdatedNotification($record))())
                        ->after(function ($record, Livewire $livewire) {
                            if (! $record->is_active) {
                                if (empty($this->getOwnerRecord()->action)) {
                                    $this->getOwnerRecord()->update(['is_active' => false]);
                                    if ($this->getOwnerRecord()->sub) {
                                        $this->getOwnerRecord()->primary->hub()->detach($this->getOwnerRecord()->id);
                                    }
                                }
                            }
                            $livewire->dispatch('refreshKod');
                            $this->forgetCache();
                        }),
                    Tables\Actions\DeleteAction::make()
                        ->successNotification(fn ($record) => (new ActionDeletedNotification($record))())
                        ->hidden(fn ($record) => (bool) $record->is_active),
                ])->extraAttributes(['dusk' => 'actions-action']),
            ])
            ->bulkActions([
            ])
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
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>'))),
            ])
            ->filters([
                SelectFilter::make('action_type')
                    ->visible(fn (): bool => ! $this->getOwnerRecord()->preset_id)
                    ->label('Action Type')
                    ->options(ActionType::all()->pluck('action', 'action'))
                    ->query(function (Builder $query, array $data) {
                        if (! empty($data['value'])) {
                            $query->where('action', $data['value']);
                        }
                    }),
            ])
            ->paginated(fn (): bool => ! $this->getOwnerRecord()->preset_id);
    }

    public function forgetCache(): void
    {
        $kod = $this->getOwnerRecord()->sub ? $this->getOwnerRecord()->primary->kod : $this->getOwnerRecord()->kod;
        $sub = $this->getOwnerRecord()->sub ? $this->getOwnerRecord()->kod : null;
        $key = 'q_'.$this->getOwnerRecord()->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        if (auth()->check()) {
            $userkey = $key.'$'.auth()->id();
            Cache::forget($userkey);
        }
        $hub = 'h_'.$this->getOwnerRecord()->country.'$'.$kod;
        Cache::forget($key);
        Cache::forget($hub);
    }

    protected function selectField()
    {
        return [
            RadioDeck::make('action_type_id')
                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                ->options(Cache::remember('action_type', now()->addWeek(), function () {
                    return ActionType::ordered()->pluck('action', 'id')->toArray();
                }))
                ->icons([
                    1 => 'bi-globe',
                    2 => 'fluentui-globe-shield-24-o',
                    3 => 'eos-message',
                    4 => 'iconoir-facetime-solid',
                    5 => 'mdi-whatsapp',
                    6 => 'eos-call',
                    7 => 'mdi-email-edit',
                    8 => 'si-imessage',
                    9 => 'fas-sms',
                ])
                ->required()
                ->iconSize(IconSize::Small) // Small | Medium | Large | (string - sm | md | lg)
                ->iconSizes([ // Customize the values for each icon size
                    'sm' => 'h-8 w-8',
                ])
                ->iconPosition(IconPosition::Before) // Before | After | (string - before | after)
                ->alignment(Alignment::Center) // Start | Center | End | (string - start | center | end)Icon and Description (Any TailwindCSS gap-* utility)
                ->padding('px-4 px-6 ') // Padding around the deck (Any TailwindCSS padding utility)
                ->direction('row') // Column | Row (Allows to place the Icon on top)
                ->extraCardsAttributes([ // Extra Attributes to add to the card HTML element
                    'class' => 'rounded-xl',
                ])
                ->extraOptionsAttributes([ // Extra Attributes to add to the option HTML element
                    'class' => 'text-sm leading-none w-full flex flex-col items-center justify-center p-3',
                ])
                ->extraDescriptionsAttributes([ // Extra Attributes to add to the description HTML element
                    'class' => 'text-sm font-light text-center',
                ])
                ->live()
                ->columns(3)
                ->afterStateUpdated(function ($state, Set $set) {
                    $set('action_type', ActionType::find($state)?->action);
                })
                ->hiddenOn('edit')
                ->color('primary') // supports all color custom or not// Select multiple card (it will also returns an array of selected card values)
                ->columnSpanFull(),
            //            Forms\Components\Select::make('action_type_id')
            //                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
            //                ->columnSpanFull()
            //                ->required()
            //                ->live()
            // // //                ->relationship('type', 'action', fn ($query) => $query->orderBy('id', 'asc'))
            //                ->options(Cache::remember('action_type', 60 * 24 * 7, function () {
            //                    return ActionType::ordered()->pluck('action', 'id')->toArray();
            //                }))
            //                ->afterStateUpdated(function ($state, Set $set) {
            //                    $set('action_type', ActionType::find($state)?->action);
            //                })
            //                ->hiddenOn('edit'),
            Hidden::make('action_type'),
        ];
    }

    protected function bottomField()
    {
        return [
            Forms\Components\TextInput::make('name')
                ->required()
                ->label('Action Name')
                ->maxLength(255)
                ->hidden(fn () => $this->getOwnerRecord()->preset_id)
                ->autocapitalize('words')
                ->columnSpan(1)
                ->columnStart(1),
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
