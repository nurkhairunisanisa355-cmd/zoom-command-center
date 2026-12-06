<?php

namespace Database\Seeders;

use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'Dinas Komunikasi dan Informatika',
            'Dinas Pendidikan',
            'Dinas Kesehatan',
            'Badan Perencanaan Pembangunan Daerah',
            'Sekretariat Daerah',
        ];

        // firstOrCreate: db:seed bisa dijalankan ulang tanpa menggandakan data
        foreach ($daftar as $nama) {
            PerangkatDaerah::firstOrCreate(['nama' => $nama]);
        }
    }
}