<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminAccount extends Command
{
    protected $signature = 'admin:create-account';

    protected $description = 'Buat atau perbarui akun admin secara interaktif tanpa menulis kata sandi ke repository';

    public function handle(): int
    {
        $name = $this->ask('Nama admin', 'Administrator');
        $email = $this->ask('Email admin');
        $password = $this->secret('Kata sandi (minimal 8 karakter)');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'max:255'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->info('Akun admin untuk '.$user->email.' berhasil disimpan.');

        return self::SUCCESS;
    }
}
