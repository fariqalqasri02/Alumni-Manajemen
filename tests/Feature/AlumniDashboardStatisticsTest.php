<?php

namespace Tests\Feature;

use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlumniDashboardStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_only_working_alumni_info_and_removes_old_statistics(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'name' => 'Alumni Test',
        ]);

        // Create tracer studies
        TracerStudy::create([
            'user_id' => $user->id,
            'employment_status' => 'bekerja',
            'company_name' => 'PT Teknologi Indonesia',
            'job_title' => 'Software Engineer',
            'relevance_level' => 5,
            'survey_year' => 2024,
        ]);

        $otherUser = User::factory()->create(['role' => 'user']);
        TracerStudy::create([
            'user_id' => $otherUser->id,
            'employment_status' => 'belum_bekerja',
            'relevance_level' => 3,
            'survey_year' => 2024,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);

        // Assert working alumni info is rendered
        $response->assertSee('Jumlah Alumni yang Sudah Bekerja');
        $response->assertSee('Total Bekerja');
        $response->assertSee('1');
        $response->assertSee('Alumni');

        // Assert old statistics sections and charts are removed
        $response->assertDontSee('Statistik Tracer Study');
        $response->assertDontSee('dashboardTracerChart');
        $response->assertDontSee('Distribusi Cepat');
        $response->assertDontSee('cdn.jsdelivr.net/npm/chart.js');

        // Assert notification box is removed from dashboard surface (now lives in sidebar)
        $response->assertDontSee('id="notifikasi-section"', false);
        $response->assertDontSee('Pembaruan penting mengenai akun dan fakultas.');

        // Assert activity registration history is removed from dashboard surface
        $response->assertDontSee('Riwayat Pendaftaran Kegiatan');
    }
}
