<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Bulan pertama kalender: dari alamat ?bulan=2026-12, atau bulan ini
        try {
            $awal = $request->query('bulan')
                ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
                : now()->startOfMonth();
        } catch (\Exception $e) {
            $awal = now()->startOfMonth();
        }

        $approved = Booking::with('perangkatDaerah')
            ->where('status', 'approved')->orderBy('tanggal_mulai')->get();
        $rejected = Booking::with('perangkatDaerah')
            ->where('status', 'rejected')->orderBy('tanggal_mulai')->get();
        $pending = Booking::with('perangkatDaerah')
            ->where('status', 'pending')->orderBy('tanggal_mulai')->get();

        $jadwalApproved = $this->daftarJadwal($approved);
        $tglPending = $this->daftarJadwal($pending);

        // Dua bulan: bulan awal dan bulan sesudahnya
        $kalender = [
            $this->buatKalender($awal->copy(), $jadwalApproved, $tglPending),
            $this->buatKalender($awal->copy()->addMonth(), $jadwalApproved, $tglPending),
        ];

        $prev = $awal->copy()->subMonth()->format('Y-m');
        $next = $awal->copy()->addMonth()->format('Y-m');

        return view('home', compact('approved', 'rejected', 'pending', 'kalender', 'prev', 'next'));
    }

    // Mengubah rentang tanggal pemesanan menjadi daftar per tanggal
    // Contoh: 10 s/d 12 Nov menjadi tanggal 10, 11, dan 12
    private function daftarJadwal($bookings)
    {
        $hasil = [];
        foreach ($bookings as $b) {
            $tgl = Carbon::parse($b->tanggal_mulai);
            $akhir = Carbon::parse($b->tanggal_selesai);
            while ($tgl->lte($akhir)) {
                $hasil[$tgl->format('Y-m-d')][] =
                    substr($b->jam_mulai, 0, 5) . '-' . substr($b->jam_selesai, 0, 5) . ' ' . $b->judul_meeting;
                $tgl->addDay();
            }
        }
        return $hasil;
    }

    // Menyusun kalender satu bulan, minggu dimulai hari Senin
    private function buatKalender(Carbon $bulan, $jadwalApproved, $tglPending)
    {
        $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // Kotak kosong sebelum tanggal 1
        $sel = array_fill(0, $bulan->dayOfWeekIso - 1, null);

        for ($d = 1; $d <= $bulan->daysInMonth; $d++) {
            $tgl = $bulan->copy()->day($d)->format('Y-m-d');
            $sel[] = [
                'hari'     => $d,
                'approved' => isset($jadwalApproved[$tgl]),
                'jadwal'   => $jadwalApproved[$tgl] ?? [],
                'pending'  => isset($tglPending[$tgl]),
                'hariIni'  => $tgl === now()->format('Y-m-d'),
            ];
        }

        // Lengkapi baris terakhir sampai 7 kotak
        while (count($sel) % 7 !== 0) {
            $sel[] = null;
        }

        return [
            'judul'  => $namaBulan[$bulan->month] . ' ' . $bulan->year,
            'minggu' => array_chunk($sel, 7),
        ];
    }
}