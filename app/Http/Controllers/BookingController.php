<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create()
    {
        $daftarPd = PerangkatDaerah::orderBy('nama')->get();
        return view('booking', compact('daftarPd'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'perangkat_daerah_id' => 'required|exists:perangkat_daerah,id',
            'tanggal_mulai'       => 'required|date|after_or_equal:today',
            'tanggal_selesai'     => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai'           => 'required|date_format:H:i',
            'jam_selesai'         => 'required|date_format:H:i|after:jam_mulai',
            'judul_meeting'       => 'required|string|max:255',
            'nama_pemesan'        => 'required|string|max:255',
            'no_whatsapp'         => 'required|string|max:20',
            'file_surat'          => 'required|file|mimes:pdf|max:2048',
        ]);

        $data['file_surat'] = $request->file('file_surat')->store('surat', 'public');
        $data['kode_booking'] = 'ZM-' . strtoupper(Str::random(8));
        $data['status'] = 'pending';

        Booking::create($data);

       return redirect()->route('booking.tiket', $data['kode_booking']);
    }

        public function tiket($kode)
    {
        $booking = Booking::with('perangkatDaerah')
            ->where('kode_booking', $kode)
            ->firstOrFail();

        return view('tiket', compact('booking'));
    }
}