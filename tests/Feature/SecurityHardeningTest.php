<?php

namespace Tests\Feature;

use App\Models\CareerEvent;
use App\Models\EventRegistration;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
    }

    public function test_camera_avatar_rejects_svg_or_non_image_payloads_and_accepts_valid_png(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);

        $svgPayload = 'data:image/svg;base64,' . base64_encode('<svg onload="alert(1)"></svg>');
        $badResponse = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->post(route('profile.avatar.update'), ['avatar_camera' => $svgPayload]);

        $badResponse->assertRedirect(route('profile.edit'));
        $badResponse->assertSessionHasErrors('avatar_camera');
        $this->assertNull($user->fresh()->avatar);

        $fakePngPayload = 'data:image/png;base64,' . base64_encode('not-a-real-png-binary');
        $fakeResponse = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->post(route('profile.avatar.update'), ['avatar_camera' => $fakePngPayload]);

        $fakeResponse->assertRedirect(route('profile.edit'));
        $fakeResponse->assertSessionHasErrors('avatar_camera');
        $this->assertNull($user->fresh()->avatar);

        // Minimal valid 1x1 PNG binary
        $validPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );
        $goodPayload = 'data:image/png;base64,' . base64_encode($validPng);

        $goodResponse = $this->actingAs($user)
            ->post(route('profile.avatar.update'), ['avatar_camera' => $goodPayload]);

        $goodResponse->assertRedirect(route('profile.edit'));
        $goodResponse->assertSessionHasNoErrors();
        $this->assertNotNull($user->fresh()->avatar);
        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }

    public function test_logout_blocks_external_open_redirects_and_allows_internal_redirects(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $externalResponse = $this->actingAs($user)->post(route('logout'), [
            'redirect_to' => 'https://evil.example/phish',
        ]);
        $externalResponse->assertRedirect('/');

        $user2 = User::factory()->create(['role' => 'user']);
        $protocolRelativeResponse = $this->actingAs($user2)->post(route('logout'), [
            'redirect_to' => '//evil.example/phish',
        ]);
        $protocolRelativeResponse->assertRedirect('/');

        $user3 = User::factory()->create(['role' => 'user']);
        $internalResponse = $this->actingAs($user3)->post(route('logout'), [
            'redirect_to' => route('admin.login'),
        ]);
        $internalResponse->assertRedirect(route('admin.login'));
    }

    public function test_excel_export_neutralizes_formula_injection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'role' => 'user',
            'name' => '=CMD("calc")',
            'email' => 'formula@example.com',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.excel'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertSee("'=CMD(\"calc\")");
    }

    public function test_career_event_registration_enforces_published_status_and_quota(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $alumni1 = User::factory()->create(['role' => 'user']);
        $alumni2 = User::factory()->create(['role' => 'user']);

        $draftEvent = CareerEvent::create([
            'title' => 'Draft Event',
            'event_type' => 'Seminar',
            'location' => 'Aula',
            'start_at' => now()->addDays(2),
            'end_at' => now()->addDays(2)->addHours(2),
            'quota' => 10,
            'is_published' => false,
            'description' => 'Draft only.',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($alumni1)
            ->post(route('events.register', $draftEvent))
            ->assertNotFound();

        $limitedEvent = CareerEvent::create([
            'title' => 'Limited Event',
            'event_type' => 'Workshop',
            'location' => 'Lab',
            'start_at' => now()->addDays(3),
            'end_at' => now()->addDays(3)->addHours(2),
            'quota' => 1,
            'is_published' => true,
            'description' => 'Max 1 seat.',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($alumni1)
            ->post(route('events.register', $limitedEvent))
            ->assertRedirect(route('events.show', $limitedEvent))
            ->assertSessionHas('status');

        $this->actingAs($alumni2)
            ->post(route('events.register', $limitedEvent))
            ->assertRedirect(route('events.show', $limitedEvent))
            ->assertSessionHas('error');

        $this->assertSame(1, EventRegistration::where('career_event_id', $limitedEvent->id)->count());
    }

    public function test_role_cannot_be_mass_assigned_and_admin_cannot_demote_self(): void
    {
        $massAssigned = User::create([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->assertNotSame('admin', $massAssigned->fresh()->role);

        $admin = User::factory()->create(['role' => 'admin']);

        $demoteResponse = $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), ['role' => 'user']);

        $demoteResponse->assertRedirect(route('admin.users.index'));
        $demoteResponse->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_non_http_urls_are_rejected_and_admin_charts_do_not_use_external_cdn(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $alumni = User::factory()->create(['role' => 'user']);

        TracerStudy::create([
            'user_id' => $alumni->id,
            'employment_status' => 'bekerja',
            'relevance_level' => 5,
            'waiting_period_months' => 1,
            'survey_year' => now()->year,
        ]);

        $badJob = $this->actingAs($admin)->post(route('admin.jobs.store'), [
            'title' => 'Engineer',
            'company' => 'Acme',
            'location' => 'Jakarta',
            'employment_type' => 'full-time',
            'description' => 'Desc',
            'application_link' => 'ftp://files.example.com/apply',
        ]);
        $badJob->assertSessionHasErrors('application_link');

        $badProfile = $this->actingAs($alumni)->patch(route('profile.update'), [
            'name' => $alumni->name,
            'email' => $alumni->email,
            'linkedin_url' => 'ftp://linkedin.example.com/in/test',
        ]);
        $badProfile->assertSessionHasErrors('linkedin_url');

        $adminDashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminDashboard->assertOk();
        $adminDashboard->assertDontSee('cdn.jsdelivr.net/npm/chart.js');

        $adminReports = $this->actingAs($admin)->get(route('admin.reports.index'));
        $adminReports->assertOk();
        $adminReports->assertDontSee('cdn.jsdelivr.net/npm/chart.js');
    }

    public function test_admin_role_detection_and_seeder_recovery_work_reliably(): void
    {
        $mixedCaseAdmin = User::factory()->make(['role' => ' Admin ']);
        $this->assertTrue($mixedCaseAdmin->isAdmin());

        // Simulate admin@alumni.test accidentally created with role 'user' before running db:seed
        $existing = User::factory()->create([
            'email' => 'admin@alumni.test',
            'role' => 'user',
        ]);

        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertTrue($existing->fresh()->isAdmin());

        $this->post('/admin/login', [
            'email' => 'admin@alumni.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        auth()->logout();

        // Verify artisan command app:set-admin promotes any user to admin
        $promoted = User::factory()->create([
            'email' => 'custom-admin@example.com',
            'role' => 'user',
        ]);

        $this->artisan('app:set-admin', ['email' => 'custom-admin@example.com'])
            ->assertSuccessful();

        $this->assertTrue($promoted->fresh()->isAdmin());
    }

    public function test_public_registration_always_creates_regular_user_and_developer_can_create_admin(): void
    {
        $this->post('/register', [
            'name' => 'Calon Alumni',
            'email' => 'calon@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard', absolute: false));

        $registered = User::where('email', 'calon@example.com')->firstOrFail();
        $this->assertSame('user', $registered->role);
        $this->assertFalse($registered->isAdmin());

        $this->artisan('app:create-admin', [
            'name' => 'Admin Fakultas FST',
            'email' => 'admin-fst@uinril.ac.id',
            '--password' => 'RahasiaFST123!',
        ])->assertSuccessful();

        $facultyAdmin = User::where('email', 'admin-fst@uinril.ac.id')->firstOrFail();
        $this->assertSame('admin', $facultyAdmin->role);
        $this->assertTrue($facultyAdmin->isAdmin());
    }
}
