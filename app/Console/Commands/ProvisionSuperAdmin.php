<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProvisionSuperAdmin extends Command
{
    protected $signature = 'kajiankami:provision-super-admin {email}';

    protected $description = 'Create one active, verified Super Admin using an interactive password prompt';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah digunakan. Tidak ada perubahan akun.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama Super Admin'));
        $password = (string) $this->secret('Kata sandi');
        $confirmation = (string) $this->secret('Ulangi kata sandi');
        $validation = Validator::make(compact('name', 'email', 'password', 'confirmation'), [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(8), 'same:confirmation'],
        ]);
        if ($validation->fails()) {
            $this->error('Input tidak valid. Akun tidak dibuat.');
            return self::FAILURE;
        }

        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $user->role = UserRole::SuperAdmin;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();
        $this->info('Super Admin dibuat.');

        return self::SUCCESS;
    }
}
