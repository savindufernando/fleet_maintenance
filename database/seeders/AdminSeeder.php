<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($password) || $password === '') {
            throw new RuntimeException('Set valid ADMIN_EMAIL and ADMIN_PASSWORD values before seeding.');
        }

        Admin::query()->updateOrCreate(
            ['email' => $email],
            ['password' => $password],
        );
    }
}
