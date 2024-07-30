<?php

namespace App\Models;

use Closure;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use OwenIt\Auditing\Contracts\Auditable;

class Kod extends Model implements Auditable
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
            Grid::make([
                'default' => 1,
                'md' => 2,
            ])
                ->schema([
                    TextInput::make('kod')
                        ->rules([
                            fn (): Closure => function (string $attribute, $value, Closure $fail) {
                                if (Kod::withoutGlobalScopes(['user'])->where('kod', $value.'kod')->where('parent_id')->exists()) {
                                    $fail('The kod has already been taken.');
                                }
                            },
                        ])
                        ->columns(1)
                        ->autofocus()
                        ->required()
                        ->postfix('kod', isInline: true)
                        ->live(debounce: 500)
                        ->visibleOn('create'),
                    Placeholder::make('previewkod')
                        ->label('Preview')
                        ->columns(1)
                        ->columnStart(1)
                        ->visible(fn (Get $get, $operation) => $get('kod') !== null && $get('kod') !== '' && $operation === 'create')
                        ->content(function (Get $get) {
                            return new HtmlString('<span class="kod-value-style">< '.$get('kod').'kod ><br />kod.my/'.$get('kod').'kod</span>');
                        }),
                    TextInput::make('name')
                        ->columns(1)
                        ->columnStart(1),
                    RichEditor::make('description')
//                        ->disableToolbarButtons(['attachFiles', 'codeBlock', 'undo', 'redo'])
                        ->columnSpan(2)
                        ->columnStart(1),
                    Fieldset::make('Security')
                        ->columnSpan(2)
                        ->columnStart(1)
                        ->schema([
                            Radio::make('is_secure')
                                ->columnSpanFull()
                                ->hiddenLabel()
                                ->inline()
                                ->options([
                                    0 => 'None',
                                    'passcode' => 'Passcode',
                                    'password' => 'Password',
                                ])
                                ->default(0)
                                ->live(),
                            TextInput::make('passcode')
                                ->columnSpan(2)
                                ->required(fn (?Model $record): bool => $record?->is_secure !== 'passcode')
                                ->password()
                                ->placeholder(fn (?Model $record): string => $record?->is_secure !== 'passcode' ? '' : 'Leave empty to keep the current passcode')
                                ->revealable()
                                ->rules('numeric|digits:6')
                                ->mask('999999')
                                ->hint('Enter a 6-digit passcode')
                                ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                                ->dehydrated(fn (?string $state): bool => filled($state))
                                ->visible(fn (Get $get) => $get('is_secure') === 'passcode'),
                            TextInput::make('password')
                                ->placeholder(fn (?Model $record): string => $record?->is_secure !== 'password' ? '' : 'Leave empty to keep the current password')
                                ->columnSpan(2)
                                ->required(fn (?Model $record): bool => $record?->is_secure !== 'password')
                                ->password()
                                ->revealable()
                                ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                                ->dehydrated(fn (?string $state): bool => filled($state))
                                ->visible(fn (Get $get) => $get('is_secure') === 'password'),
                        ]),
                ]),
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('user', function ($query) {
            if (auth()->check()) {
                $query->where('user_id', auth()->id());
            }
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

    public function subs(): HasMany
    {
        return $this->hasMany(Kod::class, 'parent_id');
    }

    public function facebook(): HasOne
    {
        return $this->hasOne(Kod::class, 'parent_id')->where('kod', 'fb');
    }

    public function facebookAction(): HasOne
    {
        return $this->hasOne(Action::class)->where('name', 'facebook');
    }

    public function action(): ?Model
    {
        return $this->actions()->active()->first();
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }

    public function primary(): HasOne
    {
        return $this->hasOne(Kod::class, 'id', 'parent_id');
    }

    public function links(): HasManyThrough
    {
        return $this->hasManyThrough(
            Action::class,    // Target model
            Kod::class,       // Intermediate model
            'parent_id',      // Foreign key on the intermediate model (Kod in this case)
            'kod_id',         // Foreign key on the target model (Action)
            'id',             // Local key on the primary model (Kod)
            'id'              // Local key on the intermediate model (Kod)
        );
    }

    protected function link(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => 'kod.my/'.($this->parent_id ? $this->primary->kod.'/' : '').$attributes['kod'],
        );
    }
}
