<x-mail::message>
    # Hello {{ $pendingUserEmail->user->name }}, We received a request to update the email address associated with your
    Kod account. To confirm and activate your new email, please click the button below:

    <x-mail::button :url="$url"> Verify My New Email </x-mail::button>

    If you didn't request this email change, please ignore this message, and your current email will remain active.
    Thank you for keeping your Kod account secure!

    <br />
    Warm regards,<br />
    {{ config('email.notifications.name') }}

    <x-slot:subcopy>
        @lang ("If you're having trouble clicking the Verify New Email Address button, copy and paste the URL below\n" .
                'into your web browser:')
        <span class="break-all">[{{ $url }}]({{ $url }})</span>
    </x-slot:subcopy>
</x-mail::message>
