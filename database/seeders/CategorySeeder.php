<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $maintenanceUsers = User::whereIn('email', [
            'maintenance.elektronik@pnc.ac.id',
            'maintenance.infrastruktur@pnc.ac.id',
            'maintenance.kebersihan@pnc.ac.id',
            'maintenance.jaringan@pnc.ac.id',
            'maintenance.keamanan@pnc.ac.id',
        ])->get()->keyBy('email');

        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Kerusakan perangkat elektronik seperti LCD, proyektor, AC, kipas, dan stop kontak.',
                'maintenance_email' => 'maintenance.elektronik@pnc.ac.id',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Kerusakan meja, kursi, lemari, papan tulis, dan perlengkapan ruang.',
                'maintenance_email' => 'maintenance.infrastruktur@pnc.ac.id',
            ],
            [
                'name' => 'Infrastruktur',
                'description' => 'Kerusakan bangunan, plafon, pintu, jendela, lantai, atap, dan saluran air.',
                'maintenance_email' => 'maintenance.infrastruktur@pnc.ac.id',
            ],
            [
                'name' => 'Kebersihan',
                'description' => 'Masalah kebersihan kelas, toilet, tempat sampah, dan area umum kampus.',
                'maintenance_email' => 'maintenance.kebersihan@pnc.ac.id',
            ],
            [
                'name' => 'Internet',
                'description' => 'Gangguan wifi, jaringan laboratorium, akses internet, dan perangkat jaringan.',
                'maintenance_email' => 'maintenance.jaringan@pnc.ac.id',
            ],
            [
                'name' => 'Keamanan',
                'description' => 'Masalah kunci, CCTV, penerangan area luar, pagar, dan fasilitas keamanan.',
                'maintenance_email' => 'maintenance.keamanan@pnc.ac.id',
            ],
            [
                'name' => 'Air dan Sanitasi',
                'description' => 'Kerusakan kran, wastafel, toilet, saluran air, dan instalasi sanitasi.',
                'maintenance_email' => 'maintenance.kebersihan@pnc.ac.id',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'maintenance_user_id' => $maintenanceUsers->get($category['maintenance_email'])?->id,
                ]
            );
        }
    }
}
