<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Auth;

use App\Notifications\VerifyEmailNotification;
use Exception;
use Filament\Pages\Auth\EmailVerification\EmailVerificationPrompt;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Override;

final class EmailVerification extends EmailVerificationPrompt
{
    /**
     * @throws Exception
     */
    #[Override]
    protected function sendEmailVerificationNotification(MustVerifyEmail $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        if (! method_exists($user, 'notify')) {
            $userClass = $user::class;

            throw new Exception("Model [$userClass] does not have a [notify()] method.");
        }

        $notification = new VerifyEmailNotification();

        $user->notify($notification);
    }
}
