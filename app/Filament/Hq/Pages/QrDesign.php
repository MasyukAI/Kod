<?php

namespace App\Filament\Hq\Pages;

use App\Livewire\App\QrKod;
use App\Models\Kod as KodModel;
use App\Models\Qr;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Split;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Pages\Page;
use Filament\Support\Colors\Color;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use SimpleSoftwareIO\QrCode\Generator;

class QrDesign extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.hq.pages.qr-design';

    protected static ?string $navigationLabel = 'QR Design';

    protected static ?string $title = 'QR Design';

    public ?array $data = [];

    public $tempLogo = null;

    public $logoExists = false;

    public function mount(): void
    {
        $data = Qr::firstOrNew([
            'kod_id' => 1,
            'is_hub' => false,
        ]);

        $this->form->fill($data->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->extraAttributes(['class' => 'qr-main'])
            ->schema([
                Split::make([
                    Section::make([
                        Select::make('name')
                            ->options(function () {
                                //                                $kod = Cache::remember('qr_coloring', 60 * 60, function () {
                                $kod = KodModel::withoutGlobalScopes(['user'])
                                    ->where('parent_id', 1)
                                    ->with('qr')
                                    ->get();
                                //                                });

                                //                                dd($kod);

                                return $kod->mapWithKeys(function ($item) {
                                    if ($item->qr) {
                                        return [$item->qr->id => $item->name];
                                    }
                                });
                            })
                            ->afterStateUpdated(function ($state) {
                                $data = Qr::find($state);
                                $this->form->fill($data->toArray());
                            })
                            ->live()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required(),
                            ]),
                        Placeholder::make('qr')
                            ->hiddenLabel()
                            ->content(function () {
                                return new HtmlString('<img src="data:image/png;base64,'.base64_encode($this->qr()).'" alt="qr" />');
                            }),
                        //                        Select::make('qr_template')
                        //                            ->label('Template')
                        //                            ->options(function () {
                        //                                //                                $kod = Cache::remember('qr_coloring', 60 * 60, function () {
                        //                                $kod = KodModel::withoutGlobalScopes(['user'])
                        //                                    ->where('parent_id', config('filament.qr_color_id'))
                        //                                    ->where('is_active', true)
                        //                                    ->with('qr')
                        //                                    ->get();
                        //
                        //                                //                                dd($kod);
                        //                                //                                });
                        //
                        //                                return $kod->mapWithKeys(function ($item) {
                        //                                    if ($item->qr) {
                        //                                        return [$item->qr->id => $item->kod];
                        //                                    }
                        //                                });
                        //                            })
                        //                            ->default(78)
                        //                            ->afterStateUpdated(function ($state, $old, Set $set) {
                        //                                if ($state) {
                        //                                    $fillable = Cache::remember('qr_coloring_'.$state, 60 * 60, function () use ($state) {
                        //                                        $data = Qr::find($state);
                        //                                        $data['qr_template'] = $state;
                        //
                        //                                        return $data;
                        //                                    });
                        //
                        //                                    $this->form->fill($fillable->toArray());
                        //                                }
                        //                            })
                        //                            ->live(),
                        Actions::make([
                            Action::make('save')
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to save these settings?')
                                ->color('primary')
                                ->action(fn () => $this->save()),
                            Action::make('delete')
                                ->label('Delete Logo')
                                ->visible(fn () => $this->logoExists)
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to save these settings?')
                                ->color('primary')
                                ->action(fn () => $this->delete()),
                            Action::make('clear')
                                ->color(Color::Red)
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to clear these settings?')
                                ->action(fn () => $this->clear()),
                        ]),
                    ])->extraAttributes(['class' => 'qr-left'])->grow(false),
                    Section::make([
                        Radio::make('eye')
                            ->label('Eye Style')
                            ->live()
                            ->inline()
                            ->options([
                                'square' => __('Square'),
                                'circle' => __('Circle'),
                                'pointy' => __('Pointy'),
                            ]),
                        Radio::make('style')
                            ->columnStart(1)
                            ->label('Body Style')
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
                            ->afterStateUpdated(function ($state, $old, Get $get, Set $set): void {
                                if ($state == '') {
                                    $state = null;
                                    $set('color', null);
                                } elseif (! $this->isValidHexColor($state)) {
                                    $state = $old;
                                    $set('color', $old);
                                }

                                if (! $get('is_eye_color')) {
                                    $set('eye_color_inner_0', $state);
                                    $set('eye_color_outer_0', $state);
                                    $set('eye_color_inner_1', $state);
                                    $set('eye_color_outer_1', $state);
                                    $set('eye_color_inner_2', $state);
                                    $set('eye_color_outer_2', $state);
                                }
                            }),
                        ColorPicker::make('background_color')
                            ->live()
                            ->afterStateUpdated(function ($state, $old, Set $set) {
                                if ($state == '') {
                                    $state = null;
                                    $set('background_color', null);
                                } elseif (! $this->isValidHexColor($state)) {
                                    $state = $old;
                                    $set('background_color', $old);
                                }
                            }),
                        Toggle::make('is_gradient')
                            ->label('Has Gradient')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                //                                'lg' => 2,
                            ])->afterStateUpdated(function ($state, Get $get, Set $set) {
                                if ($state) {
                                    $set('color', null);
                                } else {
                                    $set('gradient_from', null);
                                    $set('gradient_to', null);
                                    $set('gradient_type', null);
                                }
                            }),
                        Fieldset::make('Gradient')
                            ->extraAttributes(['class' => 'gradient'])
                            ->schema([
                                ColorPicker::make('gradient_from')
                                    ->label('From')
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if (is_null($this->isValidHexColor($state))) {
                                            $set('color', null);
                                        }
                                    }),

                                ColorPicker::make('gradient_to')
                                    ->label('To')
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if (is_null($this->isValidHexColor($state))) {
                                            $set('color', null);
                                        }
                                    }),

                                Select::make('gradient_type')
                                    ->live()
                                    ->label('Type')
                                    ->placeholder(null)
                                    ->options([
                                        'vertical' => __('Vertical'),
                                        'horizontal' => __('Horizontal'),
                                        'diagonal' => __('Diagonal'),
                                        'inverse_diagonal' => __('Inverse Diagonal'),
                                        'radial' => __('Radial'),
                                    ]),
                            ])
                            ->columns([
                                'default' => 3,
                                'sm' => 3,
                            ])->columnSpanFull()
                            ->visible(fn (Get $get) => $get('is_gradient')),

                        Toggle::make('is_eye_color')
                            ->label('Has Eye Color')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                //                                'lg' => 2,
                            ])
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                if (! $state) {
                                    $set('eye_color_inner_0', $get('color'));
                                    $set('eye_color_outer_0', $get('color'));
                                    $set('eye_color_inner_1', $get('color'));
                                    $set('eye_color_outer_1', $get('color'));
                                    $set('eye_color_inner_2', $get('color'));
                                    $set('eye_color_outer_2', $get('color'));
                                }
                            }),

                        Fieldset::make('Eye Color')->schema([
                            ColorPicker::make('eye_color_inner_0')
                                ->label('Top Left (Inner)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_inner_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_0')
                                ->label('Top Left (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_outer_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_1')
                                ->label('Top Right (Inner)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_inner_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_1')
                                ->label('Top Right (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_outer_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_2')
                                ->label('Bottom Left (Inner)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_inner_2', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_2')
                                ->label('Bottom Left (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set) {
                                    if (is_null($this->isValidHexColor($state))) {
                                        $set('eye_color_outer_2', $old);
                                    }
                                }),
                        ])
                            ->columns([
                                'default' => 1,
                                '2' => 3,
                            ])->columnSpanFull()
                            ->visible(fn (Get $get) => $get('is_eye_color')),

                        Hidden::make('merge'),
                        FileUpload::make('logo')
                            ->disk('spaces')
                            ->visibility('public')
                            ->directory(function () {
                                $country = $this->record->country;

                                if ($country) {
                                    return 'qr-logo/'.$country.'/'.Str::lower(Str::substr($this->record->kod, 0, 1));
                                }

                                return 'qr-logo/'.Str::lower(Str::substr($this->record->kod, 0, 1));
                            })
                            ->acceptedFileTypes(['image/png'])
                            ->imageEditor()
                            ->maxSize(50)
                            ->imageEditorAspectRatios([
                                null,
                                '3:1',
                            ])
                            ->helperText(new HtmlString(
                                'Upload a logo image with these specifications:<br>
                                    - <strong>Maximum Size:</strong> 50KB<br>
                                    - <strong>Image Type:</strong> PNG<br>
                                    - <strong>Dimensions:</strong> Maximum height 90px, maximum width 90px<br>
                                    - Use the editor to <strong>edit/crop</strong> before submitting.'
                            ))
                            ->afterStateUpdated(function (TemporaryUploadedFile $state) {
                                $this->tempLogo = $state->temporaryUrl();
                            })
                            ->getUploadedFileNameForStorageUsing(
                                fn (TemporaryUploadedFile $file): string => (string) $this->record->kod
                            ),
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

            ])->statePath('data')->model(QrKod::class);
    }

    public function qr()
    {
        //        $gen = (new Generator)->format('png')->size($this->data['size'] ? $this->data['size'] : 300);

        $gen = (new Generator)->format('png')->size(300);

        if ($this->data['color']) {
            $rgb = $this->hexToRgb($this->data['color']);
            $gen->color($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($this->data['background_color']) {
            $rgb = $this->hexToRgb($this->data['background_color']);
            $gen->backgroundColor($rgb['r'], $rgb['g'], $rgb['b']);
        }

        if ($this->data['gradient_from'] && $this->data['gradient_to'] && $this->data['gradient_type']) {
            $rgb_from = $this->hexToRgb($this->data['gradient_from']);
            $rgb_to = $this->hexToRgb($this->data['gradient_to']);
            $gen->gradient($rgb_from['r'], $rgb_from['g'], $rgb_from['b'], $rgb_to['r'], $rgb_to['g'], $rgb_to['b'], $this->data['gradient_type']);
        }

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
                $gen->eyeColor(0, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], 0, 0, 0);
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
                $gen->eyeColor(1, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], 0, 0, 0);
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
                $gen->eyeColor(2, $rgb_outer['r'], $rgb_outer['g'], $rgb_outer['b'], 0, 0, 0);
            }
        }

        if ($this->data['style']) {
            $gen->style($this->data['style'], $this->data['style_size'] ? $this->data['style_size'] : 0.5);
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

        $merge = $this->data['merge'] ?: '/storage/app/public/images/qr-logo.png';
        $gen->merge($merge, $this->data['merge_percentage'] ? $this->data['merge_percentage'] : 0.25);

        return $gen->generate('qr-design');
    }

    protected function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return [
            'r' => $r,
            'g' => $g,
            'b' => $b,
        ];
    }
}
