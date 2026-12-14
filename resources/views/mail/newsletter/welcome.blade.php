<x-mail::message>
# {{ __('subscribe.welcome_mail_subject') }}

{{ __('subscribe.welcome_mail_body') }}

{{ __('subscribe.mail_signature') }}

<x-mail::subcopy>
<a href="{{ $url }}">{{ __('subscribe.unsub_link') }}</a>
</x-mail::subcopy>
</x-mail::message>
