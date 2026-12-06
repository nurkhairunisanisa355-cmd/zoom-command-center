<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Zoom - Command Center Pemko Medan</title>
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
        .btn-emas { background: linear-gradient(135deg, var(--emas), var(--emas-muda)); color: var(--biru-tua); font-weight: 600; border: 0; }
        .btn-emas:hover { color: var(--biru-tua); filter: brightness(1.05); }

        /* Bagian judul */
        .hero-kecil {
            background:
                radial-gradient(circle at 80% 20%, rgba(45,140,255,.35), transparent 45%),
                linear-gradient(135deg, #08162d 0%, #12356b 100%);
            color: #fff; padding: 36px 0 80px; border-bottom: 3px solid var(--emas);
        }
        .hero-kecil .label { color: var(--emas-muda); letter-spacing: .18em; text-transform: uppercase; font-size: .75rem; font-weight: 600; }
        .hero-kecil h1 { color: #fff; font-weight: 900; font-size: 1.7rem; margin: 8px 0 8px; }
        .hero-kecil p { color: #cfdcf2; margin: 0; }

        /* Form */
        .area-form { margin-top: -50px; padding-bottom: 50px; }
        .kartu-form {
            background: #fff; border: 0; border-radius: 14px; padding: 32px;
            box-shadow: 0 8px 26px rgba(10,29,59,.14);
            border-top: 4px solid var(--emas);
        }
        .form-label { font-weight: 600; font-size: .88rem; color: var(--biru-tua); }
        .form-control, .form-select {
            border-radius: 8px; padding: 10px 14px; border-color: #d5dcea;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--emas); box-shadow: 0 0 0 .2rem rgba(201,162,39,.25);
        }
        .btn-kirim {
            background: linear-gradient(135deg, #08162d, #17386a); color: #fff;
            padding: 12px 28px; border: 0; font-weight: 600;
            border-bottom: 3px solid var(--emas);
        }
        .btn-kirim:hover { color: #fff; filter: brightness(1.15); }
        .alert { border-radius: 10px; }

        footer { background: #08162d; color: #9db4d6; border-top: 3px solid var(--emas); padding: 22px 0; font-size: .85rem; text-align: center; }

        @media (max-width: 768px) {
            .navbar-atas .merek strong { font-size: 1rem; }
            .kartu-form { padding: 22px; }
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
            <a href="{{ route('home') }}" class="btn btn-outline-light"><i class="bi bi-arrow-left me-1"></i> Kembali ke Home</a>
        </div>
    </nav>

    <section class="hero-kecil">
        <div class="container" style="max-width: 760px;">
            <div class="label">Layanan Perangkat Daerah</div>
            <h1>Form Pemesanan Zoom Meeting</h1>
            <p>Lengkapi data di bawah ini dan unggah surat permohonan dalam format PDF.</p>
        </div>
    </section>

    <div class="container area-form" style="max-width: 760px;">

        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="kartu-form">
            @csrf

            <div class="mb-3">
                <label class="form-label">Perangkat Daerah</label>
                <select name="perangkat_daerah_id" class="form-select" required>
                    <option value="">-- Pilih PD --</option>
                    @foreach ($daftarPd as $pd)
                        <option value="{{ $pd->id }}" @selected(old('perangkat_daerah_id') == $pd->id)>{{ $pd->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}" required>
                </div>
            </div>

                        <div class="row">
                @foreach (['jam_mulai' => 'Jam Mulai', 'jam_selesai' => 'Jam Selesai'] as $nama => $label)
                    @php
                        $bagian = array_pad(explode(':', (string) old($nama, '')), 2, '');
                    @endphp
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ $label }} <small class="text-muted fw-normal">(24 jam)</small></label>
                        <div class="input-group pilih-jam">
                            <select class="form-select pilih-jam-j" required>
                                <option value="">Jam</option>
                                @for ($j = 0; $j < 24; $j++)
                                    <option value="{{ sprintf('%02d', $j) }}" @selected($bagian[0] === sprintf('%02d', $j))>{{ sprintf('%02d', $j) }}</option>
                                @endfor
                            </select>
                            <span class="input-group-text">:</span>
                            <select class="form-select pilih-jam-m" required>
                                <option value="">Menit</option>
                                @for ($mnt = 0; $mnt < 60; $mnt += 5)
                                    <option value="{{ sprintf('%02d', $mnt) }}" @selected($bagian[1] === sprintf('%02d', $mnt))>{{ sprintf('%02d', $mnt) }}</option>
                                @endfor
                            </select>
                        </div>
                        <input type="hidden" name="{{ $nama }}" value="{{ old($nama) }}">
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Meeting</label>
                <input type="text" name="judul_meeting" class="form-control" value="{{ old('judul_meeting') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. WhatsApp</label>
                <input type="text" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Surat Permohonan (PDF, maks. 2 MB)</label>
                <input type="file" name="file_surat" class="form-control" accept="application/pdf" required>
            </div>

            <button type="submit" class="btn btn-kirim"><i class="bi bi-send me-1"></i> Kirim Pemesanan</button>
        </form>
    </div>

    <footer>
        &copy; {{ date('Y') }} Zoom Command Center &middot; Pemerintah Kota Medan
    </footer>
    <script src="{{ asset('js/tilt-3d.js') }}"></script>
        <script>
        // Menggabungkan pilihan Jam + Menit menjadi satu nilai 24 jam, contoh 14:30
        document.querySelectorAll('.pilih-jam').forEach(function (grup) {
            var tersembunyi = grup.parentElement.querySelector('input[type=hidden]');
            var jam = grup.querySelector('.pilih-jam-j');
            var menit = grup.querySelector('.pilih-jam-m');
            function gabung() { tersembunyi.value = (jam.value && menit.value) ? jam.value + ':' + menit.value : ''; }
            jam.addEventListener('change', function () { if (jam.value && !menit.value) menit.value = '00'; gabung(); });
            menit.addEventListener('change', gabung);
            gabung();
        });
    </script>
</body>
</html>