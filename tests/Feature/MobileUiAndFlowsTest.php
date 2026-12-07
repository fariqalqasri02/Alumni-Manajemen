<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileUiAndFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_exposes_mobile_navigation_and_hero_ctas(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Buka Navigasi');
        $response->assertSee('Daftar Akun Alumni');
        $response->assertSee('Masuk ke Portal');
    }

    public function test_alumni_dashboard_renders_mobile_topbar_notifications_bottom_nav_and_quick_actions(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Buka Notifikasi Sistem');
        $response->assertSee('Navigasi Mobile');
        $response->assertSee('Isi Tracer');
        $response->assertSee('Profil Saya');
        $response->assertDontSee('mobileOpen', false);
        $response->assertDontSee('aria-label="Buka Menu"', false);
    }

    public function test_tracer_study_form_displays_status_and_validation_errors(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $invalidResponse = $this->actingAs($user)
            ->from(route('tracer-studies.index'))
            ->post(route('tracer-studies.store'), [
                'employment_status' => 'bekerja',
                'relevance_level' => '',
                'waiting_period_months' => '',
            ]);

        $invalidResponse->assertRedirect(route('tracer-studies.index'));
        $invalidResponse->assertSessionHasErrors(['relevance_level', 'waiting_period_months']);

        $followError = $this->actingAs($user)->get(route('tracer-studies.index'));
        $followError->assertOk();
        $followError->assertSee('Mohon periksa kembali isian kuesioner Anda');

        $validResponse = $this->actingAs($user)->post(route('tracer-studies.store'), [
            'employment_status' => 'bekerja',
            'company_name' => 'PT Nusantara Digital',
            'job_title' => 'Software Engineer',
            'relevance_level' => 5,
            'waiting_period_months' => 2,
        ]);

        $validResponse->assertRedirect(route('tracer-studies.index'));
        $followSuccess = $this->actingAs($user)->get(route('tracer-studies.index'));
        $followSuccess->assertOk();
        $followSuccess->assertSee('Tracer study berhasil disimpan.');
    }

    public function test_profile_page_contains_mobile_logout_flow(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertSee('Keluar dari Akun');
    }

    public function test_admin_login_does_not_expose_default_credentials(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertDontSee('Akun Pengelola Default');
        $response->assertDontSee('admin@alumni.test');
    }

    public function test_user_auth_card_hides_github_fb_and_admin_access_link(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Masuk dengan Google');
        $response->assertDontSee('GitHub');
        $response->assertDontSee('Facebook');
        $response->assertDontSee('Akses Pengelola Kampus');
        $response->assertDontSee('johndoe@gmail.com');
    }

    public function test_salary_validation_and_single_bound_salary_display_work_cleanly(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.jobs.store'), [
                'title' => 'Data Analyst',
                'company' => 'PT Data Nusantara',
                'location' => 'Bandar Lampung',
                'employment_type' => 'full-time',
                'salary_min' => 8000000,
                'salary_max' => 5000000,
                'description' => 'Analisis data.',
            ])
            ->assertSessionHasErrors('salary_max');

        $this->actingAs($admin)
            ->post(route('admin.jobs.store'), [
                'title' => 'Data Analyst',
                'company' => 'PT Data Nusantara',
                'location' => 'Bandar Lampung',
                'employment_type' => 'full-time',
                'salary_min' => 8000000,
                'description' => 'Analisis data.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.jobs.index'));

        $list = $this->actingAs($admin)->get(route('admin.jobs.index'));
        $list->assertOk();
        $list->assertSee('Mulai Rp 8.000.000');
        $list->assertDontSee('8.000.000 - 0');
    }

    public function test_landing_ignores_empty_company_in_employed_count_and_forgot_password_has_back_link(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $user->profile()->create(['current_company' => '']);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('data-counter-target="0"', false);

        $forgot = $this->get(route('password.request'));
        $forgot->assertOk();
        $forgot->assertSee('Kembali ke Login');
    }
}
