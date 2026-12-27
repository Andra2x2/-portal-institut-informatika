<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun admin awal dari variabel lingkungan (ADMIN_EMAIL, ADMIN_PASSWORD,
 * ADMIN_NAME). Tidak ada kredensial bawaan yang ditulis di repository.
 * Alternatif tanpa .env: jalankan `php artisan admin:create-account`.
 */
class AdminAccountSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('Akun admin dilewati: atur ADMIN_EMAIL dan ADMIN_PASSWORD di .env atau jalankan php artisan admin:create-account.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->command?->info('Akun admin dari konfigurasi lingkungan berhasil dibuat/diperbarui.');
    }
}
