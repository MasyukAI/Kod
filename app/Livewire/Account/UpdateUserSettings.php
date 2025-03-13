<?php

declare(strict_types=1);

namespace App\Livewire\Account;

use DateTimeImmutable;
use DateTimeZone;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

final class UpdateUserSettings extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Auth::user()?->settings;

        if ($settings) {
            $this->form->fill([
                'timezone' => $settings->timezone,
                'locale' => $settings->locale,
            ]);
        } else {
            $this->form->fill();
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('timezone')
                    ->label('Timezone')
                    ->searchable()
                    ->options(function () {
                        return cache()->remember('timezone_options', now()->addDay(), function () {
                            $timezones = timezone_identifiers_list();
                            $options = [];

                            foreach ($timezones as $timezone) {
                                $tz = new DateTimeZone($timezone);
                                $offsetSeconds = $tz->getOffset(new DateTimeImmutable('now'));
                                $hours = floor($offsetSeconds / 3600);
                                $minutes = abs($offsetSeconds % 3600) / 60;
                                $offsetString = sprintf('%+03d:%02d', $hours, $minutes);

                                // Ensure value is the timezone and label includes offset
                                $options[$timezone] = "$timezone ($offsetString)";
                            }

                            ksort($options);

                            return $options;
                        });
                    }),
                Select::make('locale')
                    ->label('Language (Coming Soon)')
                    ->placeholder('English')
                    ->options([
                        'English' => 'English',
                    ])
                    ->default('English')
                    ->disabled(),
            ])->statePath('data')
            ->model(Auth::user());
    }

    public function save(): void
    {
        $validated = $this->form->getState();

        $user = Auth::user();

        $user->settings()->updateOrCreate(
            [],
            $validated
        );

        $this->dispatch('user-settings-updated');

        Notification::make()
            ->title('Settings updated successfully')
            ->success()
            ->send();
    }

    public function render(): View
    {
        return view('livewire.account.update-user-settings');
    }
}
