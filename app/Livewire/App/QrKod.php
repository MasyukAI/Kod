<?php

declare(strict_types=1);

namespace App\Livewire\App;

use App\Models\Kod as KodModel;
use App\Models\Qr;
use App\Models\User;
use Exception;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Split;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use SimpleSoftwareIO\QrCode\Generator;

#[Lazy]
final class QrKod extends Component implements HasForms
{
    use InteractsWithForms;

    public Model $record;

    public ?array $data = [];

    public $tempLogo = null;

    public function mount(): void
    {
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', false)
            ->first();

        if ($data) {
            $this->form->fill($data->toArray());
        } else {
            $this->form->fill();
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->extraAttributes(['class' => 'qr-main'])
            ->schema([
                Placeholder::make('link')
                    ->hiddenLabel()
                    ->extraAttributes(['class' => 'text-center'])
                    ->content(fn () => new HtmlString('<a target="_blank" href="'.$this->record->url.'">'.$this->record->url.'</a>'))
                    ->columnSpanFull(),
                Split::make([
                    Section::make([
                        Placeholder::make('qr')
                            ->hiddenLabel()
                            ->content(function () {
                                return new HtmlString('<img src="data:image/png;base64,'.base64_encode($this->qr()->__toString()).'" alt="qr" />');
                            }),
                        Select::make('qr_id')
                            ->label('Theme')
                            ->options(function () {
                                //                                $kod = Cache::remember('qr_coloring', 60 * 60, function () {
                                $kod = KodModel::withoutGlobalScopes(['owner'])
                                    ->where('parent_id', 1)
                                    ->with('qr')
                                    ->get();

                                return $kod->filter(function ($item) {
                                    // Only keep items where the 'qr' relationship exists
                                    return $item->qr !== null;
                                })->mapWithKeys(function ($item) {
                                    // Map the filtered items
                                    return [$item->qr->id => $item->name];
                                });
                            })
                            ->afterStateUpdated(function ($state, $old, Set $set) {
                                if ($state) {

                                    //                                    $fillable = Cache::remember('qr_coloring_'.$state, 60 * 60, function () use ($state) {
                                    $data = Qr::find($state);
                                    $data['qr_id'] = $state;

                                    //                                        return $data;
                                    //                                    });

                                    $this->form->fill($data->toArray());
                                }
                            })
                            ->live(),
                        Actions::make([
                            Action::make('save')
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to save these settings?')
                                ->color('primary')
                                ->action(fn () => $this->save()),
                            Action::make('delete')
                                ->label('Delete Logo')
                                ->visible(fn () => $this->record->qr?->hasMedia('qr-logos'))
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
                        //                        Select::make('size')
                        //                            ->options([
                        //                                '200' => 'Very Small',
                        //                                '250' => 'Small',
                        //                                '300' => 'Medium',
                        //                                '350' => 'Large',
                        //                                '400' => 'Very Large',
                        //                            ])
                        //                            ->placeholder(null)
                        //                            ->live(debounce: 500),
                        //                        Select::make('margin')
                        //                            ->label('Outer Margin')
                        //                            ->options([
                        //                                '0' => 'None',
                        //                                '1' => 'Small',
                        //                                '2' => 'Medium',
                        //                                '3' => 'Large',
                        //                            ])
                        //                            ->placeholder(null)
                        //                            ->live(debounce: 500),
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
                                if ($state === '') {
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
                                if ($state === '') {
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
                        Tabs::make('Logo')
                            ->columnStart(1)
                            ->extraAttributes(['class' => 'qr-logo-tabs'])
                            ->tabs([
                                Tabs\Tab::make('Select Logo')
                                    ->schema([
                                        Select::make('merge')
                                            ->hiddenLabel()
                                            ->label('Logo')
                                            ->columnStart(1)
                                            ->allowHtml()
                                            ->live()
                                            ->columnSpanFull()
                                            ->preload()
                                            ->searchable()
                                            ->afterStateUpdated(function (Set $set) {
                                                $this->tempLogo = null;
                                                $set('logo', null);
                                            })
                                            ->options(function ($state) {
                                                //                                                dd($state);

                                                return User::find(1)->getMedia('system-qr-logos')
                                                    ->mapWithKeys(function ($item) {

                                                        return [$item->file_name => view('filament.hq.pages.qr-theme-logo', ['filename' => $item->file_name, 'name' => $item->name])->render()];
                                                    })->toArray();
                                            })
                                            ->getSearchResultsUsing(function (string $search) {
                                                return User::find(1)
                                                    ->getMedia('system-qr-logos')
                                                    ->filter(function ($item) use ($search) {
                                                        return str_contains($item->name, $search);
                                                    })
                                                    ->mapWithKeys(function ($item) {
                                                        return [
                                                            $item->file_name => view('filament.hq.pages.qr-theme-logo', [
                                                                'filename' => $item->file_name,
                                                                'name' => $item->name,
                                                            ])->render(),
                                                        ];
                                                    })->toArray();
                                            }),
                                    ]),
                                Tabs\Tab::make('Upload Logo')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('logo')
                                            ->hiddenLabel()
                                            ->extraFieldWrapperAttributes(['class' => 'qr-logo'])
                                            ->collection('qr-logos')
                                            ->columnSpanFull()
                                            ->live()
                                            ->preserveFilenames()
                                            ->disk('spaces')
                                            ->visibility('public')
                                            ->customProperties(function () {
                                                return ['country' => $this->record->country];
                                            })
                                            ->acceptedFileTypes(['image/png'])
                                            ->imageEditor()
                                            ->maxSize(50)
                                            ->imageEditorAspectRatios([
                                                null,
                                                '1:1',
                                                '2:1',
                                                '3:1',
                                            ])
                                            ->afterStateUpdated(function ($state, Set $set) {
                                                if ($state) {
                                                    $this->tempLogo = $state->getRealPath();
                                                    $set('merge', null);
                                                } else {
                                                    $this->tempLogo = null;
                                                }
                                            })
                                            ->saveRelationshipsUsing(static function (SpatieMediaLibraryFileUpload $component) {
                                                $component->saveUploadedFiles();
                                            })
                                            ->helperText(new HtmlString(
                                                'Upload a logo image with these specifications:<br>
                                                    - <strong>Maximum Size:</strong> 50KB<br>
                                                    - <strong>Image Type:</strong> PNG<br>
                                                    - <strong>Dimensions:</strong> Maximum height 200px, maximum width 200px<br>
                                                    - Use the editor to <strong>edit/crop</strong> before submitting.'
                                            ))
                                            ->label('Upload Logo')
                                            ->getUploadedFileNameForStorageUsing(
                                                fn (TemporaryUploadedFile $file): string => (string) $this->record->kod.'.png'
                                            ),
                                    ]),
                            ]),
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

                        //                        Select::make('encoding')
                        //                            ->placeholder(null)
                        //                            ->live()
                        //                            ->options([
                        //                                'ASCII' => 'ASCII',
                        //                                'EUC-KR' => 'EUC-KR',
                        //                                'GBK' => 'GBK',
                        //                                'ISO-8859-1' => 'ISO-8859-1',
                        //                                'ISO-8859-2' => 'ISO-8859-2',
                        //                                'ISO-8859-3' => 'ISO-8859-3',
                        //                                'ISO-8859-4' => 'ISO-8859-4',
                        //                                'ISO-8859-5' => 'ISO-8859-5',
                        //                                'ISO-8859-6' => 'ISO-8859-6',
                        //                                'ISO-8859-7' => 'ISO-8859-7',
                        //                                'ISO-8859-8' => 'ISO-8859-8',
                        //                                'ISO-8859-9' => 'ISO-8859-9',
                        //                                'ISO-8859-10' => 'ISO-8859-10',
                        //                                'ISO-8859-11' => 'ISO-8859-11',
                        //                                //                                'ISO-8859-12' => 'ISO-8859-12',
                        //                                'ISO-8859-13' => 'ISO-8859-13',
                        //                                'ISO-8859-14' => 'ISO-8859-14',
                        //                                'ISO-8859-15' => 'ISO-8859-15',
                        //                                'ISO-8859-16' => 'ISO-8859-16',
                        //                                'SHIFT-JIS' => 'SHIFT-JIS',
                        //                                'UTF-16BE' => 'UTF-16BE',
                        //                                'UTF-8' => 'UTF-8',
                        //                                'WINDOWS-1250' => 'WINDOWS-1250',
                        //                                'WINDOWS-1251' => 'WINDOWS-1251',
                        //                                'WINDOWS-1252' => 'WINDOWS-1252',
                        //                                'WINDOWS-1256' => 'WINDOWS-1256',
                        //                            ]),

                        //                        Select::make('error_correction')
                        //                            ->placeholder(null)
                        //                            ->label('Correction')
                        //                            ->live()
                        //                            ->options([
                        //                                'L' => '7%',
                        //                                'M' => '15%',
                        //                                'Q' => '25%',
                        //                                'H' => '30%',
                        //                            ]),
                    ])->extraAttributes(['class' => 'qr-right']),

                ])->from('lg')->columnSpanFull(),

            ])->statePath('data')->model(Qr::class);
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

        //        if ($this->data['error_correction']) {
        //            $gen->errorCorrection($this->data['error_correction']);
        //        }

        $gen->errorCorrection('H');

        //        if ($this->data['encoding']) {
        //            $gen->encoding($this->data['encoding']);
        //        }

        //        if ($this->tempLogo) {
        //            $imageUrl = $this->tempLogo;
        //        } else {
        //            $endpoint = config('filesystems.disks.spaces.url').'/';
        //
        //            if ($this->record->country) {
        //                $logo = 'qr-logo/'.$this->record->country.'/'.Str::lower(Str::substr($this->record->kod, 0, 1)).'/'.$this->record->kod;
        //            } else {
        //                $logo = 'qr-logo/'.Str::lower(Str::substr($this->record->kod, 0, 1)).'/'.$this->record->kod;
        //            }
        //
        //            try {
        //                $this->logoExists = Storage::disk('spaces')->exists($logo);
        //            } catch (\Exception $e) {
        //                $this->logoExists = false;
        //            }
        //
        //            if ($this->logoExists) {
        //                $imageUrl = $endpoint.$logo;
        //            } else {
        //                $imageUrl = null;
        //            }
        //        }
        //
        //        if ($imageUrl) {
        //            $gen->merge($imageUrl, $this->data['merge_percentage'] ? $this->data['merge_percentage'] : 0.25, true);
        //        } elseif ($this->data['merge']) {
        //            if (Str::startsWith($this->data['merge'], 'http')) {
        //                $gen->merge($this->data['merge'], $this->data['merge_percentage'] ? $this->data['merge_percentage'] : 0.25, true);
        //            } else {
        //                $merge = '/storage/app/public/images/system-qr-logos/'.$this->data['merge'];
        //                $gen->merge($merge, $this->data['merge_percentage'] ? $this->data['merge_percentage'] : 0.25);
        //            }
        //        } else {
        //            $merge = '/storage/app/public/images/qr-logo.png';
        //            $gen->merge($merge, $this->data['merge_percentage'] ? $this->data['merge_percentage'] : 0.25);
        //        }

        if ($this->tempLogo && file_exists($this->tempLogo)) {
            $gen->merge($this->tempLogo, $this->data['merge_percentage'] ? (float) $this->data['merge_percentage'] : 0.25, true);
        } elseif ($this->data['merge']) {
            $merge = Storage::url('images/system-qr-logos/'.$this->data['merge']);
            $gen->merge($merge, $this->data['merge_percentage'] ? (float) $this->data['merge_percentage'] : 0.25, true);
        } elseif ($this->record->qr?->hasMedia('qr-logos')) {
            $merge = $this->record->qr->getFirstMediaUrl('qr-logos');
            $gen->merge($merge, $this->data['merge_percentage'] ? (float) $this->data['merge_percentage'] : 0.25, true);
        } else {
            $merge = Storage::url('images/system-qr-logos/qr-logo.png');
            $gen->merge($merge, $this->data['merge_percentage'] ? (float) $this->data['merge_percentage'] : 0.25, true);
        }

        if (get_class($this) === "App\Livewire\App\QrKod") {
            return $gen->generate($this->record->url.'?qr=1');
        } elseif (get_class($this) === "App\Livewire\App\HubQrKod") {
            return $gen->generate($this->record->hubUrl.'?qr=1');
        }
    }

    public function save()
    {
        $data = $this->form->getState();

        $qr = Qr::updateOrCreate(
            ['kod_id' => $this->record->id, 'is_hub' => false, 'is_theme' => false],
            $data
        );

        $this->form->model($qr)->saveRelationships();

        if ($qr->merge) {

            $this->delete();

            dd($qr);
        }

        $this->record->refresh();

        Notification::make()
            ->title('Saved successfully')
            ->icon('heroicon-o-document-text')
            ->body('Changes to QR settings have been saved.')
            ->iconColor('success')
            ->color('success')
            ->send();

    }

    public function delete(): void
    {
        $this->authorize('delete', $this->record);

        try {
            $media = $this->record->qr->getFirstMedia('qr-logos');
            if ($media) {
                $this->record->qr->deleteMedia($media);
            }

            // Refresh the record after media deletion (optional)
            $this->record->refresh();

            // Optionally delete the record itself if needed
            // $this->record->delete();

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
            // Optionally rethrow or handle further
        }
    }

    public function clear(): void
    {
        $data = $this->form->getState();
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_hub', false)
            ->where('is_theme', false)
            ->first();

        if ($data) {
            $this->form->fill($data->toArray());
        } else {
            $this->form->fill();
        }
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

    protected function isValidHexColor($hex): bool
    {
        // Regular expression to match 6-character hex color format
        $hexColorRegex = '/^#([0-9A-Fa-f]{6})$/';

        if ($hex) {
            return preg_match($hexColorRegex, $hex) === 1;
        } else {
            return false;
        }
    }
}
