<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin') - Zoom Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --biru-tua: #0a1d3b;
            --biru: #1d4ed8;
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

        /* Sidebar */
        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #08162d 0%, #0f2a52 100%);
            border-right: 3px solid var(--emas);
            color: #fff;
            position: sticky; top: 0; height: 100vh;
            display: flex; flex-direction: column;
            padding: 26px 16px;
        }
        .brand { text-align: center; padding-bottom: 22px; margin-bottom: 24px; border-bottom: 1px solid rgba(232,210,138,.3); }
        .brand-logo {
            height: 76px; width: auto; max-width: 100%; margin: 0 auto 12px; display: block;
        }
        .brand strong { display: block; font-family: 'Merriweather', serif; font-size: 1.02rem; letter-spacing: .02em; }
        .brand small { color: var(--emas-muda); font-size: .72rem; letter-spacing: .14em; text-transform: uppercase; }

        .menu-label { font-size: .68rem; letter-spacing: .14em; text-transform: uppercase; color: var(--emas-muda); padding: 0 12px; margin-bottom: 10px; }
        .sidebar .nav-link {
            color: #cfdcf2; border-radius: 8px; padding: 12px 14px;
            display: flex; align-items: center; gap: 12px; font-weight: 500; font-size: .93rem;
            border-left: 3px solid transparent; transition: all .15s;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .sidebar .nav-link.active {
            background: rgba(201,162,39,.16); color: #fff;
            border-left-color: var(--emas); font-weight: 600;
        }
        .sidebar .nav-link.active i { color: var(--emas-muda); }
        .sidebar .nav-link i { font-size: 1.1rem; }

        .sidebar-bawah { margin-top: auto; border-top: 1px solid rgba(232,210,138,.3); padding-top: 16px; }
        .pengguna { display: flex; align-items: center; gap: 10px; padding: 0 8px; margin-bottom: 12px; font-size: .88rem; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: rgba(232,210,138,.2); color: var(--emas-muda); display: grid; place-items: center; }

        /* Bagian kanan */
        .konten { flex: 1; min-width: 0; }
        .topbar {
            background: linear-gradient(90deg, #ffffff 0%, #f6f1df 100%);
            padding: 20px 36px; border-bottom: 3px solid var(--emas);
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 14px rgba(10,29,59,.08);
        }
        .topbar h1 { font-size: 1.35rem; font-weight: 900; margin: 0; }
        .topbar .tanggal { color: #6b5b1f; font-size: .88rem; font-weight: 500; }
        .isi { padding: 34px 36px; }

        /* Judul besar di area isi disembunyikan, karena judul sudah ada di bilah atas */
        .isi > h4:first-child { display: none; }

        /* Subjudul (misalnya "Pemesanan Terbaru") tetap diberi garis emas */
        .isi h6 { position: relative; padding-bottom: 10px; margin-bottom: 20px !important; }
        .isi h6::after {
            content: ""; position: absolute; left: 0; bottom: 0; width: 56px; height: 3px; background: var(--emas); border-radius: 2px;
        }

        /* Kartu, tabel, tombol */
        .card { border: 0; border-radius: 12px; box-shadow: 0 6px 22px rgba(10,29,59,.10); }
        .card.text-bg-warning, .card.text-bg-success, .card.text-bg-danger { border-top: 4px solid rgba(0,0,0,.25); }
        .table { border-radius: 12px; overflow: hidden; box-shadow: 0 6px 22px rgba(10,29,59,.10); background: #fff; }
        .table > :not(caption) > * > * { padding: 14px 16px; border-color: #eef1f7; }
        .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 600; }
        .table-bordered { border: 0; }
        .btn { border-radius: 8px; font-weight: 500; }
        .badge { padding: 7px 12px; border-radius: 20px; font-weight: 600; }

        @media (max-width: 768px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; border-right: 0; border-bottom: 3px solid var(--emas); }
            .isi { padding: 20px; }
            .topbar { padding: 16px 20px; }
        }
    </style>
        <link href="{{ asset('css/tema-3d.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-flex layout">

    <aside class="sidebar">
               <div class="brand">
            <img class="brand-logo" src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
            <strong>Pemerintah Kota Medan</strong>
            <small>Panel Administrator</small>
        </div>

        <div class="menu-label">Menu Utama</div>
        <ul class="nav flex-column gap-1">
            <li>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.pending') ? 'active' : '' }}" href="{{ route('admin.pending') }}">
                    <i class="bi bi-hourglass-split"></i> Data Pending
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.disetujui') ? 'active' : '' }}" href="{{ route('admin.disetujui') }}">
                    <i class="bi bi-check-circle"></i> Data Disetujui
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.ditolak') ? 'active' : '' }}" href="{{ route('admin.ditolak') }}">
                    <i class="bi bi-x-circle"></i> Data Ditolak
                </a>
            </li>
        </ul>

        <div class="sidebar-bawah">
            <div class="pengguna">
                <div class="avatar"><i class="bi bi-person-fill"></i></div>
                <div>{{ auth()->user()->name ?? 'Admin' }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="konten">
        <div class="topbar">
            <h1>@yield('judul', 'Admin')</h1>
            <span class="tanggal"><i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('d F Y') }}</span>
        </div>
        <main class="isi">
            @yield('isi')
        </main>
    </div>

</div>
    <script src="{{ asset('js/tilt-3d.js') }}"></script>
</body>
</html>