<?php

declare(strict_types=1);

namespace App\Livewire\Account;

use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Wallo\FilamentCompanies\Contracts\UpdatesUserProfileInformation;
use Wallo\FilamentCompanies\FilamentCompanies;
use Wallo\FilamentCompanies\Pages\User\Profile;

final class UpdateProfileInformation extends Component
{
    use WithFileUploads;

    /**
     * The component's state.
     */
    public array $state = [];

    /**
     * The new avatar for the user.
     */
    public $photo;

    public ?User $user = null;

    /**
     * Determine if the verification email was sent.
     */
    public bool $verificationLinkSent = false;

    /**
     * Prepare the component.
     */
    public function mount(): void
    {
        $this->user = auth()->user();

        $this->state = ['email' => $this->user?->email, ...$this->user?->withoutRelations()->toArray()];
    }

    /**
     * Update the user's profile information.
     */
    public function updateProfileInformation(UpdatesUserProfileInformation $updater): void
    {
        $this->resetErrorBag();

        $updater->update(
            $this->user,
            $this->photo
                ? [...$this->state, 'photo' => $this->photo]
                : $this->state
        );

        if ($this->photo !== null) {
            redirect(Profile::getUrl());
        }

        if (FilamentCompanies::hasNotificationsFeature()) {
            if (method_exists($updater, 'profileInformationUpdated')) {
                $updater->profileInformationUpdated($this->user, $this->state);
            } else {
                $this->profileInformationUpdated();
            }
        }
    }

    /**
     * Resend verification email if still pending, otherwise show already verified message.
     */
    public function resendVerificationEmail(): void
    {
        if ($this->hasPendingEmailVerification()) {
            if (method_exists($this->user, 'resendPendingEmailVerificationMail')) {
                $this->user->resendPendingEmailVerificationMail();

                $pendingEmail = $this->user->getPendingEmail();

                Notification::make()
                    ->title('Verification Email Sent')
                    ->success()
                    ->body("A new verification link has been sent to $pendingEmail.")
                    ->send();
            }
        } else {
            $this->sendAlreadyVerifiedNotification();
        }
    }

    /**
     * Delete user's profile photo.
     */
    public function deleteProfilePhoto(): void
    {
        $this->user?->deleteProfilePhoto();
    }

    /**
     * Sent the email verification.
     */
    public function sendEmailVerification(): void
    {
        $this->user?->sendEmailVerificationNotification();

        $this->verificationLinkSent = true;

        Notification::make()
            ->title(__('filament-companies::default.notifications.verification_link_sent.title'))
            ->success()
            ->body(__('filament-companies::default.notifications.verification_link_sent.body'))
            ->send();
    }

    /**
     * Cancel the pending email change if still pending, otherwise show already verified message.
     */
    public function cancelPendingEmail(): void
    {
        if ($this->hasPendingEmailVerification()) {
            if (method_exists($this->user, 'clearPendingEmail')) {
                $this->user->clearPendingEmail();

                Notification::make()
                    ->title('Email Change Cancelled')
                    ->success()
                    ->body('Your pending email change has been cancelled successfully.')
                    ->send();
            }
        } else {
            $this->sendAlreadyVerifiedNotification();
        }
    }

    /**
     * Check if the email verification has been completed
     */
    public function checkVerificationStatus(): bool
    {
        return ! $this->hasPendingEmailVerification();
    }

    /**
     * Get the current user of the application.
     */
    public function getUserProperty(): ?Authenticatable
    {
        return Auth::user();
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('filament-companies::profile.update-profile-information-form');
    }

    /**
     * Check if a verification is pending for a new email address.
     */
    protected function hasPendingEmailVerification(): bool
    {
        // Refresh the user to get the latest status
        $this->user = Auth::user()->fresh();

        return method_exists($this->user, 'getPendingEmail') &&
               ! in_array($this->user->getPendingEmail(), [null, '', '0'], true);
    }

    /**
     * Send notification that email has already been verified.
     */
    protected function sendAlreadyVerifiedNotification(): void
    {
        Notification::make()
            ->title('Email Already Verified')
            ->success()
            ->body('The email verification has already been completed. Your profile has been updated.')
            ->send();

        // Refresh the page to update the UI
        $this->redirect(request()->header('Referer'));
    }

    protected function profileInformationUpdated(): void
    {
        Notification::make()
            ->title(__('filament-companies::default.notifications.profile_information_updated.title'))
            ->success()
            ->body(__('filament-companies::default.notifications.profile_information_updated.body'))
            ->send();
    }
}
