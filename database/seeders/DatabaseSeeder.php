<?php

namespace Database\Seeders;

use App\Models\CareerEvent;
use App\Models\JobVacancy;
use App\Models\SystemNotification;
use App\Models\TracerStudy;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@alumni.test']);
        if (! $admin->exists) {
            $admin->forceFill([
                'name' => 'Admin Alumni',
                'role' => 'admin',
                'user_type' => 'alumni',
                'nim' => 'ADM001',
                'password' => Hash::make('password'),
            ])->save();
        } elseif (! $admin->isAdmin()) {
            $admin->forceFill(['role' => 'admin'])->save();
        }

        $user = User::firstOrNew(['email' => 'user@alumni.test']);
        if (! $user->exists) {
            $user->forceFill([
                'name' => 'User Alumni',
                'role' => 'user',
                'user_type' => 'alumni',
                'nim' => '202012345',
                'password' => Hash::make('password'),
            ])->save();
        }

        UserProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'study_program' => 'Sistem Informasi',
                'graduation_year' => 2022,
                'skills' => 'Leadership, pelaporan, komunikasi',
            ]
        );

        UserProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'study_program' => 'Teknik Informatika',
                'graduation_year' => 2024,
                'skills' => 'Laravel, PHP, MySQL',
            ]
        );

        JobVacancy::firstOrCreate(
            ['title' => 'Backend Developer Laravel'],
            [
                'company' => 'PT Mitra Karier Digital',
                'location' => 'Jakarta',
                'employment_type' => 'full-time',
                'salary_min' => 6000000,
                'salary_max' => 9000000,
                'deadline' => now()->addDays(30),
                'is_published' => true,
                'description' => 'Membangun dan memelihara aplikasi web berbasis Laravel.',
                'requirements' => 'Menguasai PHP, Laravel, REST API, dan basis data relasional.',
                'application_link' => 'https://example.com/jobs/backend-laravel',
                'created_by' => $admin->id,
            ]
        );

        CareerEvent::firstOrCreate(
            ['title' => 'Seminar Persiapan Karier 2026'],
            [
                'event_type' => 'Seminar',
                'location' => 'Aula Fakultas Saintek',
                'start_at' => now()->addDays(5)->setHour(9)->setMinute(0),
                'end_at' => now()->addDays(5)->setHour(12)->setMinute(0),
                'quota' => 150,
                'is_published' => true,
                'description' => 'Seminar pengembangan karier terpadu untuk mahasiswa tingkat akhir dan alumni FST UIN Raden Intan Lampung bersama praktisi industri.',
                'created_by' => $admin->id,
            ]
        );

        CareerEvent::firstOrCreate(
            ['title' => 'Workshop AI & Data Engineering'],
            [
                'event_type' => 'Workshop',
                'location' => 'Laboratorium Komputer Terpadu',
                'start_at' => now()->addDays(10)->setHour(13)->setMinute(30),
                'end_at' => now()->addDays(10)->setHour(16)->setMinute(30),
                'quota' => 50,
                'is_published' => true,
                'description' => 'Pelatihan intensif pemodelan data science dan rekayasa data cloud untuk akselerasi karier lulusan.',
                'created_by' => $admin->id,
            ]
        );

        CareerEvent::firstOrCreate(
            ['title' => 'Webinar Alumni Talk Series 1 (Telah Lewat)'],
            [
                'event_type' => 'Webinar',
                'location' => 'Zoom Meeting',
                'start_at' => now()->subDays(3)->setHour(10)->setMinute(0),
                'end_at' => now()->subDays(3)->setHour(12)->setMinute(0),
                'quota' => 100,
                'is_published' => true,
                'description' => 'Kegiatan webinar yang telah selesai dilaksanakan pada periode sebelumnya.',
                'created_by' => $admin->id,
            ]
        );

        TracerStudy::firstOrCreate(
            ['user_id' => $user->id, 'survey_year' => now()->year],
            [
                'employment_status' => 'bekerja',
                'company_name' => 'PT Solusi Digital',
                'job_title' => 'Junior Backend Developer',
                'relevance_level' => 4,
                'waiting_period_months' => 2,
                'salary' => 6500000,
                'feedback' => 'Kurikulum cukup relevan untuk kebutuhan kerja.',
            ]
        );

        SystemNotification::create([
            'title' => 'Selamat datang di portal alumni',
            'message' => 'Gunakan dashboard untuk melihat lowongan terbaru dan kegiatan karier.',
            'type' => 'system',
            'published_at' => now(),
        ]);
    }
}
