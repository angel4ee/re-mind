<x-mail::message>
# Newsletter unsubscribe

- **E-mail:** {{ $subscriber->email }}
- **Language:** {{ strtoupper((string) $subscriber->locale) }}
- **Subscribed:** {{ $subscriber->subscribed_at?->format('Y-m-d H:i') }} ({{ config('app.timezone') }})
- **Unsubscribed:** {{ $subscriber->unsubscribed_at?->format('Y-m-d H:i') }} ({{ config('app.timezone') }})
</x-mail::message>
