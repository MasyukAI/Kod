<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Hub extends ManageRelatedRecords
{
    //    use InteractsWithForms;
    //    use WithFileUploads;

    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

    protected static ?string $navigationIcon = 'phosphor-at-bold';

    public array $data = [];

    protected $hubIds;

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    public static function getNavigationLabel(): string
    {
        return 'Hub';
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
                ViewColumn::make('subs')->view('filament.app.pages.hub.subs'),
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
                CreateAction::make()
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

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                FileUpload::make('logo')
                    ->disk('spaces')
                    ->directory(function () {
                        $fullKod = $this->getRecord()->fullKod ?? 'default'; // Fallback if fullKod is null
                        $firstLetter = Str::lower(Str::substr($fullKod, 0, 1));

                        // Ensure the first character is a letter. If not, default to 'misc' or any other fallback
                        if (! ctype_alpha($firstLetter)) {
                            $firstLetter = 'misc';
                        }

                        return $firstLetter;
                    })
                    ->image()
                    ->imageEditor()
                    ->panelLayout('integrated')
                    ->imagePreviewHeight('250')
                    ->panelAspectRatio('2:1')
                    ->imageResizeMode('force')
                    ->required()
                    ->maxSize(200)
                    ->imageEditorAspectRatios([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->imageEditorViewportWidth('300')
                    ->imageEditorViewportHeight('100')
                    ->getUploadedFileNameForStorageUsing(function (UploadedFile $file): string {
                        $fullKod = $this->getRecord()->fullKod ?? 'default'; // Fallback if fullKod is null
                        $extension = $file->getClientOriginalExtension();
                        $sanitizedFullKod = Str::slug($fullKod, '-'); // Sanitize the fullKod to ensure it's filesystem-friendly

                        return "{$sanitizedFullKod}.{$extension}";
                    }),
            ])
//            ->statePath('data')
            ->model(Kod::class);
    }

    public function create(): void
    {
        dd($this->form->getState());
    }
}
