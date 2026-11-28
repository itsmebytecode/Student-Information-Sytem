<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function makeAnnouncement(array $overrides = []): Announcement
    {
        return Announcement::create(array_merge([
            'title'        => 'Test Announcement',
            'body'         => 'This is a test announcement body.',
            'category'     => 'general',
            'audience'     => 'all',
            'published_at' => now()->subHour(),
            'is_pinned'    => false,
        ], $overrides));
    }

    public function test_announcements_requires_auth(): void
    {
        $this->get('/announcements')->assertRedirect('/login');
    }

    public function test_announcements_index_loads(): void
    {
        $this->makeAnnouncement(['title' => 'Hello Announcement']);
        $this->actingAs(User::factory()->create(['student_id' => 'STU-012']));
        $response = $this->get('/announcements');
        $response->assertOk();
        $response->assertSee('Hello Announcement');
    }

    public function test_pinned_announcement_shown_first(): void
    {
        $this->makeAnnouncement(['title' => 'Regular', 'is_pinned' => false, 'published_at' => now()->subHours(2)]);
        $this->makeAnnouncement(['title' => 'PINNED', 'is_pinned' => true, 'published_at' => now()->subHour()]);

        $this->actingAs(User::factory()->create(['student_id' => 'STU-013']));
        $response = $this->get('/announcements');
        $response->assertOk();

        // Both should appear
        $response->assertSee('Regular');
        $response->assertSee('PINNED');

        // PINNED appears before Regular in the HTML
        $this->assertLessThan(
            strpos($response->getContent(), 'Regular'),
            strpos($response->getContent(), 'PINNED')
        );
    }

    public function test_announcement_show_page(): void
    {
        $ann = $this->makeAnnouncement(['title' => 'Detail Page', 'body' => 'Full body content here.']);
        $this->actingAs(User::factory()->create(['student_id' => 'STU-014']));
        $response = $this->get('/announcements/' . $ann->id);
        $response->assertOk();
        $response->assertSee('Detail Page');
        $response->assertSee('Full body content here.');
    }

    public function test_category_filter_works(): void
    {
        $this->makeAnnouncement(['title' => 'Academic News', 'category' => 'academic']);
        $this->makeAnnouncement(['title' => 'Financial Notice', 'category' => 'financial']);

        $this->actingAs(User::factory()->create(['student_id' => 'STU-015']));
        $response = $this->get('/announcements?category=academic');
        $response->assertOk();
        $response->assertSee('Academic News');
        $response->assertDontSee('Financial Notice');
    }

    public function test_expired_announcement_not_shown(): void
    {
        $this->makeAnnouncement(['title' => 'Expired Post', 'expires_at' => now()->subDay()]);
        $this->actingAs(User::factory()->create(['student_id' => 'STU-016']));
        $response = $this->get('/announcements');
        $response->assertOk();
        $response->assertDontSee('Expired Post');
    }
}
