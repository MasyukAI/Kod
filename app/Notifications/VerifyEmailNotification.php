<?php

declare(strict_types=1);

namespace App\Notifications;

use Filament\Facades\Filament;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

final class VerifyEmailNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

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
            ->subject(Lang::get('Verify Email Address'))
            ->greeting(Lang::get('Hello')." {$notifiable->name},")
            ->salutation(config('email.notifications.name'))
            ->line(Lang::get('Please click the button below to verify your email address.'))
            ->action(Lang::get('Verify Email Address'), $this->verifyUrl($notifiable))
            ->line(Lang::get('If you did not create an account, no further action is required.'));
    }

    protected function verifyUrl(mixed $notifiable): string
    {
        return Filament::getVerifyEmailUrl($notifiable);
    }
}
