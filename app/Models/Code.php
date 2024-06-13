<?php

namespace App\Models;

use App\Enums\CodeType;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use OwenIt\Auditing\Contracts\Auditable;

class Code extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $hidden = [
        'passcode',
        'password',
    ];

    public static function getFormSchema(): array
    {
        return [
            Grid::make()
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->required()
                        ->visibleOn('create'),
                    TextInput::make('name')
                        ->columns(1)
                        ->columnStart(1)
                        ->required(),
                    RichEditor::make('description')
                        ->disableToolbarButtons(['attachFiles', 'codeBlock'])
                        ->columns(1)
                        ->columnStart(1),
                    Radio::make('is_secure')
                        ->columns(1)
                        ->columnStart(1)
                        ->label('Security')
                        ->inline()
                        ->options([
                            0 => 'None',
                            'passcode' => 'Passcode',
                            'password' => 'Password',
                        ])
                        ->default(0)
                        ->live(),
                    TextInput::make('passcode')
                        ->columns(1)
                        ->columnStart(1)
                        ->required(fn (?Model $record): bool => $record?->is_secure !== 'passcode')
                        ->password()
                        ->revealable()
                        ->rules('numeric|digits:6')
                        ->mask('999999')
                        ->hint('Enter a 6-digit passcode')
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get) => $get('is_secure') === 'passcode'),
                    TextInput::make('password')
                        ->columns(1)
                        ->columnStart(1)
                        ->required(fn (?Model $record): bool => $record?->is_secure !== 'password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                ]),
            Toggle::make('is_active')
                ->label('Active')
                ->disabled(function (Model $record) {
                    $action = Action::where('code_id', $record->id)
                        ->where('is_active', true)
                        ->first();

                    if (empty($action)) {
                        return true;
                    } else {
                        return false;
                    }
                })
                ->hint(function (Model $record) {
                    $action = Action::where('code_id', $record->id)
                        ->where('is_active', true)
                        ->first();

                    if (empty($action)) {
                        return 'Please activate the associated action to activate this code.';
                    } else {
                        return null;
                    }
                })
                ->hintColor('primary')
//                ->rules([
//                    fn (Model $record, Set $set): Closure => function (string $attribute, $value, Closure $fail) use ($record, $set) {
//                        if ($value) {
//                            $action = Action::where('code_id', $record->id)
//                                ->where('is_active', true)
//                                ->first();
//
//                            if (empty($action)) {
//                                $fail('To activate this code, the associated action needs to be active as well.');
//                                $set('is_active', false);
//                            }
//                        }
//                    },
//                ])
                ->visibleOn(['view', 'edit']),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('code')
                ->sortable()
                ->searchable(isIndividual: true, isGlobal: false),
            TextColumn::make('user.name')
                ->sortable()
                ->searchable(isIndividual: true, isGlobal: false)
                ->toggleable(isToggledHiddenByDefault: true)
                ->visible(fn (Component $livewire): bool => $livewire->getName() == 'app.filament.resources.code-resource.pages.list-codes'),
            TextColumn::make('name')
                ->sortable()
                ->searchable(isIndividual: true, isGlobal: false)
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('description')
                ->searchable(isIndividual: true, isGlobal: false)
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('type')
                ->sortable()
                ->formatStateUsing(fn ($state) => CodeType::fromValue($state)->getLabel()),
            TextColumn::make('value')
                ->searchable(isIndividual: true, isGlobal: false)
                ->wrap()
                ->formatStateUsing(function (Model $record, $state) {
                    if ($record->type == 'url') {
                        return Str::start($state, 'https://');
                    } else {
                        return $state;
                    }
                })
                ->html(),
            ToggleColumn::make('is_active')
                ->label('Active')
                ->sortable()
                ->disabled(function (Model $record) {
                    $action = Action::where('code_id', $record->id)
                        ->where('is_active', true)
                        ->first();

                    return empty($action);
                }),
            TextColumn::make('created_at')
                ->sortable()
                ->formatStateUsing(function ($state) {
                    return $state->format(
                        $state->year === now()->year
                            ? 'd M, g:i A'
                            : 'd M, Y, g:i A'
                    );
                })
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')
                ->sortable()
                ->formatStateUsing(function ($state) {
                    return $state->format(
                        $state->year === now()->year
                            ? 'd M, g:i A'
                            : 'd M, Y, g:i A'
                    );
                })
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('user', function ($query) {
            $query->where('user_id', auth()->id());
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qrCode(): HasOne
    {
        return $this->hasOne(QrCode::class);
    }

    public function action(): ?Model
    {
        return $this->actions()->where('is_active', true)->first();
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }
}
