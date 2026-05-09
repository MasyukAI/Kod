<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Mail\EmailChangeRequest;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Wallo\FilamentCompanies\Contracts\UpdatesUserProfileInformation;

final class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:4096'],
            'country_id' => ['nullable', 'exists:countries,id'],
        ])->validateWithBag('updateProfileInformation');

        if (($input['photo'] ?? null) instanceof UploadedFile) {
            $user->updateProfilePhoto($input['photo']);
        }

        if ($input['email'] !== $user->email &&
            $this->userMustVerifyEmail()) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $userData = [
                'name' => $input['name'],
                'email' => $input['email'],
            ];

            // Only update country_id if it exists in the input
            if (isset($input['country_id'])) {
                $userData['country_id'] = $input['country_id'];
            }

            $user->forceFill($userData)->save();
        }
    }

    /**
     * Determine if the user must verify their email address.
     */
    private function userMustVerifyEmail(): bool
    {
        return in_array(MustVerifyEmail::class, class_implements(User::class));
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    private function updateVerifiedUser(User $user, array $input): void
    {
        // Update the user's name
        $user->forceFill([
            'name' => $input['name'],
        ])->save();

        // Only update country_id if it exists in the input
        if (isset($input['country_id'])) {
            $user->forceFill([
                'country_id' => $input['country_id'],
            ])->save();
        }

        // Send notification to current email
        Mail::to($user->email)->send(new EmailChangeRequest($user->name, $input['email']));

        // Use the MustVerifyNewEmail trait to handle email verification
        $user->newEmail($input['email']);
    }
}
