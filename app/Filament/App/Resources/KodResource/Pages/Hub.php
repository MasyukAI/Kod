<?php

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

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
        $kod = $this->getRecord()->parent_id ? $this->getRecord()->sub : $this->getRecord()->kod;

        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$kod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->recordTitleAttribute('kod')
            ->heading(new HtmlString(Blade::render('<a href="'.config('app.url').'/@'.$this->getOwnerRecord()->kod.'">'.config('app.url').'/@'.$this->getOwnerRecord()->kod.'</a>')))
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
                    ->attachAnother(false)
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->modalHeading('Attach </>')
                    ->recordSelectSearchColumns(['kod', 'name'])
                    ->preloadRecordSelect()
                    ->recordSelect(function (Select $select) {
                        $hubIds = $this->record->hub()->pluck('sub_id');

                        return $select->placeholder(fn () => new HtmlString('Select </>'))
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                $hubIds = $this->record->hub()->pluck('sub_id');
                                $kods = Kod::where('parent_id', $this->record->id)
                                    ->where('is_active', true)
                                    ->when(! empty($search), function ($query) use ($search) {
                                        $query->whereAny(['kod', 'name'], 'like', '%'.$search.'%');
                                    })
                                    ->whereNotIn('id', $hubIds)
                                    ->get();

                                return $kods->mapWithKeys(function ($kod) {
                                    return [$kod->getKey() => $kod->name.' < '.$kod->sub.' >'];
                                })->toArray();
                            })
                            ->options(
                                $this->record->activeSubs->whereNotIn('id', $hubIds)->mapWithKeys(function ($item) {
                                    return [$item->id => $item->name.' < '.$item->sub.' > '];
                                })->toArray()
                            );
                    })
                    ->recordSelectOptionsQuery(function (Builder $query) {
                        $hubIds = $this->record->hub()->pluck('sub_id');
                        $query->where('parent_id', $this->record->id)
                            ->where('is_active', true)
                            ->whereNotIn('id', $hubIds);
                    }),
            ])
            ->defaultSort('sort', 'asc')
            ->paginated(false);
    }
}
