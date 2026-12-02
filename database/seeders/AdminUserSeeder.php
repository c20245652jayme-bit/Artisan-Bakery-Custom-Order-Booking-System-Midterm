<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) config('admin.email')));
        $password = (string) config('admin.password');

        if ($email === '' || $password === '') {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before creating the admin account.');
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = (string) config('admin.name');
        $user->password = $password;
        $user->is_admin = true;
        $user->save();
    }
}
