<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Actions\CreateAction;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Toggle;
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
use App\Models\Kod;
use App\Notifications\Actions\ActionCreatedNotification;
use App\Notifications\Actions\ActionDeletedNotification;
use App\Notifications\Actions\ActionUpdatedNotification;
use App\Services\ActionTypeParser;
use Filament\Actions\Action as FilamentActionsAction;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\IconSize;
use Filament\Tables;
use Filament\Tables\Actions\HeaderActionsPosition;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use JaOcero\RadioDeck\Forms\Components\RadioDeck;
use Livewire\Component as Livewire;
use Override;

/**
 * @property Kod $ownerRecord
 */
final class ActionsRelationManager extends RelationManager
{
    public static bool $valid = false;

    public static string $actionType = '';

    public bool $kodIsActive = false;

    public ?Action $currentActiveAction = null;

    protected static ?bool $urlFormat = null;

    protected static string $relationship = 'actions';

    protected static ?bool $urlValidity = null;

    #[Override]
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return class_basename($pageClass) === 'Actions';
    }

    #[Override]
    public function isReadOnly(): bool
    {
        return false;
    }

    public function boot(): void
    {
        $this->kodIsActive = false;
        $this->currentActiveAction = null;
    }

    #[Override]
    public function form(Schema $schema): Schema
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

        return $schema
            ->components(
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
            ->modifyQueryUsing(function (Builder $query): void {
                $query->leftJoin('action_types', function (JoinClause $join): void {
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
                            TextColumn::make('name')
                                ->searchable(! $this->ownerRecord->preset_id)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="kod-value-style font-bold">'.$state.'</span>')),
                            TextColumn::make('action_type')
                                ->columnStart(1)
                                ->formatStateUsing(fn ($state): HtmlString => new HtmlString('<span class="italic">'.$state.'</span>')),
                            TextColumn::make('value')
                                ->html()
                                ->searchable(! $this->ownerRecord->preset_id)
                                ->lineClamp(1)
                                ->wrap()
                                ->url(function ($state, $record): string {
                                    $classWithNamespace = (new ActionTypeParser($record->action_type))();

                                    return $classWithNamespace::url($state, $this->ownerRecord->preset);
                                }, true)
                                ->formatStateUsing(function ($state, $record): HtmlString {
                                    $classWithNamespace = (new ActionTypeParser($record->action_type))();
                                    $data = $classWithNamespace::display($state, $this->ownerRecord);

                                    return new HtmlString('<span class="kod-value-style">'.$data.'</span>');
                                }),
                            // Tables\Columns\TextColumn::make('message')
                            //     ->searchable(! $this->ownerRecord->preset_id)
                            //     ->wrap()
                            //     ->formatStateUsing(fn ($state, $record): HtmlString => new HtmlString('<span class="kod-value-style">'.tiptap_converter()->asHTML($state).'</span>')),
                        ])->extraAttributes(['class' => 'kods-grid-content']),
                        Grid::make([])->extraAttributes(['class' => 'kods-grid-footer'])
                            ->schema([
                                ToggleColumn::make('is_active')
                                    ->alignEnd()
                                    ->label('Active')
                                    ->beforeStateUpdated(function ($state): void {
                                        if ($state) {
                                            // If action activated, deactivate currently action action if there is
                                            $this->ownerRecord->action?->update(['is_active' => false]);
                                            $this->kodIsActive = $this->ownerRecord->is_active;
                                        } elseif ($this->ownerRecord->is_active) {
                                            // If action deactivated, deactivate kod
                                            $this->ownerRecord->update(['is_active' => false]);
                                            // Bring the state to afterStateUpdated
                                            $this->kodIsActive = true;
                                        }
                                    })
                                    ->afterStateUpdated(function ($record, $state, Livewire $livewire): void {
                                        if ($state) {
                                            Notification::make()
                                                ->success()
                                                ->title('Action Activated')
                                                ->body($record->name.' action has been activated successfully. '.($this->kodIsActive ? '' : 'Remember to activate '.$this->ownerRecord->fullKodWithBracket.' as well.'))
                                                ->send();
                                        } else {
                                            Notification::make()
                                                ->success()
                                                ->title('Action Deactivated')
                                                ->body($record->name.' action has been deactivated successfully. '.($this->kodIsActive ? $this->ownerRecord->fullKodWithBracket.' has been deactivated as well.' : ''))
                                                ->send();
                                            if ($this->ownerRecord->sub) {
                                                $this->ownerRecord->primary->hub()->detach($this->ownerRecord->id);
                                            }
                                        }
                                        $this->forgetCache();
                                        $livewire->dispatch('refreshKod');
                                    }),
                            ]),
                    ]),
            ])
            ->contentGrid([
                'sm' => 1,
            ])
            ->headerActions([
                CreateAction::make()
                    ->extraAttributes(['dusk' => 'create-action'])
                    ->hidden(fn () => $this->ownerRecord->preset_id)
                    ->icon('heroicon-m-plus')
                    ->modalSubmitAction(function (\Filament\Actions\Action $action, $livewire): void {
                        //                        $action->color(fn (): string => self::$valid ? 'primary' : 'gray');
                        $action->visible(fn (): bool => $livewire->mountedTableActionsData[0]['action_type'] !== null);
                        $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                    })
                    ->modalCancelAction(function (\Filament\Actions\Action $action, $livewire): void {
                        $action->visible(fn (): bool => $livewire->mountedTableActionsData[0]['action_type'] !== null);
                    })
                    ->modalHeading(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">New</span><x-eos-keyboard-return class="w-5 h-5" /></span>')))
                    ->createAnother(false)
                    ->mutateDataUsing(function ($data): array {
                        $classWithNamespace = (new ActionTypeParser($data['action_type']))();
                        $data = $classWithNamespace::setMutateDataForm($data);
                        unset($data['action_type']);

                        return $data;
                    })
                    ->successNotification(fn ($data) => (new ActionCreatedNotification($data))())
                    ->before(function (array $data): void {
                        if (isset($data['is_active']) && $data['is_active'] && $this->ownerRecord->action()->exists()) {
                            $this->ownerRecord->action->update(['is_active' => false]);
                        }
                    })
                    ->after(function (Action $record, $livewire): void {
                        $this->forgetCache();
                        $livewire->dispatch('refreshKod');

                        if($record->type->action === 'Open Webpage') {
                            $signedUrl = URL::signedRoute('web.builder.show', [
                                'kod' => $this->ownerRecord->id,
                                'action' => $record->id,
                            ]);
    
                            $livewire->js("window.open('$signedUrl', '_blank');");
                        }
                    }),
            ])
            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)
            ->headerActionsPosition(HeaderActionsPosition::Adaptive)
            ->recordActions([
                ActionGroup::make([
                    \Filament\Actions\Action::make('builder')
                        ->label('Edit')
                        ->url(fn (Action $record): string => URL::signedRoute('web.builder.show', [
                            'kod' => $this->ownerRecord->id,
                            'action' => $record->id,
                        ]))
                        ->openUrlInNewTab()
                        ->icon('far-edit')
                        ->color('primary')
                        ->visible(fn ($record): bool => $record->action_type === 'Open Webpage'),
                    EditAction::make()
                        ->hidden(fn ($record): bool => $record->action_type === 'Open Webpage')
                        ->extraAttributes(['dusk' => 'edit-action'])
                        ->icon('far-edit')
                        ->color('primary')
                        ->mountUsing(function (Schema $schema, $record): void {
                            $classWithNamespace = (new ActionTypeParser($record->action_type))();
                            $data = $classWithNamespace::getDataFillForm($record);
                            self::$valid = true;
                            $schema->fill($data);
                        })
                        ->modalSubmitAction(function (\Filament\Actions\Action $action, $livewire): void {
                            $action->color(fn (): string => self::$valid ? 'primary' : 'gray');
                            //                            $action->disabled(fn (): bool => ! self::$valid !== false);
                            $action->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Save</span><x-eos-keyboard-return class="w-5 h-5" /></span>')));
                        })
                        ->modalHeading(fn ($record): string => 'Edit '.$record->action_type)
                        ->mutateDataUsing(function ($data, $record): array {
                            $classWithNamespace = (new ActionTypeParser($record->action_type))();

                            return $classWithNamespace::setMutateDataForm($data);
                        })
                        ->successNotification(fn ($record) => (new ActionUpdatedNotification($record))())
                        ->before(function ($record): void {
                            $this->kodIsActive = $this->ownerRecord->is_active;
                            $this->currentActiveAction = $this->ownerRecord->action;
                            if ($this->currentActiveAction instanceof Action && ! $record->is_active) {
                                $this->currentActiveAction->update(['is_active' => false]);
                            }
                        })
                        ->after(function ($record, Livewire $livewire): void {
                            if ($this->currentActiveAction instanceof Action && ! $record->is_active) {
                                $this->currentActiveAction->update(['is_active' => true]);
                            }

                            if ($this->kodIsActive && ! $this->ownerRecord->action()->exists()) {
                                $this->ownerRecord->update(['is_active' => false]);
                            }

                            $this->forgetCache();
                            $livewire->dispatch('refreshKod');
                        }),
                    DeleteAction::make()
                        ->successNotification(fn ($record) => (new ActionDeletedNotification($record))())
                        ->hidden(fn ($record): bool => (bool) $record->is_active),
                ])->extraAttributes(['dusk' => 'actions-action']),
            ])
            ->toolbarActions([
            ])
            ->emptyStateHeading('')
            ->emptyStateIcon('eos-keyboard-return')
            ->emptyStateDescription(fn (): HtmlString => $this->ownerRecord->parent_id
                ? new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-eos-keyboard-return class="w-4 h-4" />
                <span class="ml-1 mr-1 align-middle">to start using your</span><x-untitledui-code-snippet-02 class="w-4 h-4" /></span>'))
                : new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Create a new</span><x-eos-keyboard-return class="w-4 h-4" />
                <span class="ml-1 mr-1 align-middle">to start using your</span><x-untitledui-code-snippet class="w-4 h-4" /></span>')))
            ->filters([
                SelectFilter::make('action_type')
                    ->visible(fn (): bool => ! $this->ownerRecord->preset_id)
                    ->label('Action Type')
                    ->options(ActionType::pluck('action', 'action'))
                    ->query(function (Builder $query, array $data): void {
                        if (! empty($data['value'])) {
                            $query->where('action', $data['value']);
                        }
                    }),
            ])
            ->paginated(fn (): bool => ! $this->ownerRecord->preset_id);
    }

    public function forgetCache(): void
    {
        $kod = $this->ownerRecord->sub ? $this->ownerRecord->primary->kod : $this->ownerRecord->kod;
        $sub = $this->ownerRecord->sub ? $this->ownerRecord->kod : null;
        $key = 'q_'.$this->ownerRecord->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        $hub = 'h_'.$this->ownerRecord->country.'$'.$kod;

        Cache::forget(Str::lower($key));
        Cache::forget(Str::lower($hub));
    }

    protected function selectField(): array
    {
        return [
            RadioDeck::make('action_type_id')
                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                ->options(Cache::remember('action_type', now()->addWeek(), fn () => ActionType::ordered()->pluck('action', 'id')->toArray()))
                ->icons([
                    1 => 'bi-globe',
                    2 => 'fluentui-globe-shield-24-o',
                    3 => 'eos-message',
                    4 => 'iconoir-facetime-solid',
                    5 => 'bi-whatsapp',
                    6 => 'eos-call',
                    7 => 'mdi-email-edit',
                    8 => 'si-imessage',
                    9 => 'fas-sms',
                    10 => 'eos-web'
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
                ->extraOptionsAttributes([
                    'class' => 'text-sm leading-none w-full flex flex-col items-center justify-center p-3',
                ])
                ->extraDescriptionsAttributes([ // Extra Attributes to add to the description HTML element
                    'class' => 'text-sm font-light text-center',
                ])
                ->live()
                ->columns(3)
                ->afterStateUpdated(function ($state, Set $set): void {
                    $set('action_type', ActionType::find($state)?->action);
                })
                ->hiddenOn('edit')
                ->color('primary') // supports all color custom or not// Select multiple card (it will also returns an array of selected card values)
                ->columnSpanFull(),
            Hidden::make('action_type'),
        ];
    }

    protected function bottomField(): array
    {
        return [
            TextInput::make('name')
                ->visible(fn (Get $get): bool => $get('action_type') !== null)
                ->required()
                ->label('Action Name')
                ->maxLength(255)
                ->hidden(fn () => $this->ownerRecord->preset_id)
                ->autocapitalize('words')
                ->columnSpan(1)
                ->columnStart(1),
            Toggle::make('is_active')
                ->visible(fn (Get $get): bool => $get('action_type') !== null) 
                ->disabled(fn (Get $get): bool => $get('action_type') === 'Open Webpage')
                ->columnStart(1)
                ->label('Active')
                ->default(false),
        ];
    }
}
