<?php

use App\Models\Admin;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Hash;

it('creates one admin using configured credentials and hashes the password', function () {
    config()->set('admin.email', 'seed-admin@example.test');
    config()->set('admin.password', 'test-password');

    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    $admin = Admin::query()->where('email', 'seed-admin@example.test')->firstOrFail();

    expect(Hash::check('test-password', $admin->password))->toBeTrue();
    $this->assertDatabaseCount('admins', 1);
    $this->assertDatabaseMissing('users', ['email' => 'seed-admin@example.test']);
});

it('fails clearly when admin credentials are not configured', function () {
    config()->set('admin.email', null);
    config()->set('admin.password', null);

    $this->expectException(RuntimeException::class);

    $this->seed(AdminSeeder::class);
});
