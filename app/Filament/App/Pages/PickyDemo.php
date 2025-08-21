<?php

declare(strict_types=1);

namespace App\Filament\App\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Saiffil\Picky\Components\CheckboxCards;
use Saiffil\Picky\Components\CheckboxList;
use Saiffil\Picky\Components\RadioCards;
use Saiffil\Picky\Components\RadioList;

final class PickyDemo extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    protected string $view = 'filament.app.pages.picky-demo';

    protected static ?string $title = 'Picky Components Demo';

    protected static ?string $navigationLabel = 'Picky Demo';

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Radio Components')
                    ->description('Single selection components with different layouts')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                RadioList::make('delivery_type')
                                    ->label('Delivery Method (Radio List)')
                                    ->options([
                                        'standard' => 'Standard Delivery',
                                        'express' => 'Express Delivery',
                                        'overnight' => 'Overnight Delivery',
                                    ])
                                    ->descriptions([
                                        'standard' => 'Delivery within 5-7 business days',
                                        'express' => 'Delivery within 2-3 business days',
                                        'overnight' => 'Next day delivery available',
                                    ])
                                    ->extras([
                                        'standard' => '$5.00',
                                        'express' => '$10.00',
                                        'overnight' => '$20.00',
                                    ])
                                    ->searchable()
                                    ->color(Color::Blue),

                                RadioCards::make('payment_method')
                                    ->label('Payment Method (Radio Cards)')
                                    ->options([
                                        'credit' => 'Credit Card',
                                        'paypal' => 'PayPal',
                                        'bank' => 'Bank Transfer',
                                    ])
                                    ->descriptions([
                                        'credit' => 'Secure credit card payment',
                                        'paypal' => 'Pay with your PayPal account',
                                        'bank' => 'Direct bank transfer',
                                    ])
                                    ->extras([
                                        'credit' => 'Instant',
                                        'paypal' => 'Instant',
                                        'bank' => '1-2 days',
                                    ])
                                    ->color(Color::Green),
                            ]),
                    ]),

                Section::make('Checkbox Components')
                    ->description('Multiple selection components with different layouts')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                CheckboxList::make('features')
                                    ->label('Features (Checkbox List)')
                                    ->options([
                                        'sms' => 'SMS Notifications',
                                        'email' => 'Email Notifications',
                                        'push' => 'Push Notifications',
                                        'newsletter' => 'Newsletter',
                                    ])
                                    ->descriptions([
                                        'sms' => 'Get SMS alerts',
                                        'email' => 'Email notifications',
                                        'push' => 'Mobile push notifications',
                                        'newsletter' => 'Weekly newsletter',
                                    ])
                                    ->extras([
                                        'sms' => '+$2/mo',
                                        'email' => 'Free',
                                        'push' => 'Free',
                                        'newsletter' => 'Free',
                                    ])
                                    ->searchable()
                                    ->bulkToggleable()
                                    ->color(Color::Red),

                                CheckboxCards::make('integrations')
                                    ->label('Integrations (Checkbox Cards)')
                                    ->options([
                                        'slack' => 'Slack',
                                        'discord' => 'Discord',
                                        'teams' => 'Microsoft Teams',
                                        'webhook' => 'Custom Webhook',
                                    ])
                                    ->descriptions([
                                        'slack' => 'Connect to Slack workspace',
                                        'discord' => 'Discord server integration',
                                        'teams' => 'Microsoft Teams channel',
                                        'webhook' => 'Custom webhook URL',
                                    ])
                                    ->bulkToggleable()
                                    ->color(Color::Indigo),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Selections')
                ->action(function () {
                    $data = $this->form->getState();

                    Notification::make()
                        ->title('Selections saved successfully!')
                        ->body('Check the browser console for form data')
                        ->success()
                        ->send();

                    // Log the data to browser console for debugging
                    $this->js('console.log('.json_encode($data).')');
                }),

            Action::make('reset')
                ->label('Reset Form')
                ->color('gray')
                ->action(function () {
                    $this->form->fill();

                    Notification::make()
                        ->title('Form reset')
                        ->body('All selections have been cleared.')
                        ->info()
                        ->send();
                }),
        ];
    }
}
