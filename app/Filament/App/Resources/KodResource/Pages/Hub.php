<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Filament\App\Resources\KodResource;
use App\Models\Kod;
use App\Services\ActionTypeParser;
use Exception;
use Filament\Actions\StaticAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

final class Hub extends ManageRelatedRecords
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

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function table(Table $table): Table
    {
        $error = new HtmlString('<br /><a href="/kods/'.$this->getRecord()->id.'/actions"><span class="text-red-500">Activate an action to enable this Hub</span></a>');

        return $table
            ->description(new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">This is the Hub\'s link for <x-gmdi-chevron-left-r class="w-4 h-4" /><span class="align-middle">'.$this->getRecord()->fullKod.'</span><x-gmdi-chevron-right-r class="w-4 h-4" /></span>
                {!! !$record->is_active ? $error : "" !!}', ['record' => $this->getRecord(), 'error' => $error])))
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
                    ->successNotification(fn ($record) =>
                        Notification::make()
                            ->success()
                            ->icon('untitledui-code-snippet')
                            ->title('Sub detached from hub')
                            ->body($record->name.' sub has been detached from @'.$this->record->fullKod.' successfully.'),
                    )
                    ->modalDescription('Are you sure you want to detach this Sub?'),
            ])
            ->headerActions([
                Action::make('upload-logo')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->form($this->uploadLogo())
                    ->modalSubmitAction(function (StaticAction $action, $livewire) {
                        $action->label('Save');
                    })
                    ->after(fn () => Cache::put('hl-'.$this->getRecord()->id, now()->timestamp, now()->addDays(7)))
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
                    ->successNotification(fn($record) =>
                        Notification::make()
                            ->success()
                            ->icon('untitledui-code-snippet')
                            ->title('Sub attached to hub')
                            ->body($record->name.' has been attached to @'.$this->record->fullKod.' successfully.'),
                    )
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
                                    $this->record->subs()->where('kods.is_active', true)
                                        ->whereNotIn('id', $this->hubIds)
                                        ->with('action')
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
            SpatieMediaLibraryFileUpload::make('logo')
                ->model($this->getRecord())
                ->collection('hub-logos')
                ->disk('spaces')
                ->visibility('public')
                ->customProperties(function () {
                    return ['country' => $this->getRecord()->country];
                })
                ->image()
                ->imageEditor()
                ->required()
                ->maxSize(200)
                ->imageEditorAspectRatios([
                    null,
                    '1:1',
                    '2:1',
                    '3:1',
                ])
                ->helperText(new HtmlString(
                    'Upload a logo image with these specifications:<br>
                - <strong>Maximum Size:</strong> 200KB<br>
                - <strong>Dimensions:</strong> Minimum height 50px, maximum height 150px, minimum width 100px, maximum width 300px<br>
                - Use the editor to <strong>edit/crop</strong> before submitting.'
                ))
                ->getUploadedFileNameForStorageUsing(
                    fn (TemporaryUploadedFile $file): string => (string) $this->getRecord()->kod
                ),
        ];
    }

    public static function getCleanOptionString($sub): string
    {
        if ($sub->preset_id) {
            $image = $sub->preset->sub;
        } else {
            $classWithNamespace = (new ActionTypeParser($sub->action->type->action))();
            $image = $classWithNamespace::logo($sub);
        }

        return
            view('filament.components.select-hub-result')
                ->with('name', $sub->name)
                ->with('sub', $sub->fullKod)
                ->with('image', $image)
                ->render();

    }

    public function delete(): void
    {
        $this->authorize('deleteHubLogo', $this->record);

        try {
            $media = $this->record->getFirstMedia('hub-logos');
            if ($media) {
                $this->record->deleteMedia($media);
            }

            // Refresh the record after media deletion (optional)
            $this->record->refresh();

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
            // Optionally rethrow or handle further
        }
    }
}
