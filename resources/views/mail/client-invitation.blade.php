<x-mail::message>
{{ $intro }}

<x-mail::button :url="$url">
{{ __('mail.client_invitation.action') }}
</x-mail::button>

{{ __('mail.client_invitation.validity') }}
</x-mail::message>
