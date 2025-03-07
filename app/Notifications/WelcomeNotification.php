<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->from(config('email.notifications.from'), config('email.notifications.name'))
            ->subject('Your Kod Account is Verified!')
            ->greeting('Congratulations '.$notifiable->name.',')
            ->line('Your email address has been successfully verified!')
            ->line('You now have full access to Kod’s powerful features—create and manage your Kods, set dynamic actions, and leverage insightful analytics to boost your digital presence.')
            ->action('Explore Kod Now', 'https://'.config('filament.app_domain'))
            ->line('We’re excited to see how you’ll use Kod to streamline your digital interactions!')
            ->salutation(config('email.notifications.name'));
    }
}
