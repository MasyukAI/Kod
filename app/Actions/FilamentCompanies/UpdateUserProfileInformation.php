<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Wallo\FilamentCompanies\Contracts\UpdatesUserProfileInformation;

final class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, string>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
            'country_id' => ['nullable', 'exists:countries,id'],
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo'])) {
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
     * @param  array<string, string>  $input
     */
    private function updateVerifiedUser(User $user, array $input): void
    {
        $userData = [
            'name' => $input['name'],
            'email' => $input['email'],
            'email_verified_at' => null,
        ];
        
        // Only update country_id if it exists in the input
        if (isset($input['country_id'])) {
            $userData['country_id'] = $input['country_id'];
        }
        
        $user->forceFill($userData)->save();

        $user->sendEmailVerificationNotification();
    }
}
