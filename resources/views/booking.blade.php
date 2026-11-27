<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Zoom - Command Center Pemko Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">Zoom Command Center Pemko Medan</a>
        <a href="{{ route('home') }}" class="btn btn-outline-light">Kembali ke Home</a>
    </nav>

    <div class="container mt-4 mb-5" style="max-width: 720px;">
        <h4 class="mb-3">Form Pemesanan Zoom Meeting</h4>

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

        <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="card card-body">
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
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}" required>
                </div>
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

            <div class="mb-3">
                <label class="form-label">Surat Permohonan (PDF, maks. 2 MB)</label>
                <input type="file" name="file_surat" class="form-control" accept="application/pdf" required>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pemesanan</button>
        </form>
    </div>

</body>
</html>