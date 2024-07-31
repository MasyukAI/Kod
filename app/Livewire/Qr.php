<?php

namespace App\Livewire;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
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

                Section::make()
                    ->id('main-card')
                    ->columns([
                        'default' => '1',
                        'lg' => '2',
                    ])
                    ->schema([
                        TextInput::make('size')
                            ->default(300)
                            ->label('Size')
                            ->live()
                            ->type('number'),
                        ColorPicker::make('color')
                            ->live()
                            ->rgb(),
                        TextInput::make('color-alpha')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->live()
                            ->default(100),
                        ColorPicker::make('backgroundColor')
                            ->live()
                            ->rgb(),
                        TextInput::make('backgroundColor-alpha')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->live()
                            ->default(100),
                        Toggle::make('is_gradient')
                            ->label('Has Gradient')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ])
                            ->reactive(),

                        Grid::make()
                            ->schema([
                                ColorPicker::make('gradient_from')
                                    ->live()
                                    ->rgb(),

                                ColorPicker::make('gradient_to')
                                    ->live()
                                    ->rgb(),

                                Select::make('gradient_type')
                                    ->live()
                                    ->default('vertical')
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
                            ->visible(fn (\Filament\Forms\Get $get) => $get('is_gradient')),

                        Toggle::make('is_eye_color')
                            ->label('Has Eye Color')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ]),

                        Grid::make()->schema([
                            ColorPicker::make('eye_color_inner_0')
                                ->live()
                                ->rgb(),

                            ColorPicker::make('eye_color_outer_0')
                                ->live()
                                ->rgb(),
                            ColorPicker::make('eye_color_inner_1')
                                ->live()
                                ->rgb(),

                            ColorPicker::make('eye_color_outer_1')
                                ->live()
                                ->rgb(),
                            ColorPicker::make('eye_color_inner_2')
                                ->live()
                                ->rgb(),

                            ColorPicker::make('eye_color_outer_2')
                                ->live()
                                ->rgb(),

                        ])
                            ->columns([
                                'sm' => 1,
                                'lg' => 3,
                            ])
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ])
                            ->visible(fn (\Filament\Forms\Get $get) => $get('is_eye_color')),

                        Select::make('eye')
                            ->live()
                            ->options([
                                'square' => __('Square'),
                                'circle' => __('Circle'),
                            ]),

                        Select::make('style')
                            ->live()
                            ->options([
                                'square' => __('Square'),
                                'round' => __('Round'),
                                'dot' => __('Dot'),
                            ]),
                        TextInput::make('style-size')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(0.9)
                            ->step(0.1)
                            ->live()
                            ->default(0.5),

                        TextInput::make('margin')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(1)
                            ->live()
                            ->default(1),
                    ])])->statePath('data');
    }

    public function qr()
    {
        $gen = new Generator();

        if ($this->data['color']) {
            $rgb = sscanf($this->data['color'], 'rgb(%d, %d, %d)');
            $gen->color($rgb[0], $rgb[1], $rgb[2], $this->data['color-alpha']);
        }

        if ($this->data['backgroundColor']) {
            $rgb = sscanf($this->data['backgroundColor'], 'rgb(%d, %d, %d)');
            $gen->backgroundColor($rgb[0], $rgb[1], $rgb[2], $this->data['backgroundColor-alpha']);
        }

        if ($this->data['gradient_from'] && $this->data['gradient_to']) {
            $rgb_from = sscanf($this->data['gradient_from'], 'rgb(%d, %d, %d)');
            $rgb_to = sscanf($this->data['gradient_to'], 'rgb(%d, %d, %d)');
            $gen->gradient($rgb_from[0], $rgb_from[1], $rgb_from[2], $rgb_to[0], $rgb_to[1], $rgb_to[2], $this->data['gradient_type']);
        }

        if ($this->data['eye_color_inner_0']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_0'], 'rgb(%d, %d, %d)');
            if ($this->data['eye_color_outer_0']) {
                $rgb_outer = sscanf($this->data['eye_color_outer_0'], 'rgb(%d, %d, %d)');
            } else {
                $rgb_outer = sscanf('rgb(0,0,0)', 'rgb(%d, %d, %d)');
            }
            $gen->eyeColor(0, $rgb_inner[0], $rgb_inner[1], $rgb_inner[2], $rgb_outer[0], $rgb_outer[1], $rgb_outer[2]);
        }

        if ($this->data['eye_color_inner_1']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_1'], 'rgb(%d, %d, %d)');
            if ($this->data['eye_color_outer_1']) {
                $rgb_outer = sscanf($this->data['eye_color_outer_1'], 'rgb(%d, %d, %d)');
            } else {
                $rgb_outer = sscanf('rgb(0,0,0)', 'rgb(%d, %d, %d)');
            }
            $gen->eyeColor(1, $rgb_inner[0], $rgb_inner[1], $rgb_inner[2], $rgb_outer[0], $rgb_outer[1], $rgb_outer[2]);
        }

        if ($this->data['eye_color_inner_2']) {
            $rgb_inner = sscanf($this->data['eye_color_inner_2'], 'rgb(%d, %d, %d)');
            if ($this->data['eye_color_outer_2']) {
                $rgb_outer = sscanf($this->data['eye_color_outer_2'], 'rgb(%d, %d, %d)');
            } else {
                $rgb_outer = sscanf('rgb(0,0,0)', 'rgb(%d, %d, %d)');
            }
            $gen->eyeColor(2, $rgb_inner[0], $rgb_inner[1], $rgb_inner[2], $rgb_outer[0], $rgb_outer[1], $rgb_outer[2]);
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

        return $gen->size($this->data['size'])->generate($this->link());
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
