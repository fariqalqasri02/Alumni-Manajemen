<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:create-admin {name?} {email?} {--password=}', function (?string $name = null, ?string $email = null) {
    $name = $name ?: $this->ask('Nama Admin Fakultas');
    $email = strtolower(trim((string) ($email ?: $this->ask('Email Admin Fakultas'))));
    $password = $this->option('password') ?: $this->secret('Password Admin (minimal 8 karakter)');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Format email tidak valid.');

        return self::FAILURE;
    }

    if (strlen((string) $password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return self::FAILURE;
    }

    $user = User::firstOrNew(['email' => $email]);
    $user->forceFill([
        'name' => $name,
        'email' => $email,
        'role' => 'admin',
        'user_type' => 'alumni',
        'password' => Hash::make((string) $password),
        'email_verified_at' => $user->email_verified_at ?? now(),
    ])->save();

    $this->info("Akun administrator {$user->email} berhasil dibuat/diperbarui.");

    return self::SUCCESS;
})->purpose('Create or update a faculty administrator account');

Artisan::command('app:set-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("User dengan email {$email} tidak ditemukan.");

        return self::FAILURE;
    }

    $user->forceFill(['role' => 'admin'])->save();
    $this->info("Akun {$user->email} sekarang memiliki role administrator.");

    return self::SUCCESS;
})->purpose('Promote an existing user account to administrator role');
