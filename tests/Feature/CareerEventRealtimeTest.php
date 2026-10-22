<?php

namespace Tests\Feature;

use App\Models\CareerEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerEventRealtimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_alumni_only_see_active_upcoming_events_and_not_expired_ones(): void
    {
        $alumni = User::factory()->create(['role' => 'user']);

        $upcomingEvent = CareerEvent::create([
            'title' => 'Webinar Masa Depan IT 2026',
            'event_type' => 'Webinar',
            'location' => 'Zoom',
            'start_at' => now()->addDays(5)->setHour(10)->setMinute(0),
            'end_at' => now()->addDays(5)->setHour(12)->setMinute(0),
            'quota' => 100,
            'is_published' => true,
            'description' => 'Webinar seru.',
            'created_by' => $alumni->id,
        ]);

        $expiredEvent = CareerEvent::create([
            'title' => 'Seminar Masa Lalu 2025',
            'event_type' => 'Seminar',
            'location' => 'Aula',
            'start_at' => now()->subDays(5)->setHour(10)->setMinute(0),
            'end_at' => now()->subDays(5)->setHour(12)->setMinute(0),
            'quota' => 100,
            'is_published' => true,
            'description' => 'Seminar yang sudah lewat.',
            'created_by' => $alumni->id,
        ]);

        $response = $this->actingAs($alumni)->get('/kegiatan');

        $response->assertStatus(200);
        $response->assertSee('Webinar Masa Depan IT 2026');
        $response->assertDontSee('Seminar Masa Lalu 2025');
    }

    public function test_upcoming_event_displays_clear_schedule_notice_for_alumni(): void
    {
        $alumni = User::factory()->create(['role' => 'user']);

        $event = CareerEvent::create([
            'title' => 'Pelatihan Cloud AWS',
            'event_type' => 'Pelatihan',
            'location' => 'Lab Komputer',
            'start_at' => now()->addDays(3)->setHour(9)->setMinute(0),
            'end_at' => now()->addDays(3)->setHour(15)->setMinute(0),
            'quota' => 50,
            'is_published' => true,
            'description' => 'Pelatihan intensif cloud computing.',
            'created_by' => $alumni->id,
        ]);

        $response = $this->actingAs($alumni)->get('/kegiatan/' . $event->id);

        $response->assertStatus(200);
        $response->assertSee('Kegiatan ini akan dilakukan pada tanggal');
        $response->assertSee($event->start_at->translatedFormat('d F Y'));
    }

    public function test_alumni_cannot_register_for_an_expired_event(): void
    {
        $alumni = User::factory()->create(['role' => 'user']);

        $expiredEvent = CareerEvent::create([
            'title' => 'Workshop Selesai',
            'event_type' => 'Workshop',
            'location' => 'Online',
            'start_at' => now()->subDays(2),
            'end_at' => now()->subDay(),
            'quota' => 50,
            'is_published' => true,
            'description' => 'Workshop yang sudah lewat jadwal.',
            'created_by' => $alumni->id,
        ]);

        $response = $this->actingAs($alumni)->post('/kegiatan/' . $expiredEvent->id . '/daftar');

        $response->assertRedirect('/kegiatan');
        $response->assertSessionHas('error');
    }

    public function test_admin_can_view_expired_events_and_purge_them(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $expiredEvent = CareerEvent::create([
            'title' => 'Event Kedaluwarsa Admin',
            'event_type' => 'Seminar',
            'location' => 'Aula',
            'start_at' => now()->subDays(4),
            'end_at' => now()->subDays(3),
            'quota' => 50,
            'is_published' => true,
            'description' => 'Event yang sudah selesai.',
            'created_by' => $admin->id,
        ]);

        // Admin can see it on admin list
        $response = $this->actingAs($admin)->get('/admin/events');
        $response->assertStatus(200);
        $response->assertSee('Event Kedaluwarsa Admin');
        $response->assertSee('Selesai (Lewat Jadwal)');

        // Admin purges expired events
        $purgeResponse = $this->actingAs($admin)->post('/admin/events/purge-expired');
        $purgeResponse->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('career_events', [
            'id' => $expiredEvent->id,
        ]);
    }
}
