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
use App\Services\ActionTypeParser;
use Filament\Actions\StaticAction;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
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

    protected function selectField()
    {
        return [
            Forms\Components\Select::make('action_type_id')
                ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-eos-keyboard-return class="w-4 h-4" /><span class="ml-1 align-middle">Action Type</span></span>')))
                ->columnSpan(1)
                ->required()
                ->live()
                ->relationship('type', 'action', fn ($query) => $query->orderBy('id', 'asc'))
                ->afterStateUpdated(function ($state, Set $set) {
                    $set('action_type', ActionType::find($state)?->action);
                })
                ->hiddenOn('edit'),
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
                                ->openUrlInNewTab()
                                ->url(function ($state, $record) {
                                    $classWithNamespace = (new ActionTypeParser($record->action_type))();

                                    return $classWithNamespace::url($state, $this->ownerRecord->preset);
                                })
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
                                        }
                                        $livewire->dispatch('refreshKod');
                                        //                                        Notification::make()
                                        //                                            ->success()
                                        //                                            ->icon('eos-keyboard-return')
                                        //                                            ->title('Action Status Updated')
                                        //                                            ->body('Toggle')
                                        //                                            ->send();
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
                    ->successNotification(fn($data) =>
                        Notification::make()
                            ->success()
                            ->icon('eos-keyboard-return')
                            ->title('Action Created')
                            ->body($data['name'].' action has been created sucessfully.'),
                    )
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
                        ->icon('far-edit')
                        ->color('primary')
                        ->mountUsing(function (Form $form, $record) {
                            $classWithNamespace = (new ActionTypeParser($record->action_type))();
                            $data = $classWithNamespace::getDataFillForm($record, $this->getOwnerRecord());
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
                        ->successNotification(fn($record) =>
                            Notification::make()
                                ->success()
                                ->icon('eos-keyboard-return')
                                ->title('Action Updated')
                                ->body($record->name.' action has been updated sucessfully.'),
                        )
                        ->after(function ($record, Livewire $livewire) {
                            if (! $record->is_active) {
                                if (empty($this->getOwnerRecord()->action)) {
                                    $this->getOwnerRecord()->update(['is_active' => false]);
                                }
                            }
                            $livewire->dispatch('refreshKod');
                            $this->forgetCache();
                        }),
                    Tables\Actions\DeleteAction::make()
                        ->successNotification(fn($record) =>
                            Notification::make()
                                ->success()
                                ->icon('eos-keyboard-return')
                                ->title('Action Deleted')
                                ->body($record->name.' action has been deleted sucessfully.'),
                        )
                        ->hidden(fn ($record) => (bool) $record->is_active),
                ]),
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
                    ->visible(fn (): bool => $this->getOwnerRecord()->preset_id ? false : true)
                    ->label('Action Type')
                    ->options(ActionType::all()->pluck('action', 'action'))
                    ->query(function (Builder $query, array $data) {
                        if (! empty($data['value'])) {
                            $query->where('action', $data['value']);
                        }
                    }),
            ])
            ->paginated(fn (): bool => $this->getOwnerRecord()->preset_id ? false : true);
    }

    public function forgetCache(): void
    {
        $kod = $this->getOwnerRecord()->sub ? $this->getOwnerRecord()->primary->kod : $this->getOwnerRecord()->kod;
        $sub = $this->getOwnerRecord()->sub ? $this->getOwnerRecord()->kod : null;
        $key = 'q_'.$this->getOwnerRecord()->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);
        Cache::forget($key);
    }
}
