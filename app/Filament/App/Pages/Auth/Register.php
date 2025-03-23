<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Auth;

use App\Notifications\VerifyEmailNotification;
use Exception;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Override;
use Wallo\FilamentCompanies\Pages\Auth\Register as BaseRegister;

final class Register extends BaseRegister
{
    /**
     * @throws Exception
     */
    #[Override]
    protected function sendEmailVerificationNotification(Model $user): void
    {
        if (! $user instanceof MustVerifyEmail) {
            return;
        }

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
