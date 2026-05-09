<?php

declare(strict_types=1);

namespace App\Filament\App\Resources\Kods;

use App\Enums\Icon;
use App\Filament\App\Resources\Kods\Pages\Actions;
use App\Filament\App\Resources\Kods\Pages\Analytics;
use App\Filament\App\Resources\Kods\Pages\Edit;
use App\Filament\App\Resources\Kods\Pages\Hub;
use App\Filament\App\Resources\Kods\Pages\Insights;
use App\Filament\App\Resources\Kods\Pages\ListKods;
use App\Filament\App\Resources\Kods\Pages\Overview;
use App\Filament\App\Resources\Kods\Pages\Qr;
use App\Filament\App\Resources\Kods\Pages\Share;
use App\Filament\App\Resources\Kods\Pages\Subs;
use App\Filament\App\Resources\Kods\RelationManagers\ActionsRelationManager;
use App\Filament\App\Resources\Kods\Schemas\KodForm;
use App\Filament\App\Resources\Kods\Tables\KodsTable;
use App\Models\Company;
use App\Models\Kod;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Facades\Filament;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Size;
use Filament\Tables\Table;
use Guava\FilamentKnowledgeBase\Contracts\HasKnowledgeBase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Override;

final class KodResource extends Resource implements HasKnowledgeBase
{
    protected static ?string $model = Kod::class;

    protected static ?string $navigationLabel = 'Kods';

    protected static ?int $navigationSort = 0;

    public static function getDocumentation(): array
    {
        return [];
    }

    #[Override]
    public static function getNavigationIcon(): string
    {
        return Icon::KOD->value;
    }

    //    protected static ?string $tenantOwnershipRelationshipName = 'user';

    // protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    /**
     * @throws Exception
     */
    #[Override]
    public static function table(Table $table): Table
    {
        return KodsTable::configure($table);
    }

    /**
     * @throws Exception
     */
    public static function actions(): array
    {
        /** @var Company|null $tenant */
        $tenant = Filament::getTenant();
        $currentPanelId = Filament::getCurrentOrDefaultPanel()->getId();

        return [
            Action::make('security')
                ->fillForm(fn ($record): array => [
                    'is_secure' => $record->is_secure,
                ])
                ->action(function (array $data, $record): void {
                    $record->is_secure = $data['is_secure'];
                    $record->passcode = $data['passcode'] ?? $record->passcode;
                    $record->password = $data['password'] ?? $record->password;
                    $record->save();
                })
                ->color(fn ($record): string => $record->is_secure
                    ? 'primary'
                    : 'gray')
                ->label('')
                ->extraModalWindowAttributes([
                    'class' => 'action-security',
                ])
                ->iconSize(IconSize::Small)
                ->schema([
                    Radio::make('is_secure')
                        ->columnSpan(1)
                        ->label('Type')
                        ->inline()
                        ->options([
                            0 => 'None',
                            'passcode' => 'Passcode',
                            'password' => 'Password',
                        ])
                        ->default(0)
                        ->live(),
                    TextInput::make('passcode')
                        ->extraFieldWrapperAttributes(['class' => 'passcode-field'])
                        ->columnSpan(1)
                        ->required(fn (?Kod $record): bool => $record?->is_secure !== 'passcode')
                        ->password()
                        ->placeholder(fn (?Kod $record): string => $record?->is_secure !== 'passcode' ? '' : 'Leave empty to keep current passcode')
                        ->revealable()
                        ->rules('numeric|digits:6')
                        ->mask('999999')
                        ->hint('Enter a 6-digit number')
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get): bool => $get('is_secure') === 'passcode'),
                    TextInput::make('password')
                        ->extraFieldWrapperAttributes(['class' => 'password-field'])
                        ->placeholder(fn (?Kod $record): string => $record?->is_secure !== 'password' ? '' : 'Leave empty to keep current password')
                        ->columnSpan(1)
                        ->required(fn (?Kod $record): bool => $record?->is_secure !== 'password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->visible(fn (Get $get): bool => $get('is_secure') === 'password'),
                ])
                ->after(function (Kod $record): void {
                    self::forgetCache($record);
                })
                ->icon(fn ($record): string => $record->is_secure ? 'heroicon-c-lock-closed' : 'heroicon-c-lock-open'),
            ActionGroup::make([
                Action::make('actions')
                    ->icon('bi-arrow-return-left')
                    ->color('primary')
                    ->label('Actions')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.actions',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('subs')
                    ->color('primary')
                    ->icon('untitledui-code-snippet-02')
                    ->label('Subs')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.subs',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('hub')
                    ->color('primary')
                    ->icon('heroicon-c-at-symbol')
                    ->label('Hub')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.hub',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('edit')
                    ->icon('far-edit')
                    ->color('primary')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.edit',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('qr')
                    ->icon('solar-qr-code-outline')
                    ->color('primary')
                    ->label('QR')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.qr',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('share')
                    ->color('primary')
                    ->icon('phosphor-share-network-bold')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.share',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('insights')
                    ->icon('carbon-ibm-aiops-insights')
                    ->color('primary')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.insights',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('analytics')
                    ->icon('majestic-analytics-plus-line')
                    ->color('primary')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.analytics',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),

                Action::make('overview')
                    ->icon('bi-eye')
                    ->color('primary')
                    ->url(fn ($record): string => route(
                        'filament.'.$currentPanelId.'.resources.kods.overview',
                        [
                            'record' => $record->id,
                            'tenant' => $tenant?->id,
                        ]
                    )),
            ])
                ->dropdownPlacement('bottom-end')
                ->label('')
                ->icon('heroicon-m-ellipsis-horizontal')
                ->size(Size::ExtraLarge)
                ->color('kod'),
        ];
    }

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return KodForm::configure($schema);
    }

    public static function forgetCache(Kod $record): void
    {
        $key = 'q_'.$record->country.'$'.$record->kod.'$null';
        $hub = 'h_'.$record->country.'$'.$record->kod;

        Cache::forget(Str::lower($key));
        Cache::forget(Str::lower($hub));
    }

    public static function fullKod(Kod $record): string
    {
        return $record->country ? $record->country.'/'.$record->kod : $record->kod;
    }

    #[Override]
    public static function getRecordTitle($record): ?string
    {
        if (! $record instanceof Kod) {
            return null;
        }

        return $record->kod;
    }

    #[Override]
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Actions::class,
            Subs::class,
            Hub::class,
            Edit::class,
            Qr::class,
            Share::class,
            Insights::class,
            Analytics::class,
            //            Overview::class,
            //            HubZoneSettings::class,
        ]);
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListKods::route('/'),
            'edit' => Edit::route('/{record}/edit'),
            'hub' => Hub::route('/{record}/hub'),
            'overview' => Overview::route('/{record}/overview'),
            'actions' => Actions::route('/{record}/actions'),
            'analytics' => Analytics::route('/{record}/analytics'),
            'insights' => Insights::route('/{record}/insights'),
            'subs' => Subs::route('/{record}/subs'),
            'qr' => Qr::route('/{record}/qr'),
            'share' => Share::route('/{record}/share'),
        ];
    }

    #[Override]
    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }
}
