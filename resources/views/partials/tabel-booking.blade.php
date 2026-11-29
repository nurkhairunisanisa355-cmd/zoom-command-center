<div class="table-responsive mb-5">
    <table class="table table-bordered bg-white mb-0">
        <thead class="{{ $warna }}">
            <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>PD</th>
                <th>Judul Meeting</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $b)
                <tr>
                    <td>
                        {{ \Carbon\Carbon::parse($b->tanggal_mulai)->format('d/m/Y') }}
                        @if (\Carbon\Carbon::parse($b->tanggal_selesai)->ne(\Carbon\Carbon::parse($b->tanggal_mulai)))
                            - {{ \Carbon\Carbon::parse($b->tanggal_selesai)->format('d/m/Y') }}
                        @endif
                    </td>
                    <td>{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }}</td>
                    <td>{{ $b->perangkatDaerah->nama }}</td>
                    <td>{{ $b->judul_meeting }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">{{ $kosong }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>