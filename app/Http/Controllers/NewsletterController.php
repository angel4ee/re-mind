<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterSubscribedNotification;
use App\Mail\NewsletterUnsubscribedNotification;
use App\Mail\NewsletterUnsubscribeLink;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $back = redirect()->to(url()->previous(route('newsletter.index')).'#newsletter');

        if ($this->tooManyAttempts($request, 'subscribe')) {
            return $back->withInput()->withErrors(['email' => __('subscribe.throttled')]);
        }

        $data = $request->validate(
            ['email' => ['required', 'email:rfc', 'max:255']],
            ['email.*' => __('subscribe.invalid_email')],
        );

        // Honeypot: real visitors never see or fill "website". Pretend it worked, store nothing.
        if (filled($request->input('website'))) {
            return $back->with('newsletter_status', 'subscribed');
        }

        [$subscriber, $wasActive] = NewsletterSubscriber::subscribe($data['email'], app()->getLocale());

        // New (or returning) subscribers get a welcome mail and the project inbox a notice;
        // a repeat sign-up sends nothing.
        if (! $wasActive) {
            $this->send($subscriber->email, new NewsletterWelcome($subscriber));
            $this->send(config('newsletter.notify_email'), new NewsletterSubscribedNotification($subscriber));
        }

        return $back->with('newsletter_status', 'subscribed');
    }

    public function unsubscribeRequest(): View
    {
        return view('newsletter-unsubscribe', ['mode' => 'request']);
    }

    public function sendUnsubscribeLink(Request $request): RedirectResponse
    {
        if ($this->tooManyAttempts($request, 'unsubscribe-link')) {
            return back()->withInput()->withErrors(['email' => __('subscribe.throttled')]);
        }

        $data = $request->validate(
            ['email' => ['required', 'email:rfc', 'max:255']],
            ['email.*' => __('subscribe.invalid_email')],
        );

        $subscriber = NewsletterSubscriber::subscribed()->where('email', mb_strtolower(trim($data['email'])))->first();

        if ($subscriber) {
            $this->send($subscriber->email, new NewsletterUnsubscribeLink($subscriber));
        }

        // Same answer whether or not the address exists.
        return back()->with('newsletter_status', 'link_sent');
    }

    public function unsubscribeShow(string $locale, string $token): View
    {
        $subscriber = $this->byToken($token);

        return view('newsletter-unsubscribe', [
            'mode' => $subscriber ? 'confirm' : 'invalid',
            'subscriber' => $subscriber,
        ]);
    }

    public function unsubscribeConfirm(string $locale, string $token): View
    {
        $subscriber = $this->byToken($token);

        if ($subscriber?->isSubscribed()) {
            $subscriber->unsubscribe();
            $this->send(config('newsletter.notify_email'), new NewsletterUnsubscribedNotification($subscriber));
        }

        return view('newsletter-unsubscribe', ['mode' => $subscriber ? 'done' : 'invalid']);
    }

    private function byToken(string $token): ?NewsletterSubscriber
    {
        return NewsletterSubscriber::where('unsubscribe_token', $token)->first();
    }

    private function tooManyAttempts(Request $request, string $name): bool
    {
        $key = "newsletter-$name:".$request->ip();

        if (RateLimiter::tooManyAttempts($key, 6)) {
            return true;
        }

        RateLimiter::hit($key, 60);

        return false;
    }

    /** A mail problem must never turn a successful sign-up into an error page. */
    private function send(string $to, $mailable): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
