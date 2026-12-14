<?php

namespace Tests\Feature;

use App\Mail\NewsletterSubscribedNotification;
use App\Mail\NewsletterUnsubscribeLink;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_subscribe_saves_subscriber_with_locale_and_sends_mails(): void
    {
        Mail::fake();

        $this->post('/it/newsletter/subscribe', ['email' => 'Ana@Example.com'])
            ->assertRedirect()
            ->assertSessionHas('newsletter_status', 'subscribed');

        $s = NewsletterSubscriber::firstOrFail();
        $this->assertSame('ana@example.com', $s->email);
        $this->assertSame('it', $s->locale);
        $this->assertSame('subscribed', $s->status);
        $this->assertNotNull($s->subscribed_at);
        $this->assertNotEmpty($s->unsubscribe_token);

        Mail::assertQueued(NewsletterSubscribedNotification::class, fn ($m) => $m->hasTo('hello@remind-project.com'));
        Mail::assertQueued(NewsletterSubscribedNotification::class, 1);
    }

    public function test_notification_mail_contains_email_locale_and_date(): void
    {
        $s = NewsletterSubscriber::subscribe('ana@example.com', 'hr')[0];

        $html = (new NewsletterSubscribedNotification($s))->render();

        $this->assertStringContainsString('ana@example.com', $html);
        $this->assertStringContainsString('HR', $html);
        $this->assertStringContainsString($s->subscribed_at->format('Y-m-d'), $html);
    }

    public function test_duplicate_email_does_not_create_a_second_row_or_resend_mail(): void
    {
        $this->post('/en/newsletter/subscribe', ['email' => 'ana@example.com']);
        Mail::fake();
        $this->post('/en/newsletter/subscribe', ['email' => 'ANA@example.com'])
            ->assertSessionHas('newsletter_status', 'subscribed');

        $this->assertSame(1, NewsletterSubscriber::count());
        Mail::assertNothingQueued();
    }

    public function test_invalid_email_is_rejected_with_translated_message(): void
    {
        Mail::fake();

        $this->post('/hr/newsletter/subscribe', ['email' => 'not-an-email'])
            ->assertSessionHasErrors(['email' => 'Unesite valjanu e-adresu.']);

        $this->assertSame(0, NewsletterSubscriber::count());
        Mail::assertNothingQueued();
    }

    public function test_honeypot_blocks_bots_silently(): void
    {
        Mail::fake();

        $this->post('/en/newsletter/subscribe', ['email' => 'bot@example.com', 'website' => 'http://spam.test'])
            ->assertSessionHasNoErrors();

        $this->assertSame(0, NewsletterSubscriber::count());
        Mail::assertNothingQueued();
    }

    public function test_subscribe_is_rate_limited(): void
    {
        Mail::fake();

        foreach (range(1, 6) as $i) {
            $this->post('/en/newsletter/subscribe', ['email' => "u$i@example.com"]);
        }
        $this->post('/en/newsletter/subscribe', ['email' => 'u7@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertSame(6, NewsletterSubscriber::count());
    }

    public function test_unsubscribe_via_token_needs_confirmation(): void
    {
        [$s] = NewsletterSubscriber::subscribe('ana@example.com', 'sl');

        $this->get($s->unsubscribeUrl())->assertOk()->assertSee('ana@example.com');
        $this->assertTrue($s->fresh()->isSubscribed(), 'GET must not unsubscribe (mail scanners prefetch links)');

        $this->post("/sl/newsletter/unsubscribe/{$s->unsubscribe_token}")
            ->assertOk()->assertSee(trans('subscribe.unsub_done', [], 'sl'));

        $s->refresh();
        $this->assertSame('unsubscribed', $s->status);
        $this->assertNotNull($s->unsubscribed_at);
    }

    public function test_invalid_token_shows_friendly_message(): void
    {
        $this->get('/en/newsletter/unsubscribe/nope')->assertOk()->assertSee(trans('subscribe.unsub_invalid', [], 'en'));
        $this->post('/mk/newsletter/unsubscribe/nope')->assertOk()->assertSee(trans('subscribe.unsub_invalid', [], 'mk'));
    }

    public function test_resubscribe_after_unsubscribe_reactivates_same_row(): void
    {
        [$s] = NewsletterSubscriber::subscribe('ana@example.com', 'en');
        $s->unsubscribe();
        Mail::fake();

        $this->post('/bs/newsletter/subscribe', ['email' => 'ana@example.com']);

        $this->assertSame(1, NewsletterSubscriber::count());
        $s->refresh();
        $this->assertSame('subscribed', $s->status);
        $this->assertNull($s->unsubscribed_at);
        $this->assertSame('bs', $s->locale);
        Mail::assertQueued(NewsletterSubscribedNotification::class);
    }

    public function test_unsubscribe_link_request_does_not_reveal_whether_email_exists(): void
    {
        NewsletterSubscriber::subscribe('known@example.com', 'en');
        Mail::fake();

        $known = $this->post('/en/newsletter/unsubscribe', ['email' => 'known@example.com']);
        $unknown = $this->post('/en/newsletter/unsubscribe', ['email' => 'unknown@example.com']);

        $known->assertSessionHas('newsletter_status', 'link_sent');
        $unknown->assertSessionHas('newsletter_status', 'link_sent');
        Mail::assertQueued(NewsletterUnsubscribeLink::class, 1);
    }

    public function test_every_locale_renders_the_unsubscribe_pages(): void
    {
        foreach (config('app.available_locales') as $locale) {
            $this->get("/$locale/newsletter/unsubscribe")->assertOk()->assertSee(trans('subscribe.unsub_request_title', [], $locale));
            $this->get("/$locale/newsletter/unsubscribe/bad")->assertOk()->assertSee(trans('subscribe.unsub_invalid', [], $locale));
        }
    }
}
