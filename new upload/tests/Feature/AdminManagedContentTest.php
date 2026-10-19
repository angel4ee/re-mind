<?php

namespace Tests\Feature;

use App\Models\Result;
use App\Models\TeamMember;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagedContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_milica_solarevic_is_first_member_of_mei(): void
    {
        $names = TeamMember::where('partner', 'mei')->ordered()->pluck('name');

        $this->assertSame('Milica Solarević', $names->first());
        $this->assertGreaterThan(0, $names->search('Ivana Manevska'));
    }

    public function test_partner_pages_render_for_every_partner_with_labelled_icon_links(): void
    {
        foreach (array_keys(config('consortium')) as $slug) {
            $this->get("/en/consortium/$slug")
                ->assertOk();
        }

        $this->get('/en/consortium/mei')
            ->assertSee('aria-label="Email MEI', false)
            ->assertSee('Milica Solarević');
    }

    public function test_contact_page_shows_exact_contact_data(): void
    {
        foreach (config('app.available_locales') as $locale) {
            $this->get("/$locale/contact")
                ->assertOk()
                ->assertSee('mailto:stefani.gievska@brainster.co', false)
                ->assertSee('Treta Makedonska Brigada 36, 1000 Skopje, North Macedonia')
                ->assertSee('Bulevar Despota Stefana 16, 21000 Novi Sad, Serbia');
        }
    }

    public function test_results_page_renders_only_published_results_in_sort_order(): void
    {
        Result::create(['title' => ['en' => 'Second result'], 'sort_order' => 5, 'is_published' => true]);
        Result::create(['title' => ['en' => 'Hidden result'], 'sort_order' => 1, 'is_published' => false]);

        $this->get('/en/results')
            ->assertOk()
            ->assertSeeInOrder(['Mindful Museum Blueprint', 'Second result'])
            ->assertDontSee('Hidden result');
    }

    public function test_videos_use_privacy_enhanced_embeds_and_empty_state_remains(): void
    {
        $this->get('/en/media-kit')->assertOk()->assertSee(__('media-kit.videos_soon'));

        Video::create(['title' => 'Intro', 'youtube_id' => 'dQw4w9WgXcQ', 'sort_order' => 0, 'is_published' => true]);
        Video::create(['title' => 'Draft', 'youtube_id' => 'aaaaaaaaaaa', 'sort_order' => 1, 'is_published' => false]);

        $this->get('/en/media-kit')
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('loading="lazy"', false)
            ->assertDontSee('aaaaaaaaaaa');
    }

    public function test_youtube_id_is_extracted_from_urls(): void
    {
        $this->assertSame('dQw4w9WgXcQ', Video::extractYoutubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', Video::extractYoutubeId('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', Video::extractYoutubeId('dQw4w9WgXcQ'));
        $this->assertNull(Video::extractYoutubeId('not a video'));
    }

    public function test_access_platform_button_only_shows_when_url_is_set(): void
    {
        config(['sle.platform_url' => null]);
        $this->get('/en/smart-learning-ecosystem')->assertOk()->assertDontSee(__('smart-learning.access_button'));

        config(['sle.platform_url' => 'https://platform.example.com']);
        $this->get('/en/smart-learning-ecosystem')->assertSee('https://platform.example.com', false);
    }

    public function test_cookie_table_lists_session_and_xsrf_cookies(): void
    {
        $this->get('/en/cookies-policy')
            ->assertOk()
            ->assertSee(config('session.cookie'))
            ->assertSee('XSRF-TOKEN');
    }

    public function test_footer_has_no_contact_email(): void
    {
        $this->get('/en/about')->assertOk()->assertDontSee('hello@remind-project.com');
    }
}
