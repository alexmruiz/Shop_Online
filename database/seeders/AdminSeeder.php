<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create or update the production administrator.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (
            ! is_string($email)
            || trim($email) === ''
            || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($password)
            || $password === ''
        ) {
            throw new RuntimeException(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be set to seed the administrator.'
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrador',
                'password' => Hash::make($password),
                'role' => 'admin',
            ],
        );
    }
}
