<?php

namespace App\Models;

use Closure;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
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

    public static function getForm(): array
    {
        return [
            Grid::make()
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->required(),
                    TextInput::make('name')
                        ->columns(1)
                        ->columnStart(1)
                        ->required(),
                    RichEditor::make('description')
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
                        ->required()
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
                        ->required()
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                ]),
            Toggle::make('is_active')
                ->label('Active')
                ->rules([
                    fn (Model $record, Set $set): Closure => function (string $attribute, $value, Closure $fail) use ($record, $set) {
                        if ($value) {
                            $action = Action::where('code_id', $record->id)
                                ->where('is_active', true)
                                ->first();

                            if (empty($action)) {
                                $fail('To activate this code, the associated action needs to be active as well.');
                                $set('is_active', false);
                            }
                        }
                    },
                ])
                ->visibleOn(['view', 'edit']),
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
