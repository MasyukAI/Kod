<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QrCodeResource\Pages;
use App\Filament\Resources\QrCodeResource\RelationManagers;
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
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Component as LiveWire;
use SimpleSoftwareIO\QrCode\Generator;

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
                    ->content(fn (Livewire $livewire) => static::generate_qr($livewire)),
                Section::make()
                    ->id('main-card')
                    ->columns([
                        'default' => '1',
                        'lg' => '2',
                    ])
                    ->schema([
                        Select::make('codes')
                            ->options(
                                Code::all()->pluck('code', 'id')
                            )
                            ->live(),
                        Select::make('type')
                            ->options([
                                'url' => 'URL'
                            ])
                            ->live(),
                        TextInput::make('url')->live(onBlur: true),

                        ColorPicker::make('color')
                            ->live()
                            ->rgb(),

                        ColorPicker::make('back_color')
                            ->live()
                            ->rgb(),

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
                                'square' => __('square'),
                                'round' => __('round'),
                                'dot' => __('dot'),
                            ]),

                        Toggle::make('hasGradient')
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
                                    ->live()
                                    ->rgb(),

                                ColorPicker::make('gradient_to')
                                    ->live()
                                    ->rgb(),

                                Select::make('gradient_type')
                                    ->live()
                                    ->options([
                                        'vertical' => __('vertical'),
                                        'horizontal' => __('horizontal'),
                                        'diagonal' => __('diagonal'),
                                        'inverse_diagonal' => __('inverse_diagonal'),
                                        'radial' => __('radial'),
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
                            ->visible(fn(\Filament\Forms\Get $get) => $get('hasGradient')),

                        Toggle::make('hasEyeColor')
                            ->live()
                            ->inline()
                            ->columnSpan([
                                'sm' => 1,
                                'lg' => 2,
                            ]),

                        Grid::make()->schema([
                            ColorPicker::make('eye_color_inner')
                                ->live()
                                ->rgb(),

                            ColorPicker::make('eye_color_outer')
                                ->live()
                                ->rgb(),

                            Select::make('eye_style')
                                ->live()
                                ->options([
                                    'square' => __('square'),
                                    'circle' => __('circle'),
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
                            ->visible(fn(\Filament\Forms\Get $get) => $get('hasEyeColor')),
            ])]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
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

    public static function generate_qr($component)
    {
        $gen = new \SimpleSoftwareIO\QrCode\Generator;

        $attr = collect($component->data)->only([
            'size', 'color', 'bg', 'gradient', 'eye', 'eye_color', 'style', 'margin', 'error_correction', 'encoding', 'merge', 'merge_string'
        ])->reject(function ($value) {
                return $value === null;
            });

        foreach ($attr as $key => $value) {
            $methodName = $key;
            if (method_exists($gen, $methodName)) {
                $gen = $gen->$methodName($value);
            }
        }

        return $gen->generate('SOMETHING');
    }
}
