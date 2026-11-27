<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pemesanan {{ $booking->kode_booking }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .tanpa-cetak { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4 tanpa-cetak">
        <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">Zoom Command Center Pemko Medan</a>
        <a href="{{ route('home') }}" class="btn btn-outline-light">Kembali ke Home</a>
    </nav>

    <div class="container mt-4 mb-5" style="max-width: 640px;">

        <div class="alert alert-success tanpa-cetak">
            Pemesanan berhasil dikirim dan menunggu verifikasi admin. Simpan kode booking Anda.
        </div>

        <div class="card">
            <div class="card-header text-center">
                <h5 class="mb-0">Struk Pemesanan Zoom Meeting</h5>
                <small>Pemerintah Kota Medan</small>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="text-muted small">Kode Booking</div>
                    <div class="fs-3 fw-bold">{{ $booking->kode_booking }}</div>
                </div>

                <table class="table table-borderless mb-0">
                    <tr>
                        <td style="width: 38%;">Perangkat Daerah</td>
                        <td>: {{ $booking->perangkatDaerah->nama }}</td>
                    </tr>
                    <tr>
                        <td>Judul Meeting</td>
                        <td>: {{ $booking->judul_meeting }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>:
                            {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d/m/Y') }}
                            -
                            {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d/m/Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td>Jam</td>
                        <td>: {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                    </tr>
                    <tr>
                        <td>Nama Pemesan</td>
                        <td>: {{ $booking->nama_pemesan }}</td>
                    </tr>
                    <tr>
                        <td>No. WhatsApp</td>
                        <td>: {{ $booking->no_whatsapp }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:
                            @if ($booking->status === 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif ($booking->status === 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu verifikasi</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-muted small text-center">
                Dicatat pada {{ $booking->created_at->format('d/m/Y H:i') }}
            </div>
        </div>

        <div class="d-flex gap-2 mt-3 tanpa-cetak">
            <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
            <a href="{{ route('booking.create') }}" class="btn btn-outline-secondary">Buat Pemesanan Lagi</a>
        </div>
    </div>

</body>
</html> 