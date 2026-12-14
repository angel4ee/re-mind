<x-mail::message>
# New newsletter subscriber

- **E-mail:** {{ $subscriber->email }}
- **Language:** {{ strtoupper((string) $subscriber->locale) }}
- **Date:** {{ $subscriber->subscribed_at?->format('Y-m-d H:i') }} ({{ config('app.timezone') }})
</x-mail::message>
