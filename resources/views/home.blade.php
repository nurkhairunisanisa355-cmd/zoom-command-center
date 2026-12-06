<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Zoom Meeting Command Center Pemko Medan</title>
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
        .btn-emas { background: linear-gradient(135deg, var(--emas), var(--emas-muda)); color: var(--biru-tua); font-weight: 600; border: 0; }
        .btn-emas:hover { color: var(--biru-tua); filter: brightness(1.05); }
        .btn { border-radius: 8px; font-weight: 500; }

        /* Bagian sambutan */
        .hero {
            background:
                radial-gradient(circle at 80% 20%, rgba(45,140,255,.35), transparent 45%),
                linear-gradient(135deg, #08162d 0%, #12356b 100%);
            color: #fff; padding: 56px 0 90px; border-bottom: 3px solid var(--emas);
        }
        .hero .label { color: var(--emas-muda); letter-spacing: .18em; text-transform: uppercase; font-size: .78rem; font-weight: 600; }
        .hero h1 { color: #fff; font-weight: 900; font-size: 2.1rem; margin: 10px 0 14px; }
        .hero p { color: #cfdcf2; max-width: 620px; margin-bottom: 0; }

        .area-utama { margin-top: -50px; padding-bottom: 40px; }

        /* Kalender */
        .kartu-panel { background: #fff; border-radius: 14px; box-shadow: 0 8px 26px rgba(10,29,59,.12); padding: 20px; margin-bottom: 24px; }
        .card { border: 0; border-radius: 12px; box-shadow: 0 4px 16px rgba(10,29,59,.10); overflow: hidden; }
        .card-header { background: linear-gradient(90deg, var(--biru-tua), #17386a); color: #fff; font-family: 'Merriweather', serif; border-bottom: 3px solid var(--emas); }
        .kalender td { text-align: center; height: 52px; vertical-align: middle; }
        .kalender td.hari-approved { background-color: #198754 !important; color: #fff !important; font-weight: bold; }
        .kalender td.hari-pending { background-color: #ffc107 !important; color: #000 !important; font-weight: bold; }
        .kalender td.hari-ini { outline: 3px solid #1d4ed8; outline-offset: -3px; }
        .penanda { font-size: 10px; line-height: 1; margin-top: 3px; }
        .kotak-approved { background-color: #198754; }
        .kotak-pending { background-color: #ffc107; }

        /* Judul bagian */
        .area-utama h5 { position: relative; padding-bottom: 10px; margin: 32px 0 20px !important; font-weight: 700; }
        .area-utama h5::after { content: ""; position: absolute; left: 0; bottom: 0; width: 56px; height: 3px; background: var(--emas); border-radius: 2px; }

        /* Tabel dari partials.tabel-booking */
        .area-utama .table { border-radius: 12px; overflow: hidden; box-shadow: 0 6px 22px rgba(10,29,59,.10); background: #fff; }
        .area-utama .table > :not(caption) > * > * { padding: 14px 16px; border-color: #eef1f7; }
        .area-utama .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 600; }
        .area-utama .table-bordered { border: 0; }
        .badge { padding: 7px 12px; border-radius: 20px; font-weight: 600; }

        footer { background: #08162d; color: #9db4d6; border-top: 3px solid var(--emas); padding: 22px 0; font-size: .85rem; text-align: center; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 1.5rem; }
            .navbar-atas .merek strong { font-size: 1rem; }
        }
    </style>
        <link href="{{ asset('css/tema-3d.css') }}" rel="stylesheet">
</head>

<body>

    <nav class="navbar-atas">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="merek">
                <img src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
                <strong>Pemerintah Kota Medan</strong>
            </a>
            <div>
                <a href="{{ route('booking.create') }}" class="btn btn-emas me-2"><i class="bi bi-camera-video me-1"></i> Booking Zoom</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="label">Portal Layanan Resmi</div>
            <h1>Zoom Meeting Command Center<br>Pemerintah Kota Medan</h1>
            <p>Ajukan pemesanan Zoom Meeting untuk kegiatan Perangkat Daerah, pantau jadwal yang sudah disetujui, dan lihat status pemesanan Anda.</p>
        </div>
    </section>

    <div class="container area-utama">

        <div class="kartu-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('home', ['bulan' => $prev]) }}" class="btn btn-outline-primary btn-sm">&laquo; Sebelumnya</a>
                <a href="{{ route('home', ['bulan' => $next]) }}" class="btn btn-outline-primary btn-sm">Berikutnya &raquo;</a>
            </div>

            <div class="row">
                @foreach ($kalender as $k)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-header text-center fw-bold">{{ $k['judul'] }}</div>
                            <table class="table table-bordered mb-0 kalender">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th>
                                        <th>Jum</th><th class="text-danger">Sab</th><th class="text-danger">Min</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($k['minggu'] as $minggu)
                                        <tr>
                                            @foreach ($minggu as $sel)
                                                @if ($sel === null)
                                                    <td></td>
                                                @else
                                                    <td class="{{ $sel['approved'] ? 'hari-approved' : ($sel['pending'] ? 'hari-pending' : '') }} {{ $sel['hariIni'] ? 'hari-ini' : '' }}"
                                                        @if ($sel['approved']) title="{{ implode("\n", $sel['jadwal']) }}" @endif>
                                                        {{ $sel['hari'] }}
                                                        @if ($sel['approved'])
                                                            <div class="penanda">● {{ count($sel['jadwal']) }} Zoom</div>
                                                        @endif
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="small mb-0">
                <span class="badge kotak-approved">&nbsp;&nbsp;</span> Disetujui &nbsp;
                <span class="badge kotak-pending">&nbsp;&nbsp;</span> Menunggu verifikasi &nbsp;
                <span class="badge border border-primary text-primary">&nbsp;&nbsp;</span> Hari ini
            </p>
        </div>

        <h5>Zoom Meeting Disetujui</h5>
        @include('partials.tabel-booking', ['data' => $approved, 'warna' => 'table-success', 'kosong' => 'Belum ada Zoom yang disetujui.'])

        <h5>Zoom Meeting Ditolak</h5>
        @include('partials.tabel-booking', ['data' => $rejected, 'warna' => 'table-danger', 'kosong' => 'Belum ada pemesanan yang ditolak.'])

        <h5>Pemesanan Menunggu Persetujuan Admin</h5>
        @include('partials.tabel-booking', ['data' => $pending, 'warna' => 'table-warning', 'kosong' => 'Tidak ada pemesanan pending.'])

    </div>

    <footer>
        &copy; {{ date('Y') }} Zoom Command Center &middot; Pemerintah Kota Medan
    </footer>
    <script src="{{ asset('js/tilt-3d.js') }}"></script>
    
</body>
</html>