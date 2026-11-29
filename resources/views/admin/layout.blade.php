<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin') - Zoom Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex" style="min-height: 100vh;">

    <aside class="bg-dark text-white p-3" style="width: 230px;">
        <h6 class="mb-4">Admin Zoom<br>Command Center</h6>
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.pending') ? 'active' : '' }}"
                   href="{{ route('admin.pending') }}">Data Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.disetujui') ? 'active' : '' }}"
                   href="{{ route('admin.disetujui') }}">Data Disetujui</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.ditolak') ? 'active' : '' }}"
                   href="{{ route('admin.ditolak') }}">Data Ditolak</a>
            </li>
        </ul>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Keluar</button>
        </form>
    </aside>

    <main class="flex-grow-1 p-4">
        @yield('isi')
    </main>

</div>
</body>
</html>