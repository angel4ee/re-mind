<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsletterSubscriber extends Model
{
    public const SUBSCRIBED = 'subscribed';

    public const UNSUBSCRIBED = 'unsubscribed';

    protected $fillable = ['email', 'locale', 'status', 'unsubscribe_token', 'subscribed_at', 'unsubscribed_at'];

    protected static function booted(): void
    {
        static::creating(function (self $subscriber) {
            $subscriber->unsubscribe_token ??= Str::random(48);
            $subscriber->subscribed_at ??= now();
        });
    }

    protected function casts(): array
    {
        return ['subscribed_at' => 'datetime', 'unsubscribed_at' => 'datetime'];
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => mb_strtolower(trim($value)));
    }

    public function scopeSubscribed(Builder $query): Builder
    {
        return $query->where('status', self::SUBSCRIBED);
    }

    public function isSubscribed(): bool
    {
        return $this->status === self::SUBSCRIBED;
    }

    /**
     * Create the subscriber, or reactivate an existing one (never a duplicate).
     * $wasActive tells the caller whether the address was already subscribed.
     */
    public static function subscribe(string $email, string $locale): array
    {
        $subscriber = static::firstOrNew(['email' => mb_strtolower(trim($email))]);
        $wasActive = $subscriber->exists && $subscriber->isSubscribed();

        if (! $wasActive) {
            $subscriber->fill([
                'locale' => $locale,
                'status' => self::SUBSCRIBED,
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ])->save();
        }

        return [$subscriber, $wasActive];
    }

    public function unsubscribe(): void
    {
        $this->update(['status' => self::UNSUBSCRIBED, 'unsubscribed_at' => now()]);
    }

    public function resubscribe(): void
    {
        $this->update(['status' => self::SUBSCRIBED, 'subscribed_at' => now(), 'unsubscribed_at' => null]);
    }

    /** Link for the footer of every newsletter e-mail. */
    public function unsubscribeUrl(): string
    {
        return route('newsletter.unsubscribe', [
            'locale' => in_array($this->locale, config('app.available_locales'), true) ? $this->locale : config('app.locale'),
            'token' => $this->unsubscribe_token,
        ]);
    }
}
