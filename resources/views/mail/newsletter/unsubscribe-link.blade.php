<x-mail::message>
{{ __('subscribe.unsub_mail_body') }}

<x-mail::button :url="$url" color="primary">{{ __('subscribe.unsub_mail_action') }}</x-mail::button>

{{ __('subscribe.mail_signature') }}
</x-mail::message>
