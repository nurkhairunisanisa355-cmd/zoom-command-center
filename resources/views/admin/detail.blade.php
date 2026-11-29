@extends('admin.layout')

@section('judul', 'Detail Pemesanan')

@section('isi')
    <h4 class="mb-4">Detail Pemesanan</h4>

    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr><th style="width: 220px;">Kode Booking</th><td>{{ $booking->kode_booking }}</td></tr>
                <tr><th>Perangkat Daerah</th><td>{{ $booking->perangkatDaerah->nama }}</td></tr>
                <tr><th>Judul Meeting</th><td>{{ $booking->judul_meeting }}</td></tr>
                <tr>
                    <th>Tanggal</th>
                    <td>
                        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d/m/Y') }}
                        @if ($booking->tanggal_selesai !== $booking->tanggal_mulai)
                            - {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d/m/Y') }}
                        @endif
                    </td>
                </tr>
                <tr><th>Jam</th><td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td></tr>
                <tr><th>Nama Pemesan</th><td>{{ $booking->nama_pemesan }}</td></tr>
                <tr><th>Nomor WhatsApp</th><td>{{ $booking->no_whatsapp }}</td></tr>
                <tr>
                    <th>Surat Permohonan</th>
                    <td>
                        @if ($adaSurat)
                            <a href="{{ route('admin.surat', $booking) }}" target="_blank" class="btn btn-outline-primary btn-sm">Buka Surat (PDF)</a>
                        @else
                            <span class="text-muted">File surat tidak tersedia.</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($booking->status === 'approved')
                            <span class="badge text-bg-success">Disetujui</span>
                        @elseif ($booking->status === 'rejected')
                            <span class="badge text-bg-danger">Ditolak</span>
                        @else
                            <span class="badge text-bg-warning">Menunggu verifikasi</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        @if ($booking->status !== 'approved')
            <form action="{{ route('admin.setujui', $booking) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Setujui</button>
            </form>
        @endif
        @if ($booking->status !== 'rejected')
            <form action="{{ route('admin.tolak', $booking) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">Tolak</button>
            </form>
        @endif
        <a href="{{ route('admin.pending') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
@endsection