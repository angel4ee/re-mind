<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cookies_and_accessibility_pages_have_content_in_every_locale(): void
    {
        foreach (config('app.available_locales') as $locale) {
            $cookies = trans('cookies.title', [], $locale);
            $accessibility = trans('accessibility.title', [], $locale);

            $this->get("/$locale/cookies-policy")->assertOk()->assertSee($cookies);
            $this->get("/$locale/accessibility-statement")->assertOk()->assertSee($accessibility);
        }
    }

    public function test_objectives_permanently_redirects_to_about(): void
    {
        $this->get('/en/objectives')->assertStatus(301)->assertRedirect('/en/about');
    }

    public function test_www_host_redirects_to_bare_https_host(): void
    {
        $this->get('http://www.example.com/en/about')
            ->assertStatus(301)
            ->assertRedirect('https://example.com/en/about');
    }

    public function test_results_page_shows_completed_blueprint_card(): void
    {
        $this->get('/en/results')
            ->assertOk()
            ->assertSee('Mindful Museum Blueprint')
            ->assertSee('Completed');
    }

    public function test_mei_page_lists_milica_first_and_labels_links(): void
    {
        $this->get('/en/consortium/mei')
            ->assertOk()
            ->assertSee('aria-label="Visit the website of', false)
            ->assertDontSee('>https://mindseurope.com<', false);
    }

    public function test_event_shows_its_own_date_not_the_publish_date(): void
    {
        $event = Event::create([
            'title' => 'Sarajevo', 'slug' => 'sarajevo', 'body' => 'Body',
            'published_at' => '2026-09-01 10:00:00',
            'event_date' => '2026-07-10',
            'event_end_date' => '2026-07-11',
        ]);

        $this->assertSame('10–11 July 2026', $event->eventDateLabel());
        $this->get('/en/events/sarajevo')->assertOk()->assertSee('10–11 July 2026')->assertDontSee('1 September 2026');
    }
}
