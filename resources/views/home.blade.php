<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Zoom Meeting Command Center Pemko Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .kalender td { text-align: center; height: 52px; vertical-align: middle; }
    .kalender td.hari-approved { background-color: #198754 !important; color: #fff !important; font-weight: bold; }
    .kalender td.hari-pending { background-color: #ffc107 !important; color: #000 !important; font-weight: bold; }
    .kalender td.hari-ini { outline: 3px solid #0d6efd; outline-offset: -3px; }
    .penanda { font-size: 10px; line-height: 1; margin-top: 3px; }
    .kotak-approved { background-color: #198754; }
    .kotak-pending { background-color: #ffc107; }
</style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand mb-0 h1">Zoom Command Center Pemko Medan</span>
        <div>
            <div>
    <a href="{{ route('booking.create') }}" class="btn btn-warning me-2">Booking Zoom</a>
    <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
</div>
        </div>
    </nav>

   <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
        <a href="{{ route('home', ['bulan' => $prev]) }}" class="btn btn-outline-primary btn-sm">&laquo; Sebelumnya</a>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Bulan Ini</a>
        <a href="{{ route('home', ['bulan' => $next]) }}" class="btn btn-outline-primary btn-sm">Berikutnya &raquo;</a>
    </div>

    <div class="row mb-2">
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

    <p class="small mb-4">
        <span class="badge kotak-approved">&nbsp;&nbsp;</span> Disetujui &nbsp;
        <span class="badge kotak-pending">&nbsp;&nbsp;</span> Menunggu verifikasi &nbsp;
        <span class="badge border border-primary text-primary">&nbsp;&nbsp;</span> Hari ini
    </p>

    <h5 class="mb-3">Zoom Meeting Disetujui</h5>
    @include('partials.tabel-booking', ['data' => $approved, 'warna' => 'table-success', 'kosong' => 'Belum ada Zoom yang disetujui.'])

    <h5 class="mb-3">Zoom Meeting Ditolak</h5>
    @include('partials.tabel-booking', ['data' => $rejected, 'warna' => 'table-danger', 'kosong' => 'Belum ada pemesanan yang ditolak.'])

    <h5 class="mb-3">Pemesanan Menunggu Persetujuan Admin</h5>
    @include('partials.tabel-booking', ['data' => $pending, 'warna' => 'table-warning', 'kosong' => 'Tidak ada pemesanan pending.'])

</div>

</body>
</html>