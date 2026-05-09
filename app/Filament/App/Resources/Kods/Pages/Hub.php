<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods\Pages;

use App\Enums\Icon;
use App\Filament\App\Resources\Kods\KodResource;
use App\Models\HubZone;
use App\Models\Kod;
use App\Notifications\Hub\LogoDeletedNotification;
use App\Notifications\Hub\LogoUploadedNotification;
use App\Notifications\Hub\SubAttachedNotification;
use App\Notifications\Hub\SubDetachedNotification;
use App\Notifications\Hub\SubsAttachedNotification;
use App\Services\ActionTypeParser;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use FilamentTiptapEditor\Enums\TiptapOutput;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Override;

/**
 * @property Kod $record
 * @property Schema $headerForm
 * @property Schema $footerForm
 * @property Collection $hubIds
 * @property int $unattachedCount
 */
final class Hub extends ManageRelatedRecords implements HasForms
{
    use InteractsWithForms;

    public ?array $headerData = [];

    public ?array $footerData = [];

    public ?HubZone $hubZone = null;

    public bool $avatarLogoEnabled = false;

    public bool $headerEnabled = false;

    public bool $footerEnabled = false;

    protected static string $resource = KodResource::class;

    protected static string $relationship = 'hub';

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
            $classWithNamespace = new ActionTypeParser($sub->action->type->action)();
            $image = $classWithNamespace::logo($sub);
        }

        return view('filament.components.select-hub-result')
            ->with('name', $sub->name)
            ->with('sub', $sub->fullKod)
            ->with('image', $image)
            ->render();
    }

    #[Override]
    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Load the HubZone and initialize form data
        $this->hubZone = HubZone::where('kod_id', $record)->first();
        $this->initializeForms();
        $this->avatarLogoEnabled = $this->hubZone->is_avatar ?? false;
        $this->headerEnabled = $this->hubZone->show_header ?? false;
        $this->footerEnabled = $this->hubZone->show_footer ?? false;
    }

    #[Override]
    public function getTitle(): Htmlable
    {
        return new HtmlString(Blade::render('<span class="kod-value-style inline-flex items-center">
            <x-gmdi-chevron-left-r class="w-10 h-10" /><span class="align-middle">'.$this->record->fullKod.'</span><x-gmdi-chevron-right-r class="w-10 h-10" />
            <span class="mr-2 hidden sm:block align-middle">Hub</span></span>'));
    }

    public function headerForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('header')
                    ->label('')
                    ->fileAttachmentsDirectory("kods/{$this->record->id}/hub-header")
                    ->json()
                    ->extraInputAttributes(['style' => 'min-height: 5rem;']),
                //                TiptapEditor::make('header')
                //                    ->label('')
                //                    ->directory("kods/{$this->record->id}/hub-header")
                //                    ->output(TiptapOutput::Json)
                //                    ->extraInputAttributes(['style' => 'min-height: 5rem;']),
            ])
            ->statePath('headerData')
            ->model($this->hubZone ?? HubZone::class);
    }

    public function footerForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                RichEditor::make('footer')
                    ->label('')
                    ->fileAttachmentsDirectory("kods/{$this->record->id}/hub-footer")
                    ->json()
                    ->extraInputAttributes(['style' => 'min-height: 5rem;']),
                //                TiptapEditor::make('footer')
                //                    ->label('')
                //                    ->directory("kods/{$this->record->id}/hub-footer")
                //                    ->output(TiptapOutput::Json)
                //                    ->extraInputAttributes(['style' => 'min-height: 5rem;']),
            ])
            ->statePath('footerData')
            ->model($this->hubZone ?? HubZone::class);
    }

    public function saveHeader(): void
    {
        $state = $this->headerForm->getState();

        $this->hubZone = HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            $state
        );

        $this->initializeForms(); // Re-sync form data after save

        Notification::make()
            ->title('Hub Header Saved successfully')
            ->success()
            ->send();
    }

    public function saveFooter(): void
    {
        $state = $this->footerForm->getState();

        $this->hubZone = HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            $state
        );

        $this->initializeForms(); // Re-sync form data after save

        Notification::make()
            ->title('Hub Footer Saved successfully')
            ->success()
            ->send();
    }

    #[Computed]
    public function unattachedCount(): int
    {
        return Kod::where('parent_id', $this->record->id)
            ->where('is_active', true)
            ->whereNotIn('id', $this->hubIds)
            ->count();
    }

    #[Computed]
    public function hubIds(): Collection
    {
        return $this->record->hub()->pluck('sub_id');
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
            ->recordActions([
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
                    ->successNotification(fn ($record) => new SubDetachedNotification($record, $this->record)())
                    ->modalDescription('Are you sure you want to detach this Sub?'),
            ])
            ->headerActions([
                Action::make('upload-logo-light')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->schema($this->uploadLogo('light'))
                    ->modalSubmitAction(function (Action $action): void {
                        $action->label('Save');
                    })
                    ->after(fn () => Cache::put('hl-light-'.$this->record->id, now()->timestamp, now()->addDays(7)))
                    ->label('Upload Logo Light'),
                Action::make('upload-logo-dark')
                    ->extraAttributes([
                        'class' => 'upload-logo',
                    ])
                    ->schema($this->uploadLogo('dark'))
                    ->modalSubmitAction(function (Action $action): void {
                        $action->label('Save');
                    })
                    ->after(fn () => Cache::put('hl-dark-'.$this->record->id, now()->timestamp, now()->addDays(7)))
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
                    ->attachAnother(fn (): bool => $this->unattachedCount >= 2)
                    ->visible(fn (): bool => $this->unattachedCount >= 1)
                    ->recordSelectSearchColumns(['kod', 'name'])
                    ->successNotification(fn ($record) => new SubAttachedNotification($record, $this->record)())
                    ->recordSelect(fn (Select $select): Select => $select->placeholder(fn (): HtmlString => new HtmlString('Select </>'))
                        ->searchable()
                        ->allowHtml()
                        ->getSearchResultsUsing(function (string $search) {
                            $subs = Kod::where('parent_id', $this->record->id)
                                ->where('is_active', true)
                                ->when($search !== '' && $search !== '0', function ($query) use ($search): void {
                                    $query->whereAny(['kod', 'name'], 'ILIKE', '%'.$search.'%');
                                })
                                ->whereNotIn('id', $this->hubIds)
                                ->get();

                            return $subs->mapWithKeys(fn ($sub): array => [$sub->getKey() => self::getCleanOptionString($sub)])->toArray();
                        })
                        ->options(fn () => collect(
                            $this->record->subs()->where('kods.is_active', true)
                                ->with('preset')
                                ->whereNotIn('id', $this->hubIds)
                                ->with('action')
                                ->get()
                        )->mapWithKeys(fn ($sub): array => [$sub->getKey() => self::getCleanOptionString($sub)])->all())),
                Action::make('attach-all')
                    ->after(fn () => $this->forgetCache())
                    ->label(new HtmlString(Blade::render('<span class="inline-flex items-center"><span class="mr-1 align-middle">Attach All</span><x-untitledui-code-snippet-02 class="w-5 h-5" /></span>')))
                    ->requiresConfirmation()
                    ->modalHeading('Attach All Subs')
                    ->modalDescription('Are you sure you want to attach all active Subs to this Hub?')
                    ->visible(fn (): bool => $this->unattachedCount >= 2)
                    ->action(function (): void {
                        // Get all active subs that aren't already attached
                        $subsToAttach = Kod::where('parent_id', $this->record->id)
                            ->where('is_active', true)
                            ->whereNotIn('id', $this->hubIds)
                            ->pluck('id');

                        // Attach all the subs
                        $this->record->hub()->attach($subsToAttach);

                        // Single notification for all attached subs
                        if ($subsToAttach->count() > 0) {
                            new SubsAttachedNotification($this->record, $subsToAttach->count())();
                        }
                    }),
            ])
            ->defaultSort('sort')
            ->paginated(false);
    }

    public function forgetCache(): void
    {
        $hub = 'h_'.$this->record->country.'$'.$this->record->kod;

        Cache::forget(Str::lower($hub));
    }

    public function uploadLogo(string $mode): array
    {
        $isAvatar = $this->hubZone->is_avatar ?? false;

        $upload = SpatieMediaLibraryFileUpload::make('logo')
            ->model($this->record)
            ->collection('hub-logos-'.$mode)
            ->disk(app()->isProduction() ? 'cloud' : 'public')
            ->visibility('public')
            ->image()
            ->imageEditor()
            ->required()
            ->maxSize(4096)
            ->after(fn () => new LogoUploadedNotification($this->record)())
            ->getUploadedFileNameForStorageUsing(
                fn (TemporaryUploadedFile $file): string => $mode
            );

        if ($isAvatar) {
            return [
                $upload->avatar()
                    ->circleCropper()
                    ->imageEditorAspectRatios(['1:1'])
                    ->helperText(new HtmlString(
                        'Upload a square avatar logo image:<br>
                        - <strong>Maximum Size:</strong> 3MB<br>
                        - <strong>Aspect Ratio:</strong> 1:1 (Square)<br>
                        - Use the editor to <strong>edit/crop</strong> before saving.'
                    )),
            ];
        }

        return [
            $upload->imageEditorAspectRatios([
                null,
                '1:1',
                '2:1',
                '3:1',
            ])
                ->helperText(new HtmlString(
                    'Upload a logo image with these specifications:<br>
                    - <strong>Maximum Size:</strong> 3MB<br>
                    - <strong>Dimensions:</strong> Minimum height 50px, maximum height 150px, minimum width 100px, maximum width 300px<br>
                    - Use the editor to <strong>edit/crop</strong> before saving.'
                )),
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

            new LogoDeletedNotification($this->record)();

        } catch (Exception $e) {
            Log::error("Failed to delete media for record ID {$this->record->id}: {$e->getMessage()}");
            // Optionally rethrow or handle further
        }
    }

    public function toggleAvatarLogo(): void
    {
        $this->hubZone = HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            ['is_avatar' => $this->avatarLogoEnabled]
        );
    }

    public function toggleHeader(): void
    {
        $this->hubZone = HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            ['show_header' => $this->headerEnabled]
        );
    }

    public function toggleFooter(): void
    {
        $this->hubZone = HubZone::updateOrCreate(
            ['kod_id' => $this->record->id],
            ['show_footer' => $this->footerEnabled]
        );
    }

    // Initialize forms with existing HubZone data
    protected function initializeForms(): void
    {
        if ($this->hubZone instanceof HubZone) {
            $data = $this->hubZone->toArray();
            $this->headerData = ['header' => $data['header'] ?? ''];
            $this->footerData = ['footer' => $data['footer'] ?? ''];
        } else {
            $this->headerData = ['header' => ''];
            $this->footerData = ['footer' => ''];
        }

        $this->headerForm->fill($this->headerData);
        $this->footerForm->fill($this->footerData);
    }

    //    #[Override]
    protected function getForms(): array
    {
        return [
            'headerForm',
            'footerForm',
        ];
    }
}
