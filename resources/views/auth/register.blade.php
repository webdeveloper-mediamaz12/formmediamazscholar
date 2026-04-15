<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body{margin:0;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:linear-gradient(180deg,#eff6ff,#f8fbff);color:#0f172a}
        .wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{width:100%;max-width:520px;background:#fff;border:1px solid #dbeafe;border-radius:24px;box-shadow:0 20px 50px rgba(15,23,42,.08);padding:30px}
        h1{margin:0 0 8px;font-size:30px}
        p{margin:0 0 22px;color:#475569;line-height:1.6}
        .field{margin-bottom:16px}
        label{display:block;margin-bottom:8px;font-weight:700;font-size:14px}
        input{width:100%;box-sizing:border-box;border:1px solid #cfe0ff;border-radius:14px;padding:13px 14px;font-size:14px}
        .alert{margin-bottom:16px;padding:12px 14px;border-radius:14px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b}
        .btn{width:100%;border:none;border-radius:14px;padding:14px 18px;font-weight:800;background:#16a34a;color:#fff;cursor:pointer}
        .btn-google{display:flex;align-items:center;justify-content:center;gap:12px;width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:14px;padding:14px 18px;font-weight:700;background:#fff;color:#0f172a;text-decoration:none}
        .google-icon-wrap{width:28px;height:28px;border-radius:999px;background:#fff;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex:none}
        .btn-google svg{display:block;flex:none}
        .divider{position:relative;margin:18px 0;text-align:center;color:#64748b;font-size:13px;font-weight:600}
        .divider span{position:relative;z-index:1;background:#fff;padding:0 12px}
        .divider::before{content:"";position:absolute;left:0;right:0;top:50%;height:1px;background:#e2e8f0}
        .link{display:inline-block;margin-top:16px;color:#1d4ed8;text-decoration:none;font-weight:700}
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>Buat Akun Dashboard</h1>
            <p>Daftar pakai email yang sama dengan email submission. Sistem akan otomatis sambungkan data form kamu ke dashboard.</p>

            @if ($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif

            <a href="{{ route('auth.google.redirect') }}" class="btn-google">
                <span class="google-icon-wrap" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.6 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12S17.4 12 24 12c3 0 5.7 1.1 7.8 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5Z"/>
                        <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15 18.9 12 24 12c3 0 5.7 1.1 7.8 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7Z"/>
                        <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.5-5.2l-6.2-5.2C29.3 35.1 26.8 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.5 16.2 44 24 44Z"/>
                        <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.1-3.3 5.4-6.2 6.9l.1-.1 6.2 5.2C35 39.7 44 33 44 24c0-1.3-.1-2.3-.4-3.5Z"/>
                    </svg>
                </span>
                <span>Daftar dengan Google</span>
            </a>

            <div class="divider"><span>atau daftar manual</span></div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $prefillName) }}" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $prefillEmail) }}" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
                <button type="submit" class="btn">Daftar Sekarang</button>
            </form>

            <a href="{{ route('login') }}" class="link">Sudah punya akun? Login</a><br>
            <a href="{{ route('scholar.form') }}" class="link">Kembali ke form</a>
        </div>
    </div>
</body>
</html>
