<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'Ruang Kelas Teori', 'location' => 'GKB', 'description' => 'Ruang kelas teori di Gedung Kuliah Bersama.'],
            ['name' => 'Ruang Kelas Teori', 'location' => 'Gedung Utama', 'description' => 'Ruang kelas teori di Gedung Utama.'],
            ['name' => 'Laboratorium Praktikum', 'location' => 'GTIL', 'description' => 'Laboratorium praktikum di Gedung Teknologi Informasi dan Lingkungan.'],
            ['name' => 'Lab Kimia TPPL', 'location' => 'GTIL', 'description' => 'Laboratorium kimia untuk kegiatan TPPL di GTIL.'],
            ['name' => 'Gedung JREM', 'location' => 'JREM', 'description' => 'Fasilitas gedung Jurusan Rekayasa Elektro dan Mekatronika.'],
            ['name' => 'Gedung Praktikum Mesin', 'location' => 'JRMIP', 'description' => 'Fasilitas praktikum mesin di area JRMIP.'],
            ['name' => 'Mushola', 'location' => 'Area Kampus PNC', 'description' => 'Fasilitas ibadah civitas akademika.'],
            ['name' => 'Ruang Dosen', 'location' => 'GTIL', 'description' => 'Ruang dosen di GTIL.'],
            ['name' => 'Ruang Dosen', 'location' => 'GKB', 'description' => 'Ruang dosen di GKB.'],
            ['name' => 'Ruang Dosen', 'location' => 'JREM', 'description' => 'Ruang dosen di JREM.'],
            ['name' => 'Ruang Dosen', 'location' => 'JRMIP', 'description' => 'Ruang dosen di JRMIP.'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name'], 'location' => $facility['location']],
                ['description' => $facility['description']]
            );
        }
    }
}
