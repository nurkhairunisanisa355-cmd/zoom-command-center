<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Zoom Command Center</title>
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
            min-height: 100vh;
            display: flex; flex-direction: column;
            background-color: #08162d;
            background-image:
                radial-gradient(circle at 80% 15%, rgba(45,140,255,.35), transparent 45%),
                radial-gradient(circle at 10% 90%, rgba(201,162,39,.18), transparent 40%),
                linear-gradient(135deg, #08162d 0%, #12356b 100%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48'%3E%3Cpath d='M24 0L48 24L24 48L0 24Z' fill='none' stroke='%23ffffff' stroke-opacity='.05' stroke-width='1'/%3E%3C/svg%3E");
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Merriweather', serif; color: var(--biru-tua); }

        .area-login { flex: 1; display: grid; place-items: center; padding: 40px 16px; }
        .kartu-login {
            width: 100%; max-width: 430px; background: #fff; border-radius: 16px; overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,.35); border-top: 4px solid var(--emas);
        }
        .kepala-login { text-align: center; padding: 28px 24px 8px; }
        .kepala-login img { height: 72px; width: auto; margin-bottom: 14px; }
        .kepala-login h4 { font-weight: 900; margin-bottom: 4px; }
        .kepala-login p { color: #6b7280; font-size: .88rem; margin-bottom: 0; }
        .garis-emas { width: 56px; height: 3px; background: var(--emas); border-radius: 2px; margin: 14px auto 0; }

        .isi-login { padding: 20px 32px 30px; }
        .form-label { font-weight: 600; font-size: .88rem; color: var(--biru-tua); }
        .input-group-text { background: #f6f1df; border-color: #d5dcea; color: #6b5b1f; }
        .form-control { padding: 10px 14px; border-color: #d5dcea; }
        .form-control:focus { border-color: var(--emas); box-shadow: 0 0 0 .2rem rgba(201,162,39,.25); }
        .btn { border-radius: 8px; font-weight: 600; }
        .btn-masuk {
            background: linear-gradient(135deg, #08162d, #17386a); color: #fff;
            padding: 12px; border: 0; border-bottom: 3px solid var(--emas);
        }
        .btn-masuk:hover { color: #fff; filter: brightness(1.15); }
        .alert { border-radius: 10px; }
        .link-kembali { color: #17386a; text-decoration: none; font-size: .9rem; font-weight: 500; }
        .link-kembali:hover { color: var(--emas); }

        footer { color: #9db4d6; text-align: center; font-size: .82rem; padding: 18px 0; border-top: 3px solid var(--emas); background: rgba(8,22,45,.85); }
    </style>
        <link href="{{ asset('css/tema-3d.css') }}" rel="stylesheet">
</head>
<body>

    <div class="area-login">
        <div class="kartu-login" data-tilt="5">
            <div class="kepala-login">
                <img src="{{ asset('images/logo-medan.png') }}" alt="Logo Pemerintah Kota Medan">
                <h4>Login Admin</h4>
                <p>Khusus petugas Diskominfo Kota Medan</p>
                <div class="garis-emas"></div>
            </div>

            <div class="isi-login">
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-masuk w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="link-kembali">&laquo; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; {{ date('Y') }} Zoom Command Center &middot; Pemerintah Kota Medan
    </footer>
    <script src="{{ asset('js/tilt-3d.js') }}"></script>
</body>
</html>