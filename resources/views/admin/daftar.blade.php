@extends('admin.layout')

@section('judul', $judul)

@section('isi')
    <h4 class="mb-4">{{ $judul }}</h4>

    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="{{ $status === 'approved' ? 'table-success' : ($status === 'rejected' ? 'table-danger' : 'table-warning') }}">
                <tr>
                    <th>Kode</th>
                    <th>PD</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Judul Meeting</th>
                    <th>Pemesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $b)
                    <tr>
                        <td>{{ $b->kode_booking }}</td>
                        <td>{{ $b->perangkatDaerah->nama }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($b->tanggal_mulai)->format('d/m/Y') }}
                            @if ($b->tanggal_selesai !== $b->tanggal_mulai)
                                - {{ \Carbon\Carbon::parse($b->tanggal_selesai)->format('d/m/Y') }}
                            @endif
                        </td>
                        <td>{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }}</td>
                        <td>{{ $b->judul_meeting }}</td>
                        <td>{{ $b->nama_pemesan }}</td>
                        <td>
                            <a href="{{ route('admin.detail', $b) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection