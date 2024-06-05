<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QrCodeResource\Pages;
use App\Infolists\Components\QrCodeEntry;
use App\Models\Code;
use App\Models\QrCode;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component as Livewire;

class QrCodeResource extends Resource
{
    protected static ?string $model = QrCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('generate_qr')
                    ->label('')
                    ->live()
                    ->content(fn (Livewire $livewire, Model $record) => static::generate_qr($livewire, $record)),
                Section::make()
                    ->id('main-card')
                    ->columns([
                        'default' => '1',
                        'lg' => '2',
                    ])
                    ->schema([
                        TextInput::make('name')
                            ->live(),
                        Select::make('code_id')
                            ->label('Code')
                            ->options(function ($state) {
                                if ($state) {

                                    $code = Code::find($state)->first();

                                    return [$code->id => $code->code];
                                }

                                return Code::whereDoesntHave('qrCode')->pluck('code', 'id');
                            })
//                            ->disabled(fn ($state) => (bool) $state)
                            ->live(),
                        Select::make('type')
                            ->hidden(function (Get $get) {
                                return $get('code_id');
                            })
                            ->options([
                                'url' => 'URL',
                            ])
                            ->live(),
                        TextInput::make('value')
                            ->hidden(function (Get $get) {
                                return $get('code_id');
                            })
                            ->live(onBlur: true),

                        ColorPicker::make('color')
                            ->live()
                            ->rgb()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state) {
                                    $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                    //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                    $set('color', "$rgb[0], $rgb[1], $rgb[2]");
                                }
                            }),

                        ColorPicker::make('background_color')
                            ->live()
                            ->rgb()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state) {
                                    $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                    //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                    $set('background_color', "$rgb[0], $rgb[1], $rgb[2]");
                                }
                            }),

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
                                ColorPicker::make('gradient_form')
                                    ->label('Gradient Form')
                                    ->live()
                                    ->rgb()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if ($state) {
                                            $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                            //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                            $set('gradient_form', "$rgb[0], $rgb[1], $rgb[2]");
                                        }
                                    }),

                                ColorPicker::make('gradient_to')
                                    ->live()
                                    ->rgb()
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        if ($state) {
                                            $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                            //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                            $set('gradient_to', "$rgb[0], $rgb[1], $rgb[2]");
                                        }
                                    }),

                                Select::make('gradient_type')
                                    ->live()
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
                            ColorPicker::make('eye_color_inner')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if ($state) {
                                        $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                        //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                        $set('eye_color_inner', "$rgb[0], $rgb[1], $rgb[2]");
                                    }
                                }),

                            ColorPicker::make('eye_color_outer')
                                ->live()
                                ->rgb()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if ($state) {
                                        $rgb = sscanf($state, 'rgb(%d, %d, %d)');
                                        //                                    $state = "$rgb[0], $rgb[1], $rgb[2]";
                                        $set('eye_color_outer', "$rgb[0], $rgb[1], $rgb[2]");
                                    }
                                }),

                            Select::make('eye_style')
                                ->live()
                                ->options([
                                    'square' => __('Square'),
                                    'circle' => __('Circle'),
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
                            ->visible(fn (\Filament\Forms\Get $get) => $get('is_eye_color')),

                        Select::make('margin')
                            ->live()
                            ->options([
                                '0' => '0',
                                '1' => '1',
                                '3' => '3',
                                '7' => '7',
                                '9' => '9',
                            ]),

                        Select::make('style')
                            ->live()
                            ->options([
                                'square' => __('Square'),
                                'round' => __('Round'),
                                'dot' => __('Dot'),
                            ]),
                    ])]);
    }

    public static function generate_qr($component, $record)
    {
        $gen = new \SimpleSoftwareIO\QrCode\Generator;

        //        $attr = collect($component->data)->only([
        //            'size', 'color', 'bg', 'gradient', 'eye', 'eye_color', 'style', 'margin', 'error_correction', 'encoding', 'merge', 'merge_string',
        //        ])->reject(function ($value) {
        //            return $value === null;
        //        });
        //
        //        foreach ($attr as $key => $value) {
        //            $methodName = $key;
        //            if (method_exists($gen, $methodName)) {
        //                $gen = $gen->$methodName($value);
        //            }
        //        }

        //dd();

        return $gen->generate(config('app.url').'/'.$record->code?->code);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code_id'),
                TextColumn::make('data'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                QrCodeEntry::make('data')->label(''),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQrCodes::route('/'),
            'create' => Pages\CreateQrCode::route('/create'),
            //'view' => Pages\ViewQrCode::route('/{record}'),
            'edit' => Pages\EditQrCode::route('/{record}/edit'),
        ];
    }
}
