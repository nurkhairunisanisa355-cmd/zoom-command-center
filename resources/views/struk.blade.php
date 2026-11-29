<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pemesanan {{ $booking->kode_booking }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --biru-tua: #0a1d3b;
            --emas: #c9a227;
            --emas-muda: #e8d28a;
        }
        body {
            font-family: 'Inter', sans-serif;
            color: #1f2937;
            background-color: #e9eef7;
            background-image:
                radial-gradient(circle at 15% 10%, rgba(29,78,216,.10), transparent 40%),
                radial-gradient(circle at 85% 90%, rgba(201,162,39,.12), transparent 40%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cpath d='M24 0L48 24L24 48L0 24Z' fill='none' stroke='%230a1d3b' stroke-opacity='.045' stroke-width='1'/%3E%3C/svg%3E");
            background-attachment: fixed;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Merriweather', serif; color: var(--biru-tua); }

        /* Bilah atas */
        .navbar-atas {
            background: linear-gradient(90deg, #08162d 0%, #0f2a52 100%);
            border-bottom: 3px solid var(--emas);
            padding: 12px 0;
        }
        .navbar-atas .merek { display: flex; align-items: center; gap: 14px; color: #fff; text-decoration: none; }
        .navbar-atas .merek img { height: 52px; width: auto; }
        .navbar-atas .merek strong { font-family: 'Merriweather', serif; font-size: 1.15rem; }
        .btn { border-radius: 8px; font-weight: 500; }

        /* Struk */
        .area-struk { padding-top: 32px; padding-bottom: 50px; }
        .alert { border-radius: 10px; }
        .kartu-struk {
            background: #fff; border: 0; border-radius: 14px; overflow: hidden;
            box-shadow: 0 8px 26px rgba(10,29,59,.14);
            border-top: 4px solid var(--emas);
        }
        .kepala-struk {
            background: linear-gradient(135deg, #08162d 0%, #12356b 100%);
            color: #fff; text-align: center; padding: 22px 20px;
            border-bottom: 3px solid var(--emas);
        }
        .kepala-struk img { height: 56px; width: auto; margin-bottom: 10px; }
        .kepala-struk h5 { color: #fff; font-weight: 700; margin: 0 0 4px; }
        .kepala-struk small { color: var(--emas-muda); letter-spacing: .14em; text-transform: uppercase; font-size: .72rem; }

        .kotak-kode {
            background: #faf6e6; border: 2px dashed var(--emas); border-radius: 12px;
            padding: 14px; text-align: center; margin-bottom: 20px;
        }
        .kotak-kode .teks { color: #6b5b1f; font-size: .8rem; letter-spacing: .08em; text-transform: uppercase; }
        .kotak-kode .kode { font-family: 'Merriweather', serif; font-size: 1.9rem; font-weight: 900; color: var(--biru-tua); letter-spacing: .04em; }

        .tabel-struk td { padding: 10px 6px; border-bottom: 1px solid #eef1f7; }
        .tabel-struk tr:last-child td { border-bottom: 0; }
        .tabel-struk td:first-child { color: #6b7280; font-weight: 500; }
        .badge { padding: 7px 12px; border-radius: 20px; font-weight: 600; }
        .kaki-struk { background: #f6f1df; color: #6b5b1f; text-align: center; font-size: .82rem; padding: 12px; border-top: 1px solid #eadfb5; }

        .btn-emas { background: linear-gradient(135deg, var(--emas), var(--emas-muda)); color: var(--biru-tua); font-weight: 600; border: 0; }
        .btn-emas:hover { color: var(--biru-tua); filter: brightness(1.05); }

        footer { background: #08162d; color: #9db4d6; border-top: 3px solid var(--emas); padding: 22px 0; font-size: .85rem; text-align: center; }

        @media (max-width: 768px) {
            .navbar-atas .merek strong { font-size: 1rem; }
        }

        @media print {
            .tanpa-cetak { display: none !important; }
            body { background: #fff !important; }
            .kartu-struk { box-shadow: none; border: 1px solid #ccc; }
            .kepala-struk { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <nav class="navbar-atas tanpa-cetak">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="merek">
                <img src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
                <strong>Pemerintah Kota Medan</strong>
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-light"><i class="bi bi-arrow-left me-1"></i> Kembali ke Home</a>
        </div>
    </nav>

    <div class="container area-struk" style="max-width: 680px;">

        <div class="alert alert-success tanpa-cetak">
            <i class="bi bi-check-circle-fill me-1"></i>
            Pemesanan berhasil dikirim dan menunggu verifikasi admin. Simpan kode booking Anda.
        </div>

        <div class="kartu-struk">
            <div class="kepala-struk">
                <img src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
                <h5>Struk Pemesanan Zoom Meeting</h5>
                <small>Pemerintah Kota Medan</small>
            </div>

            <div class="p-4">
                <div class="kotak-kode">
                    <div class="teks">Kode Booking</div>
                    <div class="kode">{{ $booking->kode_booking }}</div>
                </div>

                <table class="table table-borderless mb-0 tabel-struk">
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

            <div class="kaki-struk">
                Dicatat pada {{ $booking->created_at->format('d/m/Y H:i') }}
            </div>
        </div>

        <div class="d-flex gap-2 mt-3 tanpa-cetak">
            <button onclick="window.print()" class="btn btn-emas"><i class="bi bi-printer me-1"></i> Cetak Struk</button>
            <a href="{{ route('booking.create') }}" class="btn btn-outline-secondary">Buat Pemesanan Lagi</a>
        </div>
    </div>

    <footer class="tanpa-cetak">
        &copy; {{ date('Y') }} Zoom Command Center &middot; Pemerintah Kota Medan
    </footer>

</body>
</html>