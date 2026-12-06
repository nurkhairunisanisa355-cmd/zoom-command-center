@extends('admin.layout')

@section('judul', 'Dashboard')

@section('isi')
    <h4 class="mb-4">Dashboard</h4>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-bg-warning"data-tilt="6"><div class="card-body">
                <div>Menunggu verifikasi</div>
                <div class="fs-2 fw-bold">{{ $jumlah['pending'] }}</div>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-bg-success"data-tilt="6"><div class="card-body">
                <div>Disetujui</div>
                <div class="fs-2 fw-bold">{{ $jumlah['approved'] }}</div>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-bg-danger"data-tilt="6"><div class="card-body">
                <div>Ditolak</div>
                <div class="fs-2 fw-bold">{{ $jumlah['rejected'] }}</div>
            </div></div>
        </div>
    </div>

    <h6>Pemesanan Terbaru</h6>
    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr><th>Kode</th><th>PD</th><th>Judul</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($terbaru as $b)
                <tr>
                    <td>{{ $b->kode_booking }}</td>
                    <td>{{ $b->perangkatDaerah->nama }}</td>
                    <td>{{ $b->judul_meeting }}</td>
                    <td>{{ $b->status }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada pemesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection