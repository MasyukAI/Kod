<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Hub extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

    protected static ?string $navigationIcon = 'phosphor-at-bold';

    public array $data = [];

    public bool $theme;

    protected $hubIds;

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public static function getNavigationLabel(): string
    {
        return 'Hub';
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $this->theme = $this->record->theme === null;
    }

    public function updatedTheme($value)
    {
        $this->record->update(['theme' => $value ? null : 'light']);
    }

    public function delete()
    {
        if ($this->record->country) {
            $logo = 'logo/'.$this->record->country.'/'.Str::lower(Str::substr($this->record->kod, 0, 1)).'/'.$this->record->kod;
        } else {
            $logo = 'logo/'.Str::lower(Str::substr($this->record->kod, 0, 1)).'/'.$this->record->kod;
        }

        Storage::disk('spaces')->delete($logo);
    }

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function table(Table $table): Table
    {
        return $table
            ->description(new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">This is the Hub\'s link for <x-gmdi-chevron-left-r class="w-4 h-4" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-4 h-4" /></span>')))
            ->recordClasses('hub')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering) => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            )
            ->reorderable(function () {
                $this->forgetCache();

                return 'sort';
            })
            ->recordTitleAttribute('kod')
            ->heading(new HtmlString(Blade::render('<a class="hub-preview-link" target="_blank" href="'.config('app.url').'/@'.$this->getOwnerRecord()->fullKod.'">'.config('app.url').'/@'.$this->getOwnerRecord()->fullKod.'</a>')))
            ->emptyStateHeading('')
            ->emptyStateIcon('untitledui-code-snippet-02')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach a </span><x-untitledui-code-snippet-02 class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->columns([
                ViewColumn::make('subs')
                    ->label('')
                    ->view('filament.app.pages.hub.subs'),
            ])
            ->actions([
                Action::make('Up')
                    ->hidden(fn ($record) => $record->pivot->isFirstInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-up-arrow')
                    ->after(fn () => $this->forgetCache())
                    ->action(fn ($record) => $record->pivot->moveOrderUp()),
                Action::make('Down')
                    ->hidden(fn ($record) => $record->pivot->isLastInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-down-arrow')
                    ->after(fn () => $this->forgetCache())
                    ->action(fn ($record) => $record->pivot->moveOrderDown()),
                DetachAction::make()
                    ->modalHeading(fn ($record) => 'Detach '.$record->name)
                    ->after(fn () => $this->forgetCache())
                    ->modalDescription('Are you sure you want to detach this Sub?'),
            ])
            ->headerActions([
                Action::make('upload-logo')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->form($this->uploadLogo())
                    ->label('Upload Logo'),
                AttachAction::make()
                    ->color('primary')
                    ->extraModalWindowAttributes([
                        'class' => 'attach-sub',
                    ])
                    ->after(fn () => $this->forgetCache())
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->modalHeading('Attach </>')
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns(['kod', 'name'])
                    ->recordSelect(function (Select $select) {
                        $this->hubIds = $this->record->hub()->pluck('sub_id');

                        return $select->placeholder(fn () => new HtmlString('Select </>'))
                            ->searchable()
                            ->allowHtml()
                            ->getSearchResultsUsing(function (string $search) {
                                $subs = Kod::where('parent_id', $this->record->id)
                                    ->where('is_active', true)
                                    ->when(! empty($search), function ($query) use ($search) {
                                        $query->whereAny(['kod', 'name'], 'like', '%'.$search.'%');
                                    })
                                    ->whereNotIn('id', $this->hubIds)
                                    ->get();

                                return $subs->mapWithKeys(function ($sub) {
                                    return [$sub->getKey() => static::getCleanOptionString($sub)];
                                })->toArray();
                            })
                            ->options(function () {
                                return collect(
                                    $this->record->subs()->where('is_active', true)
                                        ->whereNotIn('id', $this->hubIds)
                                        ->get()
                                )->mapWithKeys(function ($sub) {
                                    return [$sub->getKey() => static::getCleanOptionString($sub)];
                                })->toArray();
                            });
                    }),
            ])
            ->defaultSort('sort', 'asc')
            ->paginated(false);
    }

    public function forgetCache(): void
    {
        $key = 'h_'.$this->getRecord()->country.'$'.$this->getRecord()->kod;
        Cache::forget($key);
    }

    public function uploadLogo()
    {
        return [
            FileUpload::make('logo')
                ->disk('spaces')
                ->visibility('public')
                ->directory(function () {
                    $country = $this->getRecord()->country;

                    if ($country) {
                        return 'logo/'.$country.'/'.Str::lower(Str::substr($this->getRecord()->kod, 0, 1));
                    }

                    return 'logo/'.Str::lower(Str::substr($this->getRecord()->kod, 0, 1));
                })
                ->image()
                ->imageEditor()
                ->required()
                ->maxSize(200)
                ->imageEditorAspectRatios([
                    null,
                    '3:1',
                ])
                ->helperText(new HtmlString(
                    'Upload a logo image with these specifications:<br>
                - <strong>Maximum Size:</strong> 200KB<br>
                - <strong>Dimensions:</strong> Minimum height 50px, maximum height 150px, minimum width 100px, maximum width 300px<br>
                - Use the editor to <strong>edit/crop</strong> before submitting.'
                ))
                ->afterStateUpdated(function () {
                    Cache::put('hl-'.$this->getRecord()->id, now()->timestamp, now()->addDays(7));
                })
                ->getUploadedFileNameForStorageUsing(
                    fn (TemporaryUploadedFile $file): string => (string) $this->getRecord()->kod
                ),
        ];
    }

    public static function getCleanOptionString($sub): string
    {
        $image = Str::of($sub->name)->replace(' ', '')->lower();

        if ($sub->action->type->key === 'url') {
            $webName = static::extractWebName($sub->action->type->protocol.$sub->action->value);
            $image = $webName ? $webName : $image;
        }

        return
            view('filament.components.select-hub-result')
                ->with('name', $sub->name)
                ->with('sub', $sub->fullKod)
                ->with('image', $image)
                ->render();

    }

    private static function extractWebName($url)
    {
        // Parse the URL to get the components
        $parsedUrl = parse_url($url);

        // Check if a scheme (protocol) is present
        if (isset($parsedUrl['scheme'])) {
            $scheme = $parsedUrl['scheme'];

            // Handle http and https protocols
            if ($scheme === 'http' || $scheme === 'https') {
                $host = $parsedUrl['host']; // Extract the host part (e.g., www.maxxima.my)

                // Remove "www." if present and extract the domain
                $hostParts = explode('.', preg_replace('/^www\./', '', $host));

                return $hostParts[0]; // Return the main domain name (e.g., maxxima)
            } else {
                // For other protocols, return the part before the ":" symbol
                return $scheme;
            }
        }

        return null; // Return null if no scheme is present
    }
}
