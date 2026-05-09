<x-mail::message>
    # Hello {{ $name }}, We received a request to change the email address associated with your Kod account to : # {{ $email }}

    This email is sent to your current email address to notify you of this request. If you initiated this change, no
    further action is needed. If you did NOT request this change, please immediately secure your account by changing
    your account password. Thank you for keeping your Kod account secure!

    <br />
    Warm regards,<br />
    {{ config('email.security.name') }}
</x-mail::message>
