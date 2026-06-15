<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin LaporKampus',
                'nim' => null,
                'email' => 'admin@pnc.ac.id',
                'role' => 'admin',
            ],
            [
                'name' => 'Maintenance Elektronik',
                'nim' => null,
                'email' => 'maintenance.elektronik@pnc.ac.id',
                'role' => 'maintenance',
            ],
            [
                'name' => 'Maintenance Infrastruktur',
                'nim' => null,
                'email' => 'maintenance.infrastruktur@pnc.ac.id',
                'role' => 'maintenance',
            ],
            [
                'name' => 'Maintenance Kebersihan',
                'nim' => null,
                'email' => 'maintenance.kebersihan@pnc.ac.id',
                'role' => 'maintenance',
            ],
            [
                'name' => 'Maintenance Jaringan',
                'nim' => null,
                'email' => 'maintenance.jaringan@pnc.ac.id',
                'role' => 'maintenance',
            ],
            [
                'name' => 'Maintenance Keamanan',
                'nim' => null,
                'email' => 'maintenance.keamanan@pnc.ac.id',
                'role' => 'maintenance',
            ],
            [
                'name' => 'Staff Akademik PNC',
                'nim' => 'STF001',
                'email' => 'staff@pnc.ac.id',
                'role' => 'user',
            ],
            [
                'name' => 'Dosen PNC',
                'nim' => 'DSN001',
                'email' => 'dosen@pnc.ac.id',
                'role' => 'user',
            ],
            [
                'name' => 'Mahasiswa PNC',
                'nim' => 'MHS001',
                'email' => 'mahasiswa@pnc.ac.id',
                'role' => 'user',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'nim' => $user['nim'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
