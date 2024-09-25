<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Hub extends ManageRelatedRecords
{
    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

    protected static ?string $navigationIcon = 'phosphor-at-bold';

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
        $kod = $this->getRecord()->fullKod;

        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$kod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->recordTitleAttribute('kod')
            ->heading(new HtmlString(Blade::render('<a class="hub-preview-link" target="_blank" href="'.config('app.url').'/@'.$this->getOwnerRecord()->fullKod.'">'.config('app.url').'/@'.$this->getOwnerRecord()->fullKod.'</a>')))
            ->emptyStateHeading('')
            ->emptyStateIcon('untitledui-code-snippet-02')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach a </span><x-untitledui-code-snippet-02 class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->columns([
                Stack::make([
                    TextColumn::make('name')
                        ->searchable()
                        ->formatStateUsing(fn ($state) => new HtmlString('<span class="kod-value-style">'.$state.'</span>')),
                    TextColumn::make('sub')
                        ->searchable()
                        ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><x-untitledui-code-snippet-02 class="ml-2.5 w-5 h-5" /><span class="ml-1 align-middle">Subs</span></span>')))
                        ->formatStateUsing(fn ($state): HtmlString => new HtmlString(
                            Blade::render('
                                            <span class="kod-style inline-flex items-center">
                                                <x-gmdi-chevron-left-r class="w-8 h-8" />
                                                <span class="align-middle">{{ $state }}</span>
                                                <x-gmdi-chevron-right-r class="w-8 h-8" />
                                            </span>', ['state' => $state]
                            ))
                        ),
                ]),

            ])
            ->actions([
                Action::make('Up')
                    ->hidden(fn ($record) => $record->pivot->isFirstInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-up-arrow')
                    ->action(fn ($record) => $record->pivot->moveOrderUp()),
                Action::make('Down')
                    ->hidden(fn ($record) => $record->pivot->isLastInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-down-arrow')
                    ->action(fn ($record) => $record->pivot->moveOrderDown()),
                DetachAction::make()
                    ->modalDescription('Are you sure you want to detach this record?'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->color('primary')
                    ->extraModalWindowAttributes([
                        'class' => 'attach-sub',
                    ])
//                    ->attachAnother(false)
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->modalHeading('Attach </>')
                    ->recordSelectSearchColumns(['kod', 'name'])
                    ->preloadRecordSelect()
                    ->recordSelect(function (Select $select) {
                        $hubIds = $this->record->hub()->pluck('sub_id');

                        return $select->placeholder(fn () => new HtmlString('Select </>'))
                            ->searchable()
                            ->allowHtml()
//                            ->multiple()
                            ->getSearchResultsUsing(function (string $search) {
                                $hubIds = $this->record->hub()->pluck('sub_id');
                                $subs = Kod::where('parent_id', $this->record->id)
                                    ->where('is_active', true)
                                    ->when(! empty($search), function ($query) use ($search) {
                                        $query->whereAny(['kod', 'name'], 'like', '%'.$search.'%');
                                    })
                                    ->whereNotIn('id', $hubIds)
                                    ->get();

                                return $subs->mapWithKeys(function ($sub) {
                                    return [$sub->getKey() => static::getCleanOptionString($sub)];
                                })->toArray();
                            })
                            ->options(
                                $this->record->activeSubs->whereNotIn('id', $hubIds)->mapWithKeys(function ($sub) {
                                    return [$sub->getKey() => static::getCleanOptionString($sub)];
                                })->toArray()
                            );
                    }),
                //                    ->recordSelectOptionsQuery(function (Builder $query, string $search) {
                //                        $hubIds = $this->record->hub()->pluck('sub_id');
                //                        $query->where('parent_id', $this->record->id)
                //                            ->where('is_active', true)
                //                            ->where('kod', 'like', "{$search}%")
                //                            ->whereNotIn('id', $hubIds);
                //                    }),
            ])
            ->defaultSort('sort', 'asc')
            ->paginated(false);
    }

    public static function getCleanOptionString($sub): string
    {
        $image = Str::of($sub->name)->replace(' ', '')->lower();

        if ($sub->action()->type->key === 'url') {
            $webName = static::extractWebName($sub->action()->type->protocol.$sub->action()->value);
            $image = $webName ? $webName : $image;
        }

        return
            view('filament.components.select-hub-result')
                ->with('name', $sub->name)
                ->with('sub', $sub->fullSub)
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
