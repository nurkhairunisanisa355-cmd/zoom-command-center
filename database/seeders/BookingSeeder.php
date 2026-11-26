<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_booking' => 'ZM-CONTOH1', 'perangkat_daerah_id' => 1, 'tanggal_mulai' => '2026-12-03', 'tanggal_selesai' => '2026-12-03',
             'jam_mulai' => '09:00', 'jam_selesai' => '11:00', 'judul_meeting' => 'Rapat Koordinasi Smart City',
             'nama_pemesan' => 'Contoh Pemesan 1', 'no_whatsapp' => '081234567890', 'file_surat' => 'contoh.pdf', 'status' => 'approved'],
            ['kode_booking' => 'ZM-CONTOH2', 'perangkat_daerah_id' => 2, 'tanggal_mulai' => '2026-12-05', 'tanggal_selesai' => '2026-12-05',
             'jam_mulai' => '13:00', 'jam_selesai' => '15:00', 'judul_meeting' => 'Sosialisasi Kurikulum',
             'nama_pemesan' => 'Contoh Pemesan 2', 'no_whatsapp' => '081298765432', 'file_surat' => 'contoh.pdf', 'status' => 'pending'],
            ['kode_booking' => 'ZM-CONTOH3', 'perangkat_daerah_id' => 3, 'tanggal_mulai' => '2026-12-08', 'tanggal_selesai' => '2026-12-08',
             'jam_mulai' => '10:00', 'jam_selesai' => '12:00', 'judul_meeting' => 'Evaluasi Program Kesehatan',
             'nama_pemesan' => 'Contoh Pemesan 3', 'no_whatsapp' => '081211112222', 'file_surat' => 'contoh.pdf', 'status' => 'rejected'],
        ];

        foreach ($data as $item) {
            Booking::create($item);
        }
    }
}