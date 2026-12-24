<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (! $adminEmail || ! $adminPassword) {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => env('ADMIN_NAME', 'Administrator UNINUS'),
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );

        $editorEmail = env('EDITOR_EMAIL');
        $editorPassword = env('EDITOR_PASSWORD');

        if ($editorEmail && $editorPassword && $editorEmail !== $adminEmail) {
            User::updateOrCreate(
                ['email' => $editorEmail],
                [
                    'name' => env('EDITOR_NAME', 'Editor Konten UNINUS'),
                    'role' => User::ROLE_EDITOR,
                    'password' => Hash::make($editorPassword),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
