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

        foreach ($daftar as $nama) {
            PerangkatDaerah::create(['nama' => $nama]);
        }
    }
}