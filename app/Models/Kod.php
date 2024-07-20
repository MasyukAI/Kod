<?php

namespace App\Models;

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
            Grid::make()
                ->columns(2)
                ->schema([
                    TextInput::make('kod')
                        ->unique()
                        ->columns(1)
                        ->autofocus()
                        ->required()
                        ->prefix(fn () => self::parentId() ? self::parentKod().' /' : '', isInline: true)
                        ->postfix(fn () => self::parentId() ? '' : 'kod', isInline: true)
                        ->live(onBlur: true)
                        ->visibleOn('create'),
                    Placeholder::make('previewkod')
                        ->label('Preview')
                        ->columns(1)
                        ->columnStart(1)
                        ->visible(fn (Get $get, $operation) => $get('kod') !== null && $get('kod') !== '' && $operation === 'create')
                        ->content(function (Get $get) {
                            if (self::parentId()) {
                                return new HtmlString('<span class="kod-value-style">< '.self::parentKod().'/'.$get('kod').' ><br />kod.my/'.self::parentKod().'/'.$get('kod').'</span>');
                            }

                            return new HtmlString('<span class="kod-value-style">< '.$get('kod').'kod ><br />kod.my/'.$get('kod').'kod</span>');
                        }),
                    TextInput::make('name')
                        ->columns(1)
                        ->columnStart(1),
                    RichEditor::make('description')
                        ->disableToolbarButtons(['attachFiles', 'codeBlock'])
                        ->columnSpanFull(),
                    Radio::make('is_secure')
                        ->columnSpanFull()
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
            //            Toggle::make('is_active')
            //                ->label('Active')
            //                ->disabled(function (Model $record) {
            //                    if (empty($record->action())) {
            //                        return true;
            //                    } else {
            //                        return false;
            //                    }
            //                })
            //                ->hint(function ($record) {
            //                    if (empty($record->action())) {
            //                        return 'Please activate the associated action to activate this kod.';
            //                    } else {
            //                        return null;
            //                    }
            //                })
            //                ->hintColor('primary')
            //                ->visibleOn(['view', 'edit']),
        ];
    }

    public static function parentId(): ?string
    {
        $referer = request()->header('referer');

        if (str_contains($referer, 'subs')) {
            return explode('/', trim(parse_url($referer, PHP_URL_PATH), '/'))[1];
        }

        return null;
    }

    public static function parentKod(): ?string
    {
        return self::find(self::parentId())->kod;
    }

    protected static function booted(): void
    {
        static::addGlobalScope('user', function ($query) {
            $query->where('user_id', auth()->id());
        });
    }

    public function action(): ?Model
    {
        return $this->actions()->where('is_active', true)->first();
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qrCode(): HasOne
    {
        return $this->hasOne(QrCode::class);
    }

    public function subKods(): HasMany
    {
        return $this->hasMany(SubKod::class, 'parent_id');
    }

    public function primary(): HasOne
    {
        return $this->hasOne(Kod::class, 'id', 'parent_id');
    }

    protected function link(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => 'kod.my/'.($this->parent_id ? $this->primary->kod.'/' : '').$attributes['kod'],
        );
    }
}
