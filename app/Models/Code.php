<?php

namespace App\Models;

use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
                        ->extraInputAttributes(['class' => 'lowercase'])
                        ->required()
                        ->postfix('kod')
                        ->live()
                        ->visibleOn('create'),
                    Fieldset::make('Preview')
                        ->columnSpan(1)
                        ->columnStart(1)
                        ->visible(fn (Get $get, string $operation) => $get('code') !== null && $get('code') !== '' && $operation === 'create')
                        ->schema([
                            Placeholder::make('previewkod')
                                ->label('')
                                ->visible(fn (Get $get, string $operation) => $get('code') !== null && $get('code') !== '' && $operation === 'create')
                                ->content(fn (Get $get) => new HtmlString('<span class="kod-value-style">< '.$get('code').'kod ><br />kod.my/'.$get('code').'kod</span>')),
                        ]),
                    TextInput::make('name')
                        ->columns(1)
                        ->columnStart(1)
                        ->required(),
                    //                    Fieldset::make('Label')
                    //                        ->label(null)
                    //                        ->columnStart(2)
                    //                        ->schema([
                    //                            Placeholder::make('created')
                    //                                ->content(fn ($record): string => $record->created_at->toFormattedDateString()),
                    //                            Placeholder::make('updated')
                    //                                ->content(fn ($record): string => $record->updated_at->toFormattedDateString()),
                    //                        ]),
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

    protected function link(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => 'kod.my/'.$attributes['code'],
        );
    }
}
