<?php

namespace Tests\Feature;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_displays_notification_button_beside_user_profile(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'name' => 'Budi Santoso',
        ]);

        SystemNotification::create([
            'title' => 'Lowongan Baru Tersedia',
            'message' => 'Perusahaan ABC baru saja menerbitkan posisi Backend Developer.',
            'type' => 'job',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);

        // Sidebar renders user name and profile link
        $response->assertSee('Budi Santoso');
        $response->assertSee(route('profile.edit'));

        // Notification button is present alongside profile in sidebar
        $response->assertSee('Notifikasi Sistem (1 notifikasi)');
        $response->assertSee('showNotifModal = !showNotifModal', false);

        // Flyout popover modal content is rendered
        $response->assertSee('Notifikasi Sistem');
        $response->assertSee('Lowongan Baru Tersedia');
        $response->assertSee('Perusahaan ABC baru saja menerbitkan posisi Backend Developer.');
    }

    public function test_notification_badge_updates_with_system_notifications_count(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        SystemNotification::create([
            'title' => 'Pemberitahuan 1',
            'message' => 'Pesan 1',
            'type' => 'system',
            'published_at' => now(),
        ]);

        SystemNotification::create([
            'title' => 'Pemberitahuan 2',
            'message' => 'Pesan 2',
            'type' => 'system',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Notifikasi Sistem (2 notifikasi)');
        $response->assertSee('2 Baru');
    }
}
