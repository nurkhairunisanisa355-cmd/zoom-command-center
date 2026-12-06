<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Zoom {{ $booking->kode_booking }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --biru-tua: #0a1d3b; --emas: #c9a227; --emas-muda: #e8d28a; --emas-tua: #a8861b; }
        body {
            font-family: 'Inter', sans-serif; color: #1f2937; background-color: #e9eef7;
            background-image:
                radial-gradient(circle at 15% 10%, rgba(29,78,216,.10), transparent 40%),
                radial-gradient(circle at 85% 90%, rgba(201,162,39,.12), transparent 40%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cpath d='M24 0L48 24L24 48L0 24Z' fill='none' stroke='%230a1d3b' stroke-opacity='.045' stroke-width='1'/%3E%3C/svg%3E");
            background-attachment: fixed;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Merriweather', serif; color: var(--biru-tua); }

        .navbar-atas { background: linear-gradient(90deg, #08162d 0%, #0f2a52 100%); border-bottom: 3px solid var(--emas); padding: 12px 0; }
        .navbar-atas .merek { display: flex; align-items: center; gap: 14px; color: #fff; text-decoration: none; }
        .navbar-atas .merek img { height: 52px; width: auto; }
        .navbar-atas .merek strong { font-family: 'Merriweather', serif; font-size: 1.15rem; }
        .btn { border-radius: 8px; font-weight: 500; }
        .btn-emas { background: linear-gradient(135deg, var(--emas), var(--emas-muda)); color: var(--biru-tua); font-weight: 600; border: 0; }
        .btn-emas:hover { color: var(--biru-tua); }
        footer { background: #08162d; color: #9db4d6; border-top: 3px solid var(--emas); padding: 22px 0; font-size: .85rem; text-align: center; }

        /* ===================== TIKET ===================== */
        .area-tiket { padding: 34px 12px 56px; }
        .tiket-3d { perspective: 1400px; max-width: 880px; margin: 0 auto; }
        .tiket-miring { position: relative; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
        .tiket-bayangan { filter: drop-shadow(0 2px 2px rgba(6,18,38,.18)) drop-shadow(0 14px 18px rgba(6,18,38,.20)) drop-shadow(0 36px 40px rgba(6,18,38,.22)); }

        .tiket {
            --stub-w: 250px; --notch: 16px;
            position: relative; display: flex; overflow: hidden; border-radius: 18px;
            background: #fff;
            -webkit-mask: radial-gradient(circle var(--notch) at calc(100% - var(--stub-w)) 0, #0000 97%, #000) ,
                          radial-gradient(circle var(--notch) at calc(100% - var(--stub-w)) 100%, #0000 97%, #000);
            -webkit-mask-composite: source-in;
            mask: radial-gradient(circle var(--notch) at calc(100% - var(--stub-w)) 0, #0000 97%, #000) intersect,
                  radial-gradient(circle var(--notch) at calc(100% - var(--stub-w)) 100%, #0000 97%, #000);
            mask-composite: intersect;
        }
        .tiket::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 5;
            background: radial-gradient(circle at var(--kilau-x, 30%) var(--kilau-y, 0%), rgba(255,255,255,.38), transparent 45%);
            mix-blend-mode: soft-light;
        }

        /* --- Bagian utama --- */
        .tiket-utama { flex: 1; min-width: 0; display: flex; flex-direction: column; background:
            linear-gradient(180deg, rgba(255,255,255,.9), rgba(250,246,230,.6)), #fff; }
        .tiket-kepala {
            display: flex; align-items: center; gap: 16px; padding: 20px 28px; color: #fff;
            background: linear-gradient(180deg, rgba(255,255,255,.10), rgba(255,255,255,0) 50%), linear-gradient(120deg, #08162d 0%, #12356b 100%);
            border-bottom: 3px solid var(--emas); position: relative;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.15);
        }
        .tiket-kepala img { height: 54px; width: auto; filter: drop-shadow(0 3px 3px rgba(0,0,0,.4)); }
        .tiket-kepala .label { color: var(--emas-muda); letter-spacing: .22em; font-size: .68rem; text-transform: uppercase; font-weight: 600; }
        .tiket-kepala .judul-tiket { font-family: 'Merriweather', serif; font-weight: 900; font-size: 1.3rem; color: #fff; line-height: 1.2; text-shadow: 0 2px 6px rgba(0,0,0,.4); }
        .tiket-kepala .logo-zoom { margin-left: auto; font-size: 2rem; color: var(--emas-muda); text-shadow: 0 3px 8px rgba(0,0,0,.45); }

        .tiket-isi { padding: 24px 28px 20px; flex: 1; }
        .tiket-acara-label { font-size: .68rem; letter-spacing: .2em; text-transform: uppercase; color: #8a7420; font-weight: 600; }
        .tiket-acara { font-family: 'Merriweather', serif; font-weight: 900; font-size: 1.55rem; line-height: 1.25; color: var(--biru-tua); margin: 4px 0 18px; overflow-wrap: anywhere; }
        .tiket-data { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px 22px; }
        .tiket-data .k { font-size: .66rem; letter-spacing: .14em; text-transform: uppercase; color: #8a7420; font-weight: 600; }
        .tiket-data .v { font-weight: 600; color: #1f2937; overflow-wrap: anywhere; }
        .tiket-data .penuh { grid-column: 1 / -1; }
        .tiket-catatan { margin-top: 18px; padding-top: 12px; border-top: 1px dashed #d9cb92; font-size: .76rem; color: #6b7280; }

        /* --- Garis sobekan --- */
        .sobekan { width: 0; border-left: 2px dashed #cdbd7e; margin: 22px 0; position: relative; z-index: 2; }

        /* --- Potongan tiket (stub) --- */
        .tiket-stub {
            width: calc(var(--stub-w) - 2px); flex: none; padding: 22px 18px 18px; text-align: center;
            display: flex; flex-direction: column; align-items: center; gap: 10px; color: #fff;
            background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,0) 40%), linear-gradient(160deg, #08162d 0%, #12356b 100%);
            box-shadow: inset 1px 0 0 rgba(255,255,255,.08);
        }
        .tiket-stub .kode-label { font-size: .62rem; letter-spacing: .24em; text-transform: uppercase; color: var(--emas-muda); }
        .tiket-stub .kode { font-family: 'Merriweather', serif; font-weight: 900; font-size: 1.22rem; letter-spacing: .06em; color: #fff; text-shadow: 0 2px 6px rgba(0,0,0,.5); }
        #qr { background: #fff; padding: 8px; border-radius: 10px; line-height: 0; box-shadow: 0 0 0 2px var(--emas), 0 8px 16px rgba(0,0,0,.4); min-height: 144px; min-width: 144px; display: grid; place-items: center; }
        #qr img, #qr canvas { max-width: 128px; height: auto; }
        #barcode { width: 100%; height: 34px; opacity: .9; }

        /* Stempel status */
        .stempel {
            display: inline-block; font-weight: 700; font-size: .72rem; letter-spacing: .16em; text-transform: uppercase;
            padding: 6px 14px; border-radius: 6px; border: 2px solid; transform: rotate(-4deg);
            background: rgba(255,255,255,.06); box-shadow: 0 4px 10px rgba(0,0,0,.3), inset 0 1px 0 rgba(255,255,255,.2);
        }
        .stempel.pending  { color: #ffd966; border-color: #ffd966; }
        .stempel.approved { color: #6ee7a0; border-color: #6ee7a0; }
        .stempel.rejected { color: #ff8e98; border-color: #ff8e98; }

        .aksi-tiket { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 30px; }
        .notif-sukses { max-width: 880px; margin: 0 auto 22px; }

        /* --- Layar kecil: tiket ditumpuk ke bawah --- */
        @media (max-width: 680px) {
            .tiket { --stub-h: 330px; flex-direction: column;
                -webkit-mask: radial-gradient(circle var(--notch) at 0 calc(100% - var(--stub-h)), #0000 97%, #000),
                              radial-gradient(circle var(--notch) at 100% calc(100% - var(--stub-h)), #0000 97%, #000);
                -webkit-mask-composite: source-in;
                mask: radial-gradient(circle var(--notch) at 0 calc(100% - var(--stub-h)), #0000 97%, #000) intersect,
                      radial-gradient(circle var(--notch) at 100% calc(100% - var(--stub-h)), #0000 97%, #000);
                mask-composite: intersect; }
            .sobekan { width: auto; height: 0; border-left: 0; border-top: 2px dashed #cdbd7e; margin: 0 22px; }
            .tiket-stub { width: 100%; height: var(--stub-h); justify-content: center; }
            .tiket-data { grid-template-columns: 1fr; }
            .tiket-acara { font-size: 1.25rem; }
            .tiket-kepala { padding: 16px 18px; }
            .tiket-isi { padding: 20px 18px 16px; }
            .navbar-atas .merek strong { font-size: 1rem; }
        }

        @media print {
            .tanpa-cetak { display: none !important; }
            body { background: #fff !important; }
            .tiket-miring { transform: none !important; }
            .tiket-bayangan { filter: none; }
            .tiket, .tiket-kepala, .tiket-stub, .stempel { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .tiket::after { display: none; }
        }
    </style>
    <link href="{{ asset('css/tema-3d.css') }}" rel="stylesheet">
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

    <div class="container area-tiket">

        <div class="alert alert-success notif-sukses tanpa-cetak">
            <i class="bi bi-check-circle-fill me-1"></i>
            Pendaftaran berhasil! Tiket Anda sudah terbit dan menunggu verifikasi admin. Simpan atau cetak tiket ini.
        </div>

        <div class="tiket-3d">
            <div class="tiket-miring" data-tilt="7">
                <div class="tiket-bayangan">
                    <div class="tiket">

                        <div class="tiket-utama">
                            <div class="tiket-kepala">
                                <img src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
                                <div>
                                    <div class="label">Pemerintah Kota Medan</div>
                                    <div class="judul-tiket">Tiket Zoom Meeting</div>
                                </div>
                                <i class="bi bi-camera-video-fill logo-zoom"></i>
                            </div>

                            <div class="tiket-isi">
                                <div class="tiket-acara-label">Acara</div>
                                <div class="tiket-acara">{{ $booking->judul_meeting }}</div>

                                <div class="tiket-data">
                                    <div class="penuh">
                                        <div class="k">Perangkat Daerah</div>
                                        <div class="v">{{ $booking->perangkatDaerah->nama }}</div>
                                    </div>
                                    <div>
                                        <div class="k">Tanggal</div>
                                        <div class="v">
                                            {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d/m/Y') }}
                                            @if ($booking->tanggal_selesai !== $booking->tanggal_mulai)
                                                &ndash; {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d/m/Y') }}
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <div class="k">Jam</div>
                                        <div class="v">{{ substr($booking->jam_mulai, 0, 5) }} &ndash; {{ substr($booking->jam_selesai, 0, 5) }} WIB</div>
                                    </div>
                                    <div>
                                        <div class="k">Nama Pemesan</div>
                                        <div class="v">{{ $booking->nama_pemesan }}</div>
                                    </div>
                                    <div>
                                        <div class="k">No. WhatsApp</div>
                                        <div class="v">{{ $booking->no_whatsapp }}</div>
                                    </div>
                                </div>

                                <div class="tiket-catatan">
                                    Diterbitkan {{ $booking->created_at->format('d/m/Y H:i') }} &middot;
                                    Pindai kode QR untuk membuka tiket ini dan melihat status terbarunya.
                                </div>
                            </div>
                        </div>

                        <div class="sobekan"></div>

                        <div class="tiket-stub">
                            <div class="kode-label">Kode Booking</div>
                            <div class="kode">{{ $booking->kode_booking }}</div>
                            <div id="qr"></div>
                            <svg id="barcode" preserveAspectRatio="none" aria-hidden="true"></svg>
                            @if ($booking->status === 'approved')
                                <span class="stempel approved">Disetujui</span>
                            @elseif ($booking->status === 'rejected')
                                <span class="stempel rejected">Ditolak</span>
                            @else
                                <span class="stempel pending">Menunggu verifikasi</span>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="aksi-tiket tanpa-cetak">
            <button onclick="window.print()" class="btn btn-emas"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
            <button type="button" id="salin" class="btn btn-outline-primary"><i class="bi bi-link-45deg me-1"></i> Salin Tautan Tiket</button>
            <a href="{{ route('booking.create') }}" class="btn btn-outline-secondary">Buat Pemesanan Lagi</a>
        </div>
    </div>

    <footer class="tanpa-cetak">
        &copy; {{ date('Y') }} Zoom Command Center &middot; Pemerintah Kota Medan
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        var URL_TIKET = @json(route('booking.tiket', $booking->kode_booking));
        var KODE = @json($booking->kode_booking);

        // Kode QR berisi tautan tiket
        (function () {
            var el = document.getElementById('qr');
            try {
                new QRCode(el, { text: URL_TIKET, width: 128, height: 128, colorDark: '#0a1d3b', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
            } catch (e) {
                el.innerHTML = '<i class="bi bi-qr-code" style="font-size:5rem;color:#0a1d3b"></i>';
            }
        })();

        // Barcode dekoratif dari kode booking
        (function () {
            var svg = document.getElementById('barcode'), x = 0, out = '';
            var teks = '**' + KODE + '**';
            for (var i = 0; i < teks.length; i++) {
                var c = teks.charCodeAt(i);
                for (var b = 0; b < 6; b++) {
                    var lebar = ((c >> b) & 1) ? 2 : 1;
                    if (b % 2 === 0) out += '<rect x="' + x + '" y="0" width="' + lebar + '" height="34" fill="#e8d28a"/>';
                    x += lebar;
                }
                x += 1;
            }
            svg.setAttribute('viewBox', '0 0 ' + x + ' 34');
            svg.innerHTML = out;
        })();

        document.getElementById('salin').addEventListener('click', function () {
            var tombol = this;
            function selesai() { tombol.innerHTML = '<i class="bi bi-check2 me-1"></i> Tautan tersalin'; setTimeout(function () { tombol.innerHTML = '<i class="bi bi-link-45deg me-1"></i> Salin Tautan Tiket'; }, 2200); }
            if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(URL_TIKET).then(selesai); }
            else { var t = document.createElement('textarea'); t.value = URL_TIKET; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); selesai(); }
        });
    </script>
    <script src="{{ asset('js/tilt-3d.js') }}"></script>
</body>
</html>