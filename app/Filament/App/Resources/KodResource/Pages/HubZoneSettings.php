<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\HubZone;
use App\Models\Kod;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Enums\IconPosition;
use Illuminate\Support\Facades\Cache;
use Override;

/**
 * @property Kod $record
 */
final class HubZoneSettings extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hubZone';

    #[Override]
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-squares-2x2';
    }

    #[Override]
    public static function getNavigationLabel(): string
    {
        return 'Hub Zones';
    }

    #[Override]
    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    #[\Override]
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Hub Zone Settings')
                    ->tabs([
                        Tabs\Tab::make('Content')
                            ->icon('heroicon-o-document-text')
                            ->iconPosition(IconPosition::After)
                            ->schema([
                                Section::make('Header')
                                    ->schema([
                                        Checkbox::make('show_header')
                                            ->label('Show Header')
                                            ->default(true),

                                        RichEditor::make('header')
                                            ->label('Header Content')
                                            ->toolbarButtons([
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'h2',
                                                'h3',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'underline',
                                                'undo',
                                            ])
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsDirectory('hub-zones/headers'),
                                    ]),

                                Section::make('Footer')
                                    ->schema([
                                        Checkbox::make('show_footer')
                                            ->label('Show Footer')
                                            ->default(true),

                                        RichEditor::make('footer')
                                            ->label('Footer Content')
                                            ->toolbarButtons([
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'h2',
                                                'h3',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'underline',
                                                'undo',
                                            ])
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsDirectory('hub-zones/footers'),
                                    ]),
                            ]),

                        Tabs\Tab::make('Styles')
                            ->icon('heroicon-o-paint-brush')
                            ->iconPosition(IconPosition::After)
                            ->schema([
                                Section::make('Custom CSS')
                                    ->description('Enter custom CSS styles for your hub. These will be applied to the entire hub page.')
                                    ->schema([
                                        Textarea::make('styles.backgroundColor')
                                            ->label('Background Color')
                                            ->placeholder('#ffffff or rgba(255, 255, 255, 1)')
                                            ->helperText('Enter a valid CSS color value'),

                                        Textarea::make('styles.fontFamily')
                                            ->label('Font Family')
                                            ->placeholder('Arial, sans-serif')
                                            ->helperText('Enter a valid CSS font-family value'),

                                        Textarea::make('styles.color')
                                            ->label('Text Color')
                                            ->placeholder('#000000 or rgba(0, 0, 0, 1)')
                                            ->helperText('Enter a valid CSS color value'),

                                        Textarea::make('styles.customCss')
                                            ->label('Additional CSS')
                                            ->placeholder('Enter any additional CSS here')
                                            ->helperText('This will be added as inline styles to the hub container')
                                            ->rows(10),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    //    public function getRecord(): HubZone
    //    {
    //        return $this->record->hubZone ?? new HubZone(['kod_id' => $this->record->id]);
    //    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Process the styles to ensure they're in the correct format
        if (isset($data['styles']['customCss']) && ! empty($data['styles']['customCss'])) {
            $customCss = $data['styles']['customCss'];
            unset($data['styles']['customCss']);

            // Parse the custom CSS and add it to the styles array
            preg_match_all('/([^:]+):([^;]+);/', (string) $customCss, $matches, PREG_SET_ORDER);

            foreach ($matches as $match) {
                $property = mb_trim($match[1]);
                $value = mb_trim($match[2]);

                // Convert kebab-case to camelCase for JSON storage
                $property = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $property))));

                $data['styles'][$property] = $value;
            }
        }

        // Save or update the HubZone record
        HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            $data
        );

        // Clear the cache for this kod
        $this->forgetCache();

        $this->notify('success', 'Hub zone settings saved successfully.');
    }

    #[Override]
    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function forgetCache(): void
    {
        $hub = 'h_'.$this->record->country.'$'.$this->record->kod;

        Cache::forget($hub);

        if (auth()->check()) {
            Cache::forget($hub.'$'.auth()->id());
        }
    }
}
