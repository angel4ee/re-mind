<?php

namespace Tests\Feature;

use App\Filament\Resources\NewsletterSubscriberResource\Pages\ListNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NewsletterAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_filter_toggle_and_export_subscribers(): void
    {
        $this->actingAs(User::factory()->create());
        [$a] = NewsletterSubscriber::subscribe('a@example.com', 'en');
        [$b] = NewsletterSubscriber::subscribe('b@example.com', 'hr');
        $b->unsubscribe();

        Livewire::test(ListNewsletterSubscribers::class)
            ->assertCanSeeTableRecords([$a, $b])
            ->searchTable('a@example')
            ->assertCanSeeTableRecords([$a])->assertCanNotSeeTableRecords([$b])
            ->searchTable('')
            ->filterTable('status', 'unsubscribed')
            ->assertCanSeeTableRecords([$b])->assertCanNotSeeTableRecords([$a])
            ->callTableAction('resubscribe', $b)
            ->callAction('export')
            ->assertFileDownloaded();

        $this->assertTrue($b->fresh()->isSubscribed());
    }
}
