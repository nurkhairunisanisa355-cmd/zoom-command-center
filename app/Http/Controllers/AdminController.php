<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlah = [
            'pending'  => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];

        $terbaru = Booking::with('perangkatDaerah')->latest()->take(5)->get();

        return view('admin.dashboard', compact('jumlah', 'terbaru'));
    }

    public function pending()
    {
        return $this->daftar('pending', 'Menunggu Verifikasi');
    }

    public function disetujui()
    {
        return $this->daftar('approved', 'Zoom Disetujui');
    }

    public function ditolak()
    {
        return $this->daftar('rejected', 'Zoom Ditolak');
    }

    public function detail(Booking $booking)
    {
        $booking->load('perangkatDaerah');
        $adaSurat = Storage::disk('public')->exists($booking->file_surat);

        return view('admin.detail', compact('booking', 'adaSurat'));
    }

    public function surat(Booking $booking)
    {
        abort_unless(Storage::disk('public')->exists($booking->file_surat), 404, 'File surat tidak ditemukan.');

        return Storage::disk('public')->response($booking->file_surat);
    }

    public function setujui(Booking $booking)
    {
        $booking->update(['status' => 'approved']);
        return redirect()->route('admin.detail', $booking);
    }

    public function tolak(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return redirect()->route('admin.detail', $booking);
    }

    private function daftar($status, $judul)
    {
        $data = Booking::with('perangkatDaerah')
            ->where('status', $status)
            ->orderBy('tanggal_mulai')
            ->get();

        return view('admin.daftar', compact('data', 'judul', 'status'));
    }
}