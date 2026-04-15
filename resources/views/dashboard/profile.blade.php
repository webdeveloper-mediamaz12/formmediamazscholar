<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --line:#dbeafe;
            --text:#0f172a;
            --muted:#64748b;
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{margin:0;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:linear-gradient(180deg,#f8fbff,#edf4ff);color:var(--text);overflow:hidden}
        a{text-decoration:none}
        .layout{display:grid;grid-template-columns:290px minmax(0,1fr);height:100vh}
        .sidebar{height:100vh;overflow:hidden;background:linear-gradient(180deg,#020617,#172554);color:#fff;padding:28px 22px;display:flex;flex-direction:column;gap:22px}
        .brand{display:flex;align-items:center;gap:12px}
        .brand-logo{width:54px;height:54px;border-radius:16px;overflow:hidden;background:rgba(255,255,255,.08)}
        .brand-logo img{width:100%;height:100%;object-fit:cover}
        .brand h1{margin:0 0 4px;font-size:18px}
        .brand p{margin:0;color:rgba(255,255,255,.7);font-size:13px}
        .nav-label{font-size:11px;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.5)}
        .nav-item{display:flex;align-items:center;gap:12px;padding:14px;border-radius:16px;background:rgba(255,255,255,.06);color:#fff}
        .nav-item.active{background:linear-gradient(135deg,rgba(37,99,235,.96),rgba(96,165,250,.68));box-shadow:0 18px 30px rgba(37,99,235,.24)}
        .nav-icon{width:34px;height:34px;border-radius:12px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:12px}
        .sidebar-card{margin-top:auto;padding:18px;border-radius:20px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.08)}
        .sidebar-card h3{margin:0 0 8px}
        .sidebar-card p{margin:0;color:rgba(255,255,255,.72);font-size:13px;line-height:1.7}
        .sidebar-card button{margin-top:14px;padding:11px 14px;border:none;border-radius:14px;background:#fff;color:#1e3a8a;font-weight:800;cursor:pointer}
        .main{height:100vh;overflow-y:auto;padding:28px}
        .topbar{margin-bottom:20px}
        .topbar h2{margin:0 0 8px;font-size:30px;letter-spacing:-.03em}
        .topbar p{margin:0;color:var(--muted);line-height:1.7}
        .card{background:#fff;border:1px solid #deebff;border-radius:24px;box-shadow:0 16px 45px rgba(15,23,42,.06);padding:24px}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .field{margin-bottom:16px}
        .field.full{grid-column:1 / -1}
        label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}
        input{width:100%;border:1px solid #cfe0ff;border-radius:16px;padding:13px 14px;font-size:14px}
        .section-title{margin:0 0 14px;font-size:19px}
        .muted{color:var(--muted)}
        .btn{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer;font-size:14px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff}
        .notice{margin-bottom:16px;padding:12px 14px;border-radius:16px;background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
        .alert{margin-bottom:16px;padding:12px 14px;border-radius:16px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        .divider{height:1px;background:#e6efff;margin:8px 0 20px}
        @media (max-width:1000px){body{overflow:auto}.layout{grid-template-columns:1fr;height:auto}.sidebar,.main{height:auto;overflow:visible}.sidebar-card{margin-top:0}}
        @media (max-width:760px){.main{padding:18px}.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    @php
        $dashboardRoute = $user->isSuperAdmin()
            ? route('super-admin.dashboard')
            : ($user->isAdmin() ? route('admin.dashboard') : route('dashboard'));
    @endphp
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                </div>
                <div>
                    <h1>Mediamaz Scholar</h1>
                    <p>{{ $user->isAdmin() ? 'Admin Dashboard' : 'Customer Dashboard' }}</p>
                </div>
            </div>

            <div>
                <div class="nav-label" style="margin-bottom:10px;">Main Menu</div>
                <a href="{{ $dashboardRoute }}" class="nav-item">
                    <div class="nav-icon">DB</div>
                    <div>
                        <strong>Dashboard</strong><br>
                    </div>
                </a>
                <div class="nav-item active" style="margin-top:10px;">
                    <div class="nav-icon">PR</div>
                    <div>
                        <strong>Profile</strong><br>
                    </div>
                </div>
                @unless($user->isAdmin())
                    <a href="{{ route('scholar.form') }}" class="nav-item" style="margin-top:10px;">
                        <div class="nav-icon">FM</div>
                        <div>
                            <strong>Form Baru</strong><br>
                            <span style="color:rgba(255,255,255,.7);font-size:12px;">Isi pengajuan baru</span>
                        </div>
                    </a>
                @endunless
            </div>

            <div class="sidebar-card">
                <div class="nav-label" style="margin-bottom:10px;">Account</div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <h2>Profile</h2>
                <p>Di sini kamu bisa update nama, email, dan password akun dashboard.</p>
            </div>

            <div class="card">
                @if (session('status'))
                    <div class="notice">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <h3 class="section-title">Informasi Akun</h3>
                    <div class="grid">
                        <div class="field">
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <h3 class="section-title">Ganti Password</h3>
                    <p class="muted" style="margin:0 0 16px;">Kosongkan bagian ini kalau belum mau ganti password.</p>
                    <div class="grid">
                        <div class="field full">
                            <label for="current_password">Password Lama</label>
                            <input type="password" id="current_password" name="current_password">
                        </div>
                        <div class="field">
                            <label for="password">Password Baru</label>
                            <input type="password" id="password" name="password">
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <button type="submit" class="btn">Simpan Profile</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
