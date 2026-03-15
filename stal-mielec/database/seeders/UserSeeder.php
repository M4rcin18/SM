<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // In production, set ADMIN_EMAIL and ADMIN_PASSWORD in .env
        // In development, falls back to 'password' — CHANGE THIS before going live
        $adminPassword = env('ADMIN_PASSWORD');

        if (app()->isProduction() && empty($adminPassword)) {
            throw new \RuntimeException(
                'ADMIN_PASSWORD must be set in .env before seeding in production.'
            );
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@stal-mielec.pl')],
            [
                'name'     => 'Administrator',
                'password' => Hash::make($adminPassword ?? 'password'),
                'role'     => 'admin',
            ]
        );

        // Editor account — dev only, not created in production
        if (!app()->isProduction()) {
            User::updateOrCreate(
                ['email' => 'editor@stal-mielec.pl'],
                [
                    'name'     => 'Editor',
                    'password' => Hash::make('password'),
                    'role'     => 'editor',
                ]
            );
        }
    }
}
