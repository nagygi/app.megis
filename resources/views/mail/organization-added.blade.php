<x-mail::message>
{{ $intro }}

<x-mail::button :url="$url">
{{ __('mail.organization_added.action') }}
</x-mail::button>
</x-mail::message>
