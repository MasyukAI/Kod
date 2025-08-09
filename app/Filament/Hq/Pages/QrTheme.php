<?php

declare(strict_types=1);

namespace App\Filament\Hq\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Actions\Action;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Fieldset;
use App\Models\Kod;
use App\Models\Qr;
use App\Models\User;
use App\Rules\CreateSub;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;
use SimpleSoftwareIO\QrCode\Generator;

/** @property \Filament\Schemas\Schema $form */
final class QrTheme extends Page implements HasForms
{
    use HasPageShield;
    use InteractsWithForms;

    public ?array $data = [];

    public ?string $tempLogo = null;

    public Kod $kod;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.hq.pages.qr-theme';

    protected static ?string $navigationLabel = 'QR Theme';

    protected static ?string $title = 'QR Theme';

    /** @property \Filament\Schemas\Schema $form */
    public function mount(): void
    {
        $this->kod = Kod::withoutGlobalScope('owner')->first();
        $this->form->fill();
    }

    #[On('closed-form-component-action-modal')]
    public function updateTempLogo(): void
    {
        $this->tempLogo = null;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
//            ->extraAttributes(['class' => 'qr-main'])
            ->components([
                Flex::make([
                    Section::make([
                        Select::make('kod_id')
                            ->searchPrompt('Type to search...')
                            ->columnSpanFull()
                            ->extraAttributes(['class' => 'qr-select'])
                            ->label('Name')
                            ->options(function () {
                                $qr = Qr::with(['kod' => function ($query): void {
                                    $query->withoutGlobalScope('owner');
                                }])->where('is_theme', 1)->get();

                                return $qr->mapWithKeys(fn ($item) =>
                                    /** @var Qr $item */
                                    [$item->kod_id => $item->kod->name]);
                            })
                            ->live()
                            ->createOptionAction(
                                fn (Action $action): Action => $action->modalWidth('sm'),
                            )
                            ->createOptionModalHeading('Create QR Theme')
                            ->createOptionUsing(function (array $data) {
                                /** @var Kod $sub */
                                $sub = $this->kod->subs()->create([
                                    'user_id' => User::first()->id,
                                    'kod' => $data['sub'],
                                    'name' => $data['name'],
                                    'sub' => 'qr_theme/'.$data['sub'],
                                ]);

                                /** @var Qr $qr */
                                $qr = $sub->qr()->create([
                                    'is_theme' => true,
                                ]);

                                return $qr->kod_id;
                            })
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('sub')
                                    ->rules(fn (): array => [new CreateSub($this->kod->id)])
                                    ->prefix('qr_theme / ', true)
                                    ->required(),
                                TextInput::make('name')
                                    ->required(),
                            ])
                            ->afterStateUpdated(function ($state): void {
                                if ($state) {
                                    $data = Qr::where('kod_id', $state)->first();

                                    $this->form->fill($data->toArray());
                                }
                            }),
                        Hidden::make('name')->dehydrated(false),
                        Hidden::make('published_at')->dehydrated(false),
                        Placeholder::make('qr')
                            ->hiddenLabel()
                            ->extraAttributes(['class' => 'mx-auto'])
                            ->content(fn (): HtmlString => new HtmlString('<img src="data:image/png;base64,'.base64_encode((string) $this->qr()->__toString()).'" alt="qr" />')),
                        Actions::make([
                            Action::make('save')
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to save these settings?')
                                ->color('primary')
                                ->disabled(fn (Get $get): bool => ! $get('kod_id'))
                                ->action(fn () => $this->save()),
                            Action::make('clear')
                                ->color(Color::Red)
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to clear these settings?')
                                ->action(fn () => $this->clear()),
                            Action::make('publish')
                                ->visible(fn (Get $get): bool => ! $get('published_at'))
                                ->color(Color::Blue)
                                ->disabled(fn (Get $get): bool => ! $get('kod_id'))
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to publish this theme?')
                                ->action(fn () => $this->publish()),
                        ])->alignCenter(),
                    ])->grow(false),
                    Section::make([
                        Radio::make('eye')
                            ->label('Eye Style')
                            ->live()
                            ->columnSpanFull()
                            ->inline()
                            ->options([
                                'square' => __('Square'),
                                'circle' => __('Circle'),
                                'pointy' => __('Pointy'),
                            ]),
                        Radio::make('style')
                            ->columnStart(1)
                            ->label('Body Style')
                            ->columnSpanFull()
                            ->live()
                            ->inline()
                            ->options([
                                'square' => __('Square'),
                                'round' => __('Round'),
                                'dot' => __('Dot'),
                            ]),
                        Select::make('style_size')
                            ->columnStart(1)
                            ->placeholder(null)
                            ->label('Body Style Size')
                            ->options([
                                '0.1' => '1',
                                '0.2' => '2',
                                '0.3' => '3',
                                '0.4' => '4',
                                '0.5' => '5',
                                '0.6' => '6',
                                '0.7' => '7',
                                '0.8' => '8',
                                '0.9' => '9',
                            ])
                            ->live(),
                        ColorPicker::make('color')
                            ->columnStart(1)
                            ->label('QR Color')
                            ->live()
                            ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                            ->afterStateUpdated(function ($state, $old, Get $get, Set $set): void {
                                if (! $this->isValidHexColor($state)) {
                                    $set('color', $old);
                                }
                            }),
                        ColorPicker::make('background_color')
                            ->live()
                            ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                            ->afterStateUpdated(function ($state, $old, Set $set): void {
                                if (! $this->isValidHexColor($state)) {
                                    $set('background_color', $old);
                                }
                            }),
                        Toggle::make('is_gradient')
                            ->label('Has Gradient')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                            ]),

                        Fieldset::make('Gradient')
                            ->extraAttributes(['class' => 'gradient'])
                            ->schema([
                                Placeholder::make('memo')
                                    ->hiddenLabel()
                                    ->columnSpanFull()
                                    ->content(new HtmlString('Select a gradient type and two colors to create a gradient effect. QR Color will be ineffective when gradient is enabled.')),
                                ColorPicker::make('gradient_from')
                                    ->label('From')
                                    ->validationAttribute('Gradient From')
                                    ->live()
                                    ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                    ->afterStateUpdated(function ($state, $old, Set $set): void {
                                        if (! $this->isValidHexColor($state)) {
                                            $set('gradient_from', $old);
                                        }
                                    }),

                                ColorPicker::make('gradient_to')
                                    ->label('To')
                                    ->validationAttribute('Gradient To')
                                    ->live()
                                    ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                    ->afterStateUpdated(function ($state, $old, Set $set): void {
                                        if (! $this->isValidHexColor($state)) {
                                            $set('gradient_to', $old);
                                        }
                                    }),

                                Select::make('gradient_type')
                                    ->validationAttribute('Gradient Type')
                                    ->live()
                                    ->placeholder('Select...')
                                    ->options([
                                        'radial' => __('Radial'),
                                        'vertical' => __('Vertical'),
                                        'diagonal' => __('Diagonal'),
                                        'horizontal' => __('Horizontal'),
                                        'inverse_diagonal' => __('Inverse Diagonal'),

                                    ]),
                            ])
                            ->columns([
                                'default' => 3,
                                'sm' => 3,
                            ])->columnSpanFull()
                            ->visible(fn (Get $get): mixed => $get('is_gradient')),

                        Toggle::make('is_eye_color')
                            ->label('Has Eye Color')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                            ]),

                        Fieldset::make('Eye Color')->schema([
                            ColorPicker::make('eye_color_inner_0')
                                ->label('Top Left (Inner)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_0')
                                ->label('Top Left (Outer)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_1')
                                ->label('Top Right (Inner)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_1')
                                ->label('Top Right (Outer)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_2')
                                ->label('Bottom Left (Inner)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_2', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_2')
                                ->label('Bottom Left (Outer)')
                                ->live()
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_2', $old);
                                    }
                                }),

                        ])

                            ->columnSpanFull()
                            ->visible(fn (Get $get): mixed => $get('is_eye_color')),
                        Select::make('merge')
                            ->extraAttributes(['class' => 'qr-logo'])
                            ->label('Logo')
                            ->columnStart(1)
                            ->allowHtml()
                            ->live()
                            ->preload()
                            ->searchable()
                            ->options(fn () => Cache::remember('qr_logos', now()->addWeek(), fn () => $this->kod->getMedia('qr-logos')
                                ->mapWithKeys(fn ($item) => [
                                    $item->file_name => view('filament.hq.pages.qr-theme-logo', [
                                        'filename' => $item->file_name,
                                        'name' => $item->name,
                                    ])->render(),
                                ])->toArray()))
                            ->afterStateUpdated(fn (): null => $this->tempLogo = null)
                            ->getSearchResultsUsing(fn (string $search) => $this->kod->getMedia('qr-logos')
                                ->filter(fn ($item): bool => str_contains($item->name, $search))
                                ->mapWithKeys(fn ($item) => [
                                    $item->file_name => view('filament.hq.pages.qr-theme-logo', [
                                        'filename' => $item->file_name,
                                        'name' => $item->name,
                                    ])->render(),
                                ])->toArray())
                            ->createOptionForm([
                                SpatieMediaLibraryFileUpload::make('logo')
                                    ->extraFieldWrapperAttributes(['class' => 'qr-logo'])
                                    ->required()
                                    ->model($this->kod)
                                    ->collection('qr-logos')
                                    ->columnStart(1)
                                    ->preserveFilenames()
                                    ->disk(app()->isProduction() ? 'cloud' : 'public')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png'])
                                    ->imageEditor()
                                    ->maxSize(500)
                                    ->imageEditorAspectRatios([
                                        null,
                                        '3:1',
                                        '2:1',
                                        '1:1',
                                    ])
                                    ->afterStateUpdated(function ($state): void {
                                        $this->tempLogo = $state->getRealPath();
                                    })
                                    ->saveRelationshipsUsing(static function (SpatieMediaLibraryFileUpload $component): void {
                                        $component->saveUploadedFiles();
                                        Cache::forget('qr_logos');
                                    })
                                    ->helperText(new HtmlString(
                                        'Upload a logo image with these specifications:<br>
                                                    - <strong>Maximum Size:</strong> 500KB<br>
                                                    - <strong>Image Type:</strong> PNG<br>
                                                    - <strong>Dimensions:</strong> Maximum height 200px, maximum width 200px<br>
                                                    - Use the editor to <strong>edit/crop</strong> before submitting.'
                                    ))
                                    ->label('Upload Logo'),
                            ])
                            ->createOptionAction(function (Action $action): void {
                                $action->modalSubmitAction(function (Action $action): void {
                                    $action->label('Save');
                                });
                            })
                            ->createOptionModalHeading('')
                            ->createOptionUsing(function () {
                                $this->tempLogo = null;

                                return $this->kod->getLastMedia('qr-logos')->file_name;
                            }),
                        Select::make('merge_percentage')
                            ->placeholder(null)
                            ->label('Logo Size')
                            ->options([
                                '0.1' => 'Extra Small',
                                '0.15' => 'Very Small',
                                '0.2' => 'Small',
                                '0.25' => 'Medium',
                                '0.3' => 'Large',
                                '0.35' => 'Very Large',
                                '0.4' => 'Extra Large',
                            ])
                            ->live(),

                    ])->extraAttributes(['class' => 'qr-right']),

                ])->from('lg')->columnSpanFull(),

            ])->statePath('data')->model(Qr::class);
    }

    public function qr()
    {
        $gen = (new Generator)->format('png')->size(300);

        if ($this->data['color'] && ! $this->data['is_gradient']) {
            $rgb = $this->hexToRgb($this->data['color']);
            $gen->color($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($this->data['background_color']) {
            $rgb = $this->hexToRgb($this->data['background_color']);
            $gen->backgroundColor($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($this->data['is_gradient'] && $this->data['gradient_from'] && $this->data['gradient_to'] && $this->data['gradient_type']) {
            $rgb_from = $this->hexToRgb($this->data['gradient_from']);
            $rgb_to = $this->hexToRgb($this->data['gradient_to']);
            $gen->gradient($rgb_from['r'], $rgb_from['g'], $rgb_from['b'], $rgb_to['r'], $rgb_to['g'], $rgb_to['b'], $this->data['gradient_type']);
        }

        if ($this->data['is_eye_color']) {
            if ($this->data['eye_color_inner_0'] || $this->data['eye_color_outer_0']) {
                if ($this->data['eye_color_inner_0'] && $this->data['eye_color_outer_0']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_0']);
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_0']);
                    $gen->eyeColor(0, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_inner_0']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_0']);
                    $gen->eyeColor(0, 0, 0, 0, $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_outer_0']) {
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_0']);
                    $gen->eyeColor(0, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b']);
                }
            }

            if ($this->data['eye_color_inner_1'] || $this->data['eye_color_outer_1']) {
                if ($this->data['eye_color_inner_1'] && $this->data['eye_color_outer_1']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_1']);
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_1']);
                    $gen->eyeColor(1, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_inner_1']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_1']);
                    $gen->eyeColor(1, 0, 0, 0, $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_outer_1']) {
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_1']);
                    $gen->eyeColor(1, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b']);
                }
            }

            if ($this->data['eye_color_inner_2'] || $this->data['eye_color_outer_2']) {
                if ($this->data['eye_color_inner_2'] && $this->data['eye_color_outer_2']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_2']);
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_2']);
                    $gen->eyeColor(2, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_inner_2']) {
                    $rgb_inner = $this->hexToRgb($this->data['eye_color_inner_2']);
                    $gen->eyeColor(2, 0, 0, 0, $rgb_inner['r'], $rgb_inner['g'], $rgb_inner['b']);
                } elseif ($this->data['eye_color_outer_2']) {
                    $rgb_outer = $this->hexToRgb($this->data['eye_color_outer_2']);
                    $gen->eyeColor(2, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b']);
                }
            }
        }

        if ($this->data['style']) {
            $gen->style($this->data['style'], $this->data['style_size'] ? (float) $this->data['style_size'] : 0.5);
        }

        if ($this->data['eye']) {
            $gen->eye($this->data['eye']);
        }

        $gen->margin(
            isset($this->data['margin']) && is_numeric($this->data['margin'])
                ? $this->data['margin']
                : 1
        );

        $gen->errorCorrection('H');

        if ($this->tempLogo && file_exists($this->tempLogo)) {
            $merge = $this->tempLogo;
            $gen->merge($this->tempLogo, $this->data['merge_percentage'] ? (float) $this->data['merge_percentage'] : 0.25, true);
        } elseif ($this->data['merge']) {
            if (app()->environment('production')) {
                $merge = Storage::url('ui/qr-logos/'.$this->data['merge']);
            } else {
                $merge = Storage::disk('local')->url('app/public/ui/qr-logos/'.$this->data['merge']);
            }
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, app()->environment('production'));
        } else {
            if (app()->environment('production')) {
                $merge = Storage::url('ui/qr-logos/matrix.png');
            } else {
                $merge = Storage::disk('local')->url('app/public/ui/qr-logos/matrix.png');
            }
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, app()->environment('production'));
        }

        $cacheKey = md5(json_encode([
            'data' => $this->data,
            'merge' => $merge,
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(30), fn () => $gen->generate('qr-design'));
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Qr::updateOrCreate(['kod_id' => $data['kod_id'], 'is_theme' => true, 'is_hub' => false], $data);

        Cache::forget('qr_theme');

        Notification::make()
            ->title('Saved successfully')
            ->icon('heroicon-o-document-text')
            ->body('Changes to QR settings have been saved.')
            ->iconColor('success')
            ->color('success')
            ->send();
    }

    public function publish(): void
    {
        $data = $this->form->getState();

        $data['published_at'] = now();

        $data = Qr::updateOrCreate(['kod_id' => $data['kod_id'], 'is_theme' => true, 'is_hub' => false], $data);

        $this->form->fill($data->toArray());

        Cache::forget('qr_theme');

        Notification::make()
            ->title('Published successfully')
            ->icon('heroicon-o-document-text')
            ->body('Qr Theme have been published.')
            ->iconColor('success')
            ->color('success')
            ->send();
    }

    public function clear(): void
    {
        $data = $this->form->getState();
        $data = Qr::where('kod_id', $data['kod_id'])
            ->where('is_theme', true)
            ->first();

        if ($data) {
            $this->form->fill($data->toArray());
        } else {
            $this->form->fill();
        }
    }

    protected function hexToRgb($hex): array
    {
        $hex = mb_ltrim((string) $hex, '#');

        $r = hexdec(mb_substr($hex, 0, 2));
        $g = hexdec(mb_substr($hex, 2, 2));
        $b = hexdec(mb_substr($hex, 4, 2));

        return [
            'r' => $r,
            'g' => $g,
            'b' => $b,
        ];
    }

    protected function isValidHexColor($hex): bool
    {
        // Regular expression to match 6-character hex color format
        $hexColorRegex = '/^#([0-9A-Fa-f]{6})$/';

        if ($hex) {
            return preg_match($hexColorRegex, (string) $hex) === 1;
        }

        return false;
    }
}
