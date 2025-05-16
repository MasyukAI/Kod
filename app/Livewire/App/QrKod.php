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
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use SimpleSoftwareIO\QrCode\Generator;

/**
 * @property Form $form
 * @property Kod $record
 */
class QrKod extends Component implements HasForms
{
    use InteractsWithForms;

    public Kod $record;

    public ?array $data = [];

    public string $link;

    public bool $is_hub = false;

    public Kod $kod;

    public ?string $tempLogo = null;

    public function qrCode(): string
    {
        return base64_encode((string) $this->qr()->__toString());
    }

    public function mount(): void
    {
        $this->kod = Kod::withoutGlobalScope('owner')->first();

        // Fetch the data from the database
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', $this->is_hub)
            ->first();

        // Fill the form with the prepared attributes
        $this->form->fill($data ? $data->toArray() : null);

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
                            ->key('select-qr_id-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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

                                    $data = Cache::remember("qr_data_$state", now()->addDays(7), fn (): array => Qr::find($state)->toArray());

                                    $data['qr_id'] = $state;

                                    $this->form->fill($data);
                                }
                            })
                            ->live(),
                        Actions::make([
                            Action::make('save')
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
                            ->key('radio-eye-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                            ->key('radio-style-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                            ->key('select-style_size-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                            ->key('color-picker-color-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                            ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                            ->afterStateUpdated(function ($state, $old, Get $get, Set $set): void {
                                if (! $this->isValidHexColor($state)) {
                                    $set('color', $old);
                                }
                            }),
                        ColorPicker::make('background_color')
                            ->live()
                            ->key('color-picker-background_color-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                            ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                            ->afterStateUpdated(function ($state, $old, Set $set): void {
                                if (! $this->isValidHexColor($state)) {
                                    $set('background_color', $old);
                                }
                            }),
                        Toggle::make('is_gradient')
                            ->label('Has Gradient')
                            ->live()
                            ->key('toggle-is_gradient-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                                    ->key('color-picker-gradient_from-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                                    ->key('color-picker-gradient_to-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                    ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                    ->afterStateUpdated(function ($state, $old, Set $set): void {
                                        if (! $this->isValidHexColor($state)) {
                                            $set('gradient_to', $old);
                                        }
                                    }),

                                Select::make('gradient_type')
                                    ->validationAttribute('Gradient Type')
                                    ->live()
                                    ->key('select-gradient_type-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                            ->key('toggle-is_eye_color-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                            ]),

                        Fieldset::make('Eye Color')->schema([
                            ColorPicker::make('eye_color_inner_0')
                                ->label('Top Left (Inner)')
                                ->live()
                                ->key('color-picker-eye_color_inner_0-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_0')
                                ->label('Top Left (Outer)')
                                ->live()
                                ->key('color-picker-eye_color_outer_0-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_0', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_1')
                                ->label('Top Right (Inner)')
                                ->live()
                                ->key('color-picker-eye_color_inner_1-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_1')
                                ->label('Top Right (Outer)')
                                ->live()
                                ->key('color-picker-eye_color_outer_1-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_outer_1', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_2')
                                ->label('Bottom Left (Inner)')
                                ->live()
                                ->key('color-picker-eye_color_inner_2-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
                                ->afterStateUpdated(function ($state, $old, Set $set): void {
                                    if (! $this->isValidHexColor($state)) {
                                        $set('eye_color_inner_2', $old);
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_2')
                                ->label('Bottom Left (Outer)')
                                ->live()
                                ->key('color-picker-eye_color_outer_2-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
                                ->regex('/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/')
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
                                            ->key('select-merge-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                                            ->maxSize(500)
                                            ->imageEditorAspectRatios([
                                                null,
                                                '1:1',
                                                '2:1',
                                                '3:1',
                                            ])
                                            ->key('file-upload-logo-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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
                                                    - <strong>Maximum Size:</strong> 500KB<br>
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
                            ->key('select-merge_percentage-' . ($this->data['qr_id'] ?? 'no-theme')) // Unique key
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

        $mediaId = 0;

        if ($this->tempLogo && file_exists($this->tempLogo)) {
            $merge = $this->tempLogo;
            $gen->merge($this->tempLogo, (float) $this->data['merge_percentage'] ?: 0.2, true);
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
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, true);
        } elseif ($this->is_hub && $this->record->qrHub?->hasMedia('hub-qr-logos')) {
            $mediaId = $this->record->qr->getFirstMedia('hub-qr-logos')->id;
            $merge = $this->record->qrHub->getFirstMediaUrl('hub-qr-logos');
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, true);
        } else {
            if (app()->environment('production')) {
                $merge = Storage::url('ui/qr-logos/matrix.png');
            } else {
                $merge = Storage::disk('local')->url('app/public/ui/qr-logos/matrix.png');
            }
            $gen->merge($merge, (float) $this->data['merge_percentage'] ?: 0.2, app()->environment('production'));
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
            $this->removeLogo();
        }

        $this->record->refresh();

        new QrSavedNotification($this->record, $this->is_hub)();
    }

    public function delete(): void
    {
        $this->authorize('deleteQrLogo', $this->record);

        $this->removeLogo();

        new QrLogoDeletedNotification($this->record, $this->is_hub)();
    }

    public function clear(): void
    {
        $this->tempLogo = null;

        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_hub', $this->is_hub)
            ->where('is_theme', false)
            ->first();

        $this->form->fill($data ? $data->toArray() : null);

        new QrClearedNotification($this->record, $this->is_hub)();
    }

    public function resetQr(): void
    {
        $this->tempLogo = null;

        // Define the attributes for the `updateOrCreate` lookup
        $attributes = [
            'kod_id' => $this->record->id,
            'is_hub' => $this->is_hub,
            'is_theme' => false,
        ];

        $data = array_merge($this->defaultValues(), $attributes);

        Qr::updateOrCreate(
            $attributes,
            $data
        );

        $this->record->refresh();

        $this->form->fill();

        new QrResetNotification($this->record, $this->is_hub)();
    }

    public function defaultValues(): array
    {
        // Define the default values for all fields
        return [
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
        ];
    }

    public function removeLogo(): void
    {
        try {
            if ($this->is_hub) {
                $media = $this->record->qrHub?->getFirstMedia('hub-qr-logos');
            } else {
                $media = $this->record->qr?->getFirstMedia('kod-qr-logos');
            }

            if ($media) {
                $media->delete();
            }

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
        }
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
        $hexColorRegex = '/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/';

        return $hex && preg_match($hexColorRegex, (string) $hex) === 1;
    }
}
