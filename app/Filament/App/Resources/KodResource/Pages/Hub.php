<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\KodResource\Pages;

use App\Enums\Icon;
use App\Filament\App\Resources\KodResource;
use App\Models\HubZone;
use App\Models\Kod;
use App\Notifications\Hub\LogoDeletedNotification;
use App\Notifications\Hub\LogoUploadedNotification;
use App\Notifications\Hub\SubAttachedNotification;
use App\Notifications\Hub\SubDetachedNotification;
use App\Services\ActionTypeParser;
use App\Services\DirectoryBuilder;
use Exception;
use Filament\Actions\StaticAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Override;

/**
 * @property Kod $record
 */
final class Hub extends ManageRelatedRecords implements HasForms
{
    use InteractsWithForms;

    public array $headerData = [];

    public array $footerData = [];

    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

    protected $hubIds;

    #[Override]
    public static function getNavigationIcon(): string
    {
        return Icon::HUB->value;
    }

    #[Override]
    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return $parameters['record']->parent_id === null;
    }

    #[Override]
    public static function getNavigationLabel(): string
    {
        return 'Hub';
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

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $hubZone = HubZone::where('kod_id', $this->record->id)->first();

        $this->headerForm->fill($hubZone?->toArray());

        $this->footerForm->fill($hubZone?->toArray());
    }

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function headerForm(Form $form): Form
    {
        return $form
            ->schema([
                TiptapEditor::make('header')
                    ->directory((new DirectoryBuilder($this->record, 'header'))())
                    ->saveUploadedFileUsing(function ($file) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = str($this->record->fullKod)
                            ->replace('/', '-')
                            ->append('-', now()->format('Ymd-His'))
                            ->append('.', $extension)
                            ->toString();

                        return $file->storeAs(
                            (new DirectoryBuilder($this->record, 'header'))(),
                            $filename,
                            config('filament-tiptap-editor.disk', 'public')
                        );
                    }),
            ])
            ->statePath('headerData')
            ->model(HubZone::class);
    }

    public function footerForm(Form $form): Form
    {
        return $form
            ->schema([
                TiptapEditor::make('footer')
                    ->directory((new DirectoryBuilder($this->record, 'footer'))())
                    ->saveUploadedFileUsing(function ($file) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = str($this->record->fullKod)
                            ->replace('/', '-')
                            ->append('-', now()->format('Ymd-His'))
                            ->append('.', $extension)
                            ->toString();

                        return $file->storeAs(
                            (new DirectoryBuilder($this->record, 'footer'))(),
                            $filename,
                            config('filament-tiptap-editor.disk', 'public')
                        );
                    }),
            ])
            ->statePath('footerData')
            ->model(HubZone::class);
    }

    public function saveHeader(): void
    {
        HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            $this->headerForm->getState()
        );

        Notification::make()
            ->title('Hub Header Saved successfully')
            ->success()
            ->send();
    }

    public function saveFooter(): void
    {
        HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            $this->footerForm->getState()
        );

        Notification::make()
            ->title('Hub Footer Saved successfully')
            ->success()
            ->send();
    }

    public function table(Table $table): Table
    {
        $error = new HtmlString('<br /><a href="/kods/'.$this->record->id.'/actions"><span class="text-red-500">Activate an action to enable this Hub</span></a>');

        return $table
            ->description(new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">This is the Hub\'s link for <x-gmdi-chevron-left-r class="w-4 h-4" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-4 h-4" /></span>
                {!! !$record->is_active ? $error : "" !!}', ['record' => $this->record, 'error' => $error])))
            ->recordClasses('hub')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Disable reordering' : 'Enable reordering'),
            )
            ->reorderable(function (): string {
                $this->forgetCache();

                return 'sort';
            })
            ->recordTitleAttribute('kod')
            ->heading(new HtmlString(Blade::render('<a class="hub-preview-link" target="_blank" href="'.config('app.url').'/@'.$this->record->fullKod.'">'.config('app.url').'/@'.$this->record->fullKod.'</a>')))
            ->emptyStateHeading('')
            ->emptyStateIcon('untitledui-code-snippet-02')
            ->emptyStateDescription(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach a </span><x-untitledui-code-snippet-02 class="w-4 h-4" />
                <span class="ml-1 align-middle">to get started</span></span>')))
            ->columns([
                ViewColumn::make('subs')
                    ->label('')
                    ->view('filament.app.pages.hub.subs'),
            ])
            ->modifyQueryUsing(function (Builder $query): void {
                $query->with('action');
            })
            ->actions([
                Action::make('Up')
                    ->extraAttributes(['id' => 'up-order'])
                    ->hidden(fn ($record) => $record->pivot->isFirstInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-up-arrow')
                    ->after(fn () => $this->forgetCache())
                    ->action(fn ($record) => $record->pivot->moveOrderUp()),
                Action::make('Down')
                    ->extraAttributes(['id' => 'down-order'])
                    ->hidden(fn ($record) => $record->pivot->isLastInOrder())
                    ->hiddenLabel()
                    ->icon('bxs-down-arrow')
                    ->after(fn () => $this->forgetCache())
                    ->action(fn ($record) => $record->pivot->moveOrderDown()),
                DetachAction::make()
                    ->extraAttributes(['id' => 'detach-action'])
                    ->modalHeading(fn ($record): string => 'Detach '.$record->name)
                    ->after(fn () => $this->forgetCache())
                    ->successNotification(fn ($record) => (new SubDetachedNotification($record, $this->record))())
                    ->modalDescription('Are you sure you want to detach this Sub?'),
            ])
            ->headerActions([
                Action::make('upload-logo-light')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->form($this->uploadLogo('light'))
                    ->modalSubmitAction(function (StaticAction $action, $livewire): void {
                        $action->label('Save');
                    })
                    ->after(fn () => Cache::put('hl-'.$this->record->id, now()->timestamp, now()->addDays(7)))
                    ->label('Upload Logo Light'),
                Action::make('upload-logo-dark')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->form($this->uploadLogo('dark'))
                    ->modalSubmitAction(function (StaticAction $action, $livewire): void {
                        $action->label('Save');
                    })
                    ->after(fn () => Cache::put('hl-'.$this->record->id, now()->timestamp, now()->addDays(7)))
                    ->label('Upload Logo Dark'),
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
                    ->successNotification(fn ($record) => (new SubAttachedNotification($record, $this->record))())
                    ->recordSelect(function (Select $select): Select {
                        $this->hubIds = $this->record->hub()->pluck('sub_id');

                        return $select->placeholder(fn (): HtmlString => new HtmlString('Select </>'))
                            ->searchable()
                            ->allowHtml()
                            ->getSearchResultsUsing(function (string $search) {
                                $subs = Kod::where('parent_id', $this->record->id)
                                    ->where('is_active', true)
                                    ->when($search !== '' && $search !== '0', function ($query) use ($search): void {
                                        $query->whereAny(['kod', 'name'], 'like', '%'.$search.'%');
                                    })
                                    ->whereNotIn('id', $this->hubIds)
                                    ->get();

                                return $subs->mapWithKeys(fn ($sub) => [$sub->getKey() => self::getCleanOptionString($sub)])->toArray();
                            })
                            ->options(fn () => collect(
                                $this->record->subs()->where('kods.is_active', true)
                                    ->with('preset')
                                    ->whereNotIn('id', $this->hubIds)
                                    ->with('action')
                                    ->get()
                            )->mapWithKeys(fn ($sub) => [$sub->getKey() => self::getCleanOptionString($sub)])->toArray());
                    }),
            ])
            ->defaultSort('sort', 'asc')
            ->paginated(false);
    }

    public function forgetCache(): void
    {
        $hub = 'h_'.$this->record->country.'$'.$this->record->kod;

        Cache::forget($hub);

        if (auth()->check()) {
            Cache::forget($hub.'$'.auth()->id());
        }
    }

    public function uploadLogo(string $mode): array
    {
        return [
            SpatieMediaLibraryFileUpload::make('logo')
                ->model($this->record)
                ->collection('hub-logos-'.$mode)
                ->disk(app()->isProduction() ? 's3' : 'public')
                ->visibility('public')
                ->customProperties(fn (): array => ['country' => $this->record->country])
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
                ->after(fn () => (new LogoUploadedNotification($this->record))())
                ->getUploadedFileNameForStorageUsing(
                    fn (TemporaryUploadedFile $file): string => (string) $this->record->kod
                ),
        ];
    }

    public function delete(string $mode): void
    {
        $this->authorize('deleteHubLogo', $this->record);

        try {
            $media = $this->record->getFirstMedia('hub-logos-'.$mode);
            if ($media) {
                $this->record->deleteMedia($media);
            }

            $this->record->refresh();

            (new LogoDeletedNotification($this->record))();

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
            // Optionally rethrow or handle further
        }
    }

    protected function getForms(): array
    {
        return [
            'headerForm',
            'footerForm',
        ];
    }
}
