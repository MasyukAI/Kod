<?php

/** @noinspection PhpNewClassMissingParameterListInspection */

namespace App\Livewire;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Generator;

class Qr extends Component implements HasForms
{
    use InteractsWithForms;

    public Model $record;

    public ?array $data = [];

    public function mount()
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()
                    ->columns([
                        'default' => '1',
                        'lg' => '2',
                    ])
                    ->schema([
                        TextInput::make('size')
                            ->default(300)
                            ->minValue(200)
                            ->maxValue(500)
                            ->hint('200 - 500')
                            ->label('Size')
                            ->step(1)
                            ->integer()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state < 200 || $state > 500) {
                                    $set('size', 300);
                                }
                            }),
                        TextInput::make('margin')
                            ->label('Outer Margin')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(3)
                            ->hint('0 - 3')
                            ->step(1)
                            ->live()
                            ->default(1)
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state < 0 || $state > 3) {
                                    $set('margin', 1);
                                }
                            }),
                        Radio::make('eye')
                            ->label('Eye Style')
                            ->live()
                            ->inline()
                            ->default('square')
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
                            ->default('square')
                            ->options([
                                'square' => __('Square'),
                                'round' => __('Round'),
                                'dot' => __('Dot'),
                            ]),
                        TextInput::make('style-size')
                            ->label('Body Style Size')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(0.9)
                            ->hint('0.1 - 0.9')
                            ->step(0.1)
                            ->live()
                            ->default(0.5)
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state < 0.1 || $state > 0.9) {
                                    $set('margin', 0.5);
                                }
                            }),
                        ColorPicker::make('color')
                            ->label('QR Color')
                            ->live()
                            ->rgb()
                            ->default('rgb(0,0,0)')
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (is_null($this->parseRgb($state))) {
                                    $set('color', 'rgb(0,0,0)');
                                }
                            }),
                        //                        TextInput::make('color-alpha')
                        //                            ->label('QR Color Opacity')
                        //                            ->postfix('%')
                        //                            ->integer()
                        //                            ->minValue(1)
                        //                            ->maxValue(100)
                        //                            ->live()
                        //                            ->default(100)
                        //                            ->afterStateUpdated(function ($state, Set $set) {
                        //                                if ($state < 1 || $state > 100) {
                        //                                    $set('color-alpha', 100);
                        //                                }
                        //                            }),
                        ColorPicker::make('backgroundColor')
                            ->live()
                            ->rgb()
                            ->default('rgb(255, 255, 255)')
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (is_null($this->parseRgb($state))) {
                                    $set('color', 'rgb(255, 255, 255)');
                                }
                            }),
                        //                        TextInput::make('backgroundColor-alpha')
                        //                            ->label('Background Color Opacity')
                        //                            ->integer()
                        //                            ->minValue(1)
                        //                            ->maxValue(100)
                        //                            ->live()
                        //                            ->postfix('%')
                        //                            ->afterStateUpdated(function ($state, Set $set) {
                        //                                if ($state < 1 || $state > 100) {
                        //                                    $set('backgroundColor-alpha', 100);
                        //                                }
                        //                            })
                        //                            ->default(100),
                        Toggle::make('is_gradient')
                            ->label('Has Gradient')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ])
                            ->reactive(),

                        Fieldset::make('Gradient')
                            ->schema([
                                ColorPicker::make('gradient_from')
                                    ->label('From')
                                    ->live()
                                    ->rgb()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if (is_null($this->parseRgb($state))) {
                                            $set('color', null);
                                        }
                                    }),

                                ColorPicker::make('gradient_to')
                                    ->label('To')
                                    ->live()
                                    ->rgb()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if (is_null($this->parseRgb($state))) {
                                            $set('color', null);
                                        }
                                    }),

                                Select::make('gradient_type')
                                    ->live()
                                    ->label('Type')
                                    ->options([
                                        'vertical' => __('Vertical'),
                                        'horizontal' => __('Horizontal'),
                                        'diagonal' => __('Diagonal'),
                                        'inverse_diagonal' => __('Inverse Diagonal'),
                                        'radial' => __('Radial'),
                                    ]),
                            ])
                            ->columns([
                                'sm' => 1,
                                'lg' => 3,
                            ])
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ])
                            ->visible(fn (Get $get) => $get('is_gradient')),

                        Toggle::make('is_eye_color')
                            ->label('Has Eye Color')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ]),

                        Fieldset::make('Eye Color')->schema([
                            ColorPicker::make('eye_color_inner_0')
                                ->label('Top Left (Inner)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_0')
                                ->label('Top Left (Outer)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_1')
                                ->label('Top Right (Inner)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_1')
                                ->label('Top Right (Outer)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                            ColorPicker::make('eye_color_inner_2')
                                ->label('Bottom Left (Inner)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                            ColorPicker::make('eye_color_outer_2')
                                ->label('Bottom Left (Outer)')
                                ->default('rgb(0,0,0)')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (is_null($this->parseRgb($state))) {
                                        $set('color', 'rgb(0,0,0)');
                                    }
                                }),
                        ])
                            ->columns([
                                'sm' => 1,
                                'lg' => 3,
                            ])
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ])
                            ->visible(fn (Get $get) => $get('is_eye_color')),

                        TextInput::make('merge')
                            ->label('Center Image')
                            ->placeholder('e.g https://yourdomain/yourimage.png|jpg etc')
                            ->hint('Full image URL')
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (! $this->isValidImageUrl($state)) {
                                    $set('merge', null);
                                }
                            })
                            ->live(onBlur: true),
                        TextInput::make('merge-percentage')
                            ->label('Center Image Size')
                            ->numeric()
                            ->live()
                            ->hint('0.05 - 0.5')
                            ->minValue(0.05)
                            ->maxValue(0.5)
                            ->step(0.05)
                            ->default(0.25)
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state < 0.05 || $state > 0.5) {
                                    $set('merge-percentage', 0.25);
                                }
                            }),

                        Select::make('encoding')
                            ->live()
                            ->options([
                                'ASCII' => 'ASCII',
                                'EUC-KR' => 'EUC-KR',
                                'GBK' => 'GBK',
                                'ISO-8859-1' => 'ISO-8859-1',
                                'ISO-8859-2' => 'ISO-8859-2',
                                'ISO-8859-3' => 'ISO-8859-3',
                                'ISO-8859-4' => 'ISO-8859-4',
                                'ISO-8859-5' => 'ISO-8859-5',
                                'ISO-8859-6' => 'ISO-8859-6',
                                'ISO-8859-7' => 'ISO-8859-7',
                                'ISO-8859-8' => 'ISO-8859-8',
                                'ISO-8859-9' => 'ISO-8859-9',
                                'ISO-8859-10' => 'ISO-8859-10',
                                'ISO-8859-11' => 'ISO-8859-11',
                                //                                'ISO-8859-12' => 'ISO-8859-12',
                                'ISO-8859-13' => 'ISO-8859-13',
                                'ISO-8859-14' => 'ISO-8859-14',
                                'ISO-8859-15' => 'ISO-8859-15',
                                'ISO-8859-16' => 'ISO-8859-16',
                                'SHIFT-JIS' => 'SHIFT-JIS',
                                'UTF-16BE' => 'UTF-16BE',
                                'UTF-8' => 'UTF-8',
                                'WINDOWS-1250' => 'WINDOWS-1250',
                                'WINDOWS-1251' => 'WINDOWS-1251',
                                'WINDOWS-1252' => 'WINDOWS-1252',
                                'WINDOWS-1256' => 'WINDOWS-1256',
                            ]),

                        Select::make('errorCorrection')
                            ->label('Correction')
                            ->live()
                            ->options([
                                'L' => '7%',
                                'M' => '15%',
                                'Q' => '25%',
                                'H' => '30%',
                            ]),
                    ]),

            ])->statePath('data');
    }

    protected function parseRgb($input)
    {
        // Define the regular expression pattern for the RGB format
        $pattern = '/^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$/';

        // Perform the regex match
        if (preg_match($pattern, $input, $matches)) {
            // Extract the RGB values from the matches
            $r = (int) $matches[1];
            $g = (int) $matches[2];
            $b = (int) $matches[3];

            // Check if the values are within the valid range
            if ($r >= 0 && $r <= 255 && $g >= 0 && $g <= 255 && $b >= 0 && $b <= 255) {
                return [
                    'r' => $r,
                    'g' => $g,
                    'b' => $b,
                ];
            }
        }

        // Return null if the format is invalid
        return null;
    }

    /**
     * Validate if a URL points to an image.
     *
     * @param  string  $url  The URL to validate.
     * @return bool True if the URL is valid and points to an image, false otherwise.
     */
    protected function isValidImageUrl($url)
    {
        // Check if the URL is a valid format
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        // Check if the URL points to an image by checking the file extension
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        $urlPath = parse_url($url, PHP_URL_PATH);
        $pathInfo = pathinfo($urlPath);
        $extension = strtolower($pathInfo['extension'] ?? '');

        if (! in_array($extension, $imageExtensions)) {
            return false;
        }

        // Check if the URL returns an image by fetching the headers
        $headers = @get_headers($url);
        if ($headers && strpos($headers[0], '200')) {
            $contentType = null;
            foreach ($headers as $header) {
                if (stripos($header, 'Content-Type:') === 0) {
                    $contentType = trim(substr($header, 13));
                    break;
                }
            }

            // Validate that the content type is an image
            return $contentType && strpos($contentType, 'image/') === 0;
        }

        return false;
    }

    public function qr()
    {
        $gen = (new Generator)->format('png')->size($this->data['size']);

        if ($this->data['color']) {
            $rgb = sscanf($this->data['color'], 'rgb(%d, %d, %d)');
            $gen->color($rgb[0], $rgb[1], $rgb[2]);
        }

        if ($this->data['backgroundColor']) {
            $rgb = sscanf($this->data['backgroundColor'], 'rgb(%d, %d, %d)');
            $gen->backgroundColor($rgb[0], $rgb[1], $rgb[2]);
        }

        if ($this->data['gradient_from'] && $this->data['gradient_to'] && $this->data['gradient_type']) {
            $rgb_from = sscanf($this->data['gradient_from'], 'rgb(%d, %d, %d)');
            $rgb_to = sscanf($this->data['gradient_to'], 'rgb(%d, %d, %d)');
            $gen->gradient($rgb_from[0], $rgb_from[1], $rgb_from[2], $rgb_to[0], $rgb_to[1], $rgb_to[2], $this->data['gradient_type']);
        }

        if ($this->data['eye_color_inner_0'] || $this->data['eye_color_outer_0']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_0'], 'rgb(%d, %d, %d)');
            $rgb_outer = sscanf($this->data['eye_color_outer_0'], 'rgb(%d, %d, %d)');
            $gen->eyeColor(0, $rgb_outer[0], $rgb_outer[1], $rgb_outer[2], $rgb_inner[0], $rgb_inner[1], $rgb_inner[2]);
        }

        if ($this->data['eye_color_inner_1'] || $this->data['eye_color_outer_1']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_1'], 'rgb(%d, %d, %d)');
            $rgb_outer = sscanf($this->data['eye_color_outer_1'], 'rgb(%d, %d, %d)');
            $gen->eyeColor(1, $rgb_outer[0], $rgb_outer[1], $rgb_outer[2], $rgb_inner[0], $rgb_inner[1], $rgb_inner[2]);
        }

        if ($this->data['eye_color_inner_2'] || $this->data['eye_color_outer_2']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_2'], 'rgb(%d, %d, %d)');
            $rgb_outer = sscanf($this->data['eye_color_outer_2'], 'rgb(%d, %d, %d)');
            $gen->eyeColor(2, $rgb_outer[0], $rgb_outer[1], $rgb_outer[2], $rgb_inner[0], $rgb_inner[1], $rgb_inner[2]);
        }

        if ($this->data['style']) {
            $gen->style($this->data['style'], $this->data['style-size']);
        }

        if ($this->data['eye']) {
            $gen->eye($this->data['eye']);
        }

        if ($this->data['margin']) {
            $gen->margin($this->data['margin']);
        }

        if ($this->data['errorCorrection']) {
            $gen->errorCorrection($this->data['errorCorrection']);
        }

        if ($this->data['encoding']) {
            $gen->encoding($this->data['encoding']);
        }

        if ($this->data['merge']) {
            $gen->merge($this->data['merge'], $this->data['merge-percentage'], true);
        } else {
            $gen->merge('/public/images/kod.png', $this->data['merge-percentage']);
        }

        return $gen->generate($this->link());
    }

    protected function link()
    {
        $path = $this->record->parent_id ? $this->record->sub : $this->record->kod;

        return config('app.url').'/'.$path;
    }

    public function create()
    {
        dd($this->form->getState());
    }
}
