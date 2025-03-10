<?php

declare(strict_types=1);

namespace App\Livewire\App;

use App\Models\Kod;
use App\Models\Qr;
use App\Notifications\Qr\QrClearedNotification;
use App\Notifications\Qr\QrLogoDeletedNotification;
use App\Notifications\Qr\QrResetNotification;
use App\Notifications\Qr\QrSavedNotification;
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
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use SimpleSoftwareIO\QrCode\Generator;

/**
 * @property Form $form
 * @property Kod $record
 */
#[Lazy]
class QrKod extends Component implements HasForms
{
    use InteractsWithForms;

    public Kod $record;

    public ?array $data = [];

    public string $link;

    public bool $is_hub = false;

    public Kod $kod;

    public ?string $tempLogo = null;

    public function qrCode()
    {
        return base64_encode($this->qr()->__toString());
    }

    public function mount(): void
    {
        $this->kod = Kod::withoutGlobalScope('owner')->first();

        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', $this->is_hub)
            ->first();

        $this->form->fill($data ? $data->only([
            'qr_id',
            'eye',
            'style',
            'style_size',
            'color',
            'background_color',
            'is_gradient',
            'gradient_from',
            'gradient_to',
            'gradient_type',
            'is_eye_color',
            'eye_color_inner_0',
            'eye_color_outer_0',
            'eye_color_inner_1',
            'eye_color_outer_1',
            'eye_color_inner_2',
            'eye_color_outer_2',
            'merge',
            'merge_percentage',
        ]) : [
            'qr_id' => null,
            'eye' => null,
            'style' => null,
            'style_size' => null,
            'color' => null,
            'background_color' => null,
            'is_gradient' => false,
            'gradient_from' => null,
            'gradient_to' => null,
            'gradient_type' => null,
            'is_eye_color' => false,
            'eye_color_inner_0' => null,
            'eye_color_outer_0' => null,
            'eye_color_inner_1' => null,
            'eye_color_outer_1' => null,
            'eye_color_inner_2' => null,
            'eye_color_outer_2' => null,
            'merge' => null,
            'merge_percentage' => null,
        ]);

        $this->link = $this->is_hub ? $this->record->hubUrl : $this->record->url;
    }

    public function form(Form $form): Form
    {
        return $form
            ->extraAttributes(['class' => 'qr-main'])
            ->schema([
                Placeholder::make('link')
                    ->hiddenLabel()
                    ->extraAttributes(['class' => 'text-center font-bold'])
                    ->content(fn (): HtmlString => new HtmlString('<a target="_blank" href="'.$this->link.'">'.$this->link.'</a>'))
                    ->columnSpanFull(),
                Split::make([
                    Section::make([
                        Placeholder::make('qr')
                            ->hiddenLabel()
                            ->content(fn (): HtmlString => new HtmlString('<img src="data:image/png;base64,'.$this->qrCode().'" alt="qr" />')),
                        Select::make('qr_id')
                            ->label('Theme')
                            ->options(fn () => Cache::remember('qr_theme', now()->addDays(7), function () {
                                $qr = Qr::with(['kod' => function ($query): void {
                                    $query->withoutGlobalScope('owner');
                                }])
                                    ->where('is_theme', 1)
                                    ->whereNotNull('published_at')
                                    ->get();

                                return $qr->mapWithKeys(fn ($item) =>
                                    /** @var Qr $item */
                                    [$item->id => $item->kod->name]);
                            }))
                            ->afterStateUpdated(function ($state): void {
                                if ($state) {
                                    $data = Cache::remember("qr_data_$state", now()->addDays(7), fn () => Qr::find($state)?->only([
                                        'qr_id',
                                        'eye',
                                        'style',
                                        'style_size',
                                        'color',
                                        'background_color',
                                        'is_gradient',
                                        'gradient_from',
                                        'gradient_to',
                                        'gradient_type',
                                        'is_eye_color',
                                        'eye_color_inner_0',
                                        'eye_color_outer_0',
                                        'eye_color_inner_1',
                                        'eye_color_outer_1',
                                        'eye_color_inner_2',
                                        'eye_color_outer_2',
                                        'merge',
                                        'merge_percentage',
                                    ]));

                                    if ($data) {
                                        $data['qr_id'] = $state;

                                        $this->data = $data;

//                                        $this->form->fill($data);
                                    }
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
                                ->visible(fn (): bool => $this->is_hub
                                    ? ($this->record->qrHub?->hasMedia('hub-qr-logos') ?? false)
                                    : ($this->record->qr?->hasMedia('kod-qr-logos') ?? false)
                                )->requiresConfirmation()
                                ->modalDescription('Are you sure you want to delete the logo?')
                                ->color('primary')
                                ->action(fn () => $this->delete()),
                            Action::make('clear')
                                ->color(Color::Yellow)
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to clear changes from last saved?')
                                ->action(fn () => $this->clear()),
                            Action::make('reset')
                                ->color(Color::Red)
                                ->requiresConfirmation()
                                ->modalDescription('Are you sure you want to reset all settings?')
                                ->action(fn () => $this->resetQr()),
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
                            ->afterStateUpdated(function ($state, $old, Set $set): void {
                                if ($state === '') {
                                    $set('background_color', null);
                                } elseif (! $this->isValidHexColor($state)) {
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
                            ])->afterStateUpdated(function ($state, Get $get, Set $set): void {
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
                                    ->afterStateUpdated(function ($state, Set $set): void {
                                        if (! $this->isValidHexColor($state)) {
                                            $set('color', null);
                                        }
                                    }),

                                ColorPicker::make('gradient_to')
                                    ->label('To')
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set): void {
                                        if (! $this->isValidHexColor($state)) {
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
                            ->visible(fn (Get $get): mixed => $get('is_gradient')),

                        Toggle::make('is_eye_color')
                            ->label('Has Eye Color')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                //                                'lg' => 2,
                            ])
                            ->afterStateUpdated(function ($state, Get $get, Set $set): void {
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
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_0')
                                ->label('Top Left (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_1')
                                ->label('Top Right (Inner)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_1')
                                ->label('Top Right (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_2')
                                ->label('Bottom Left (Inner)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_2', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_2')
                                ->label('Bottom Left (Outer)')
                                ->live()
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_2', $old);
                                    }
                                }),
                        ])
                            ->columnSpanFull()
                            ->visible(fn (Get $get): mixed => $get('is_eye_color')),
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
                                            ->afterStateUpdated(function (Set $set): void {
                                                $this->tempLogo = null;
                                                $set('logo', null);
                                            })
                                            ->options(fn () => $this->kod->getMedia('qr-logos')
                                                ->mapWithKeys(fn ($item) => [$item->file_name => view('filament.hq.pages.qr-theme-logo', ['filename' => $item->file_name, 'name' => $item->name])->render()])->toArray())
                                            ->getSearchResultsUsing(fn (string $search) => $this->kod->getMedia('qr-logos')
                                                ->filter(fn ($item): bool => str_contains($item->name, $search))
                                                ->mapWithKeys(fn ($item) => [
                                                    $item->file_name => view('filament.hq.pages.qr-theme-logo', [
                                                        'filename' => $item->file_name,
                                                        'name' => $item->name,
                                                    ])->render(),
                                                ])->toArray()),
                                    ]),
                                Tabs\Tab::make('Upload Logo')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('logo')
                                            ->hiddenLabel()
                                            ->extraFieldWrapperAttributes(['class' => 'qr-logo'])
                                            ->collection(fn (): string => $this->is_hub ? 'hub-qr-logos' : 'kod-qr-logos')
                                            ->columnSpanFull()
                                            ->preserveFilenames()
                                            ->disk(app()->isProduction() ? 'cloud' : 'public')
                                            ->visibility('public')
                                            ->acceptedFileTypes(['image/png'])
                                            ->imageEditor()
                                            ->maxSize(50)
                                            ->imageEditorAspectRatios([
                                                null,
                                                '1:1',
                                                '2:1',
                                                '3:1',
                                            ])
                                            ->afterStateUpdated(function ($state, Set $set): void {
                                                if ($state) {
                                                    $this->tempLogo = $state->getRealPath();
                                                    $set('merge', null);
                                                } else {
                                                    $this->tempLogo = null;
                                                }
                                            })
                                            ->saveRelationshipsUsing(static function (SpatieMediaLibraryFileUpload $component): void {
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
                                                fn (TemporaryUploadedFile $file): string => 'logo.png'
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
                    ])->extraAttributes(['class' => 'qr-right']),

                ])->from('lg')->columnSpanFull(),

            ])->statePath('data')->model(Qr::class);
    }

    public function qr()
    {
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

        $mediaId = 0;

        if ($this->tempLogo && file_exists($this->tempLogo)) {
            $merge = $this->tempLogo;
            $gen->merge($this->tempLogo, (float)$this->data['merge_percentage'] ?: 0.2, true);
        } elseif ($this->data['merge']) {
            if (app()->environment('production')) {
                $merge = Storage::url('ui/qr-logos/'.$this->data['merge']);
            } else {
                $merge = Storage::disk('local')->url('app/public/ui/qr-logos/'.$this->data['merge']);
            }
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, app()->environment('production'));
        } elseif (! $this->is_hub && $this->record->qr?->hasMedia('kod-qr-logos')) {
            $mediaId = $this->record->qr->getFirstMedia('kod-qr-logos')->id;
            $merge = $this->record->qr->getFirstMediaUrl('kod-qr-logos');
            $gen->merge($merge, $this->data['merge_percentage'] ?: 0.2, true);
        } elseif ($this->is_hub && $this->record->qrHub?->hasMedia('hub-qr-logos')) {
            $mediaId = $this->record->qr->getFirstMedia('hub-qr-logos')->id;
            $merge = $this->record->qrHub->getFirstMediaUrl('hub-qr-logos');
            $gen->merge($merge, $this->data['merge_percentage'] ?: 0.2, true);
        } else {
            if (app()->environment('production')) {
                $merge = Storage::url('ui/qr-logos/matrix.png');
            } else {
                $merge = Storage::disk('local')->url('app/public/ui/qr-logos/matrix.png');
            }
            $gen->merge($merge, $this->data['merge_percentage'] ?: 0.2, app()->environment('production'));
        }

        $cacheKey = md5(json_encode([
            'kod_id' => $this->record->id,
            'is_hub' => $this->is_hub,
            'data' => $this->data,
            'merge' => $merge,
            'media' => $mediaId,
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(30), fn () => $gen->generate($this->link.'?qr'));
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $qr = Qr::updateOrCreate(
            ['kod_id' => $this->record->id, 'is_hub' => $this->is_hub, 'is_theme' => false],
            $data
        );

        $this->form->model($qr)->saveRelationships();

        if ($qr->merge) {
            $this->delete();
        }

        $this->record->refresh();

        (new QrSavedNotification($this->record, $this->is_hub))();
    }

    public function delete(): void
    {
        $this->authorize('deleteQrLogo', $this->record);

        try {
            if ($this->is_hub) {
                $media = $this->record->qrHub?->getFirstMedia('hub-qr-logos');
            } else {
                $media = $this->record->qr?->getFirstMedia('kod-qr-logos');
            }

            if ($media) {
                $media->delete();
            }

            $this->record->refresh();

            (new QrLogoDeletedNotification($this->record, $this->is_hub))();

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
        }
    }

    public function clear(): void
    {
        $this->tempLogo = null;

        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_hub', $this->is_hub)
            ->where('is_theme', false)
            ->first();

        if ($data) {
            $this->form->fill($data->toArray());
        } else {
            $this->form->fill();
        }

        (new QrClearedNotification($this->record, $this->is_hub))();
    }

    public function resetQr(): void
    {
        $this->tempLogo = null;

        $data = $this->form->getState();

        // Define the attributes for the `updateOrCreate` lookup
        $attributes = [
            'kod_id' => $this->record->id,
            'is_hub' => $this->is_hub,
            'is_theme' => false,
        ];

        // Reset all other array keys in `$data` to `null` if not in attributes
        $data = array_map(fn ($value): null => null, $data);
        $data = array_merge($data, $attributes); // Merge the attributes back into the data

        $qr = Qr::updateOrCreate(
            $attributes,
            $data
        );

        $this->delete();

        $this->form->fill($qr->toArray());

        (new QrResetNotification($this->record, $this->is_hub))();
    }

    protected function hexToRgb($hex): array
    {
        if ($hex === null) {
            return [
                'r' => 0,
                'g' => 0,
                'b' => 0,
            ];
        }

        $hex = mb_ltrim($hex, '#');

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
        // Support both 3 and 6-character hex colors
        $hexColorRegex = '/^#(?:[0-9a-fA-F]{3}){1,2}$/';

        return $hex && preg_match($hexColorRegex, (string) $hex) === 1;
    }
}
