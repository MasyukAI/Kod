<?php

declare(strict_types=1);

namespace App\Notifications;

use Filament\Facades\Filament;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class VerifyEmailNotification extends Notification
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

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->from(config('email.notifications.from'), config('email.notifications.name'))
            ->subject('Welcome to Kod – Verify Your Email!')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('You\'re just one step away from unlocking endless possibilities with your new Kod account. Kod is designed to simplify your digital interactions, making connections faster, easier, and more powerful than ever.')
            ->line('Please verify your email address by clicking the button below:')
            ->action('Verify My Email', $this->verifyUrl($notifiable))
            ->line('Once verified, you’ll be able to explore all that Kod offers—creating your unique Kods, managing powerful actions, and accessing insightful analytics.')
            ->line('If you didn\'t register for Kod, simply ignore this email.')
            ->salutation(config('email.notifications.name'));
    }

    protected function verifyUrl(mixed $notifiable): string
    {
        return Filament::getVerifyEmailUrl($notifiable);
    }
}
