<?php

namespace Tests\Feature;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSidebarNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_header_does_not_contain_profile_badge_in_top_right(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Super Administrator',
            'email' => 'admin@uinril.ac.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        // Pastikan tidak ada Admin Photo Badge di topbar header kanan atas
        $response->assertDontSee('Admin Photo Badge', false);
    }

    public function test_admin_sidebar_displays_notification_button_beside_admin_profile(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Utama',
        ]);

        SystemNotification::create([
            'title' => 'Sistem Diperbarui',
            'message' => 'Pembaruan keamanan server berhasil diterapkan.',
            'type' => 'system',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        // Tombol notifikasi sistem ada di samping profil di sidebar admin
        $response->assertSee('Notifikasi Sistem (1 notifikasi)');
        $response->assertSee('showNotifModal = !showNotifModal', false);
        // Popover notifikasi sistem ada
        $response->assertSee('Sistem Diperbarui');
        $response->assertSee('Pembaruan keamanan server berhasil diterapkan.');
    }

    public function test_admin_dashboard_displays_balanced_three_column_layout(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Sistem',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Konten Lowongan');
        $response->assertSee('Alumni Terbaru');
        $response->assertSee('Kinerja Kegiatan');
        $response->assertSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-3', false);
    }
}
