<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas Login Super Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --blue:#2563eb;
            --blue-soft:#eff6ff;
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
        .topbar{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:22px}
        .topbar h2{margin:0 0 8px;font-size:30px;letter-spacing:-.03em}
        .topbar p{margin:0;color:var(--muted);line-height:1.7}
        .panel,.login-card{background:#fff;border:1px solid #deebff;border-radius:24px;box-shadow:0 16px 45px rgba(15,23,42,.06)}
        .panel{padding:22px}
        .panel-header{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:18px}
        .panel-header h3{margin:0 0 6px;font-size:20px}
        .panel-header p{margin:0;color:var(--muted)}
        .eyebrow{display:inline-flex;padding:6px 10px;border-radius:999px;background:var(--blue-soft);color:#1e40af;font-size:12px;font-weight:800}
        .filter-bar{display:grid;grid-template-columns:1fr 220px auto;gap:12px;margin-bottom:18px}
        .filter-bar input,.filter-bar select{width:100%;box-sizing:border-box;border:1px solid #cfe0ff;border-radius:16px;padding:13px 14px;font-size:14px;background:#fff}
        .btn{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer;font-size:14px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 18px 30px rgba(37,99,235,.18)}
        .btn-secondary{display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:16px;padding:13px 18px;font-weight:800;font-size:14px;background:#fff;color:#1d4ed8}
        .list{display:grid;gap:16px}
        .login-card{padding:20px}
        .login-head{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap}
        .login-head h4{margin:0 0 6px;font-size:21px}
        .muted{color:var(--muted)}
        .meta-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:16px}
        .meta-box{padding:14px;border-radius:18px;background:#f8fbff;border:1px solid #e6efff}
        .meta-box strong{display:block;margin-bottom:6px;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
        .role-badge{display:inline-flex;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:800;text-transform:capitalize}
        @media (max-width: 1200px){.meta-grid,.filter-bar{grid-template-columns:1fr 1fr}}
        @media (max-width: 1000px){body{overflow:auto}.layout{grid-template-columns:1fr;height:auto}.sidebar,.main{height:auto;overflow:visible}.sidebar-card{margin-top:0}}
        @media (max-width: 760px){.main{padding:18px}.topbar,.panel-header,.login-head{flex-direction:column}.meta-grid,.filter-bar{grid-template-columns:1fr}.btn,.btn-secondary{width:100%}}
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                </div>
                <div>
                    <h1>Mediamaz Scholar</h1>
                    <p>Super Admin Dashboard</p>
                </div>
            </div>

            <div>
                <div class="nav-label" style="margin-bottom:10px;">Main Menu</div>
                <a href="{{ route('super-admin.dashboard') }}" class="nav-item">
                    <div class="nav-icon">SA</div>
                    <div>
                        <strong>Dashboard</strong><br>
                    </div>
                </a>
                <div class="nav-item active" style="margin-top:10px;">
                    <div class="nav-icon">LG</div>
                    <div>
                        <strong>Aktivitas Login</strong><br>
                    </div>
                </div>
                <a href="{{ route('profile.show') }}" class="nav-item" style="margin-top:10px;">
                    <div class="nav-icon">PR</div>
                    <div>
                        <strong>Profile</strong><br>
                    </div>
                </a>
            </div>

            <div class="sidebar-card">
                <div class="nav-label" style="margin-bottom:10px;">Account</div>
                <h3>Super Admin</h3>
                <p>Lihat histori login user dari sini secara terpisah dari dashboard akun.</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <h2>Aktivitas Login</h2>
                    <p>Halaman ini khusus untuk super admin dan berisi session login terbaru user yang sudah masuk ke sistem.</p>
                </div>
            </div>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Ringkasan Last Login per User</h3>
                        <p>Snapshot cepat user terakhir aktif, dipisah satu user satu baris.</p>
                    </div>
                    <span class="eyebrow">{{ $lastLogins->count() }} user</span>
                </div>
                <div class="list" style="margin-bottom:22px;">
                    @forelse ($lastLogins as $session)
                        <div class="login-card">
                            <div class="login-head">
                                <div>
                                    <h4>{{ $session->user?->name ?? 'User tidak ditemukan' }}</h4>
                                    <p class="muted" style="margin:0;">{{ $session->user?->email ?? '-' }}</p>
                                </div>
                                <span class="role-badge">{{ str_replace('_', ' ', $session->user?->role ?? 'unknown') }}</span>
                            </div>
                            <div class="meta-grid">
                                <div class="meta-box">
                                    <strong>Last Seen</strong>
                                    {{ optional($session->last_seen)->format('d M Y H:i:s') }}
                                </div>
                                <div class="meta-box">
                                    <strong>IP Address</strong>
                                    {{ $session->ip_address ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Status Akun</strong>
                                    {{ $session->user?->is_active ? 'Active' : 'Inactive' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Role</strong>
                                    {{ str_replace('_', ' ', $session->user?->role ?? '-') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="login-card">
                            <h4>Belum ada ringkasan login</h4>
                            <p class="muted" style="margin:0;">Data akan muncul setelah user mulai login ke dashboard.</p>
                        </div>
                    @endforelse
                </div>

                <div class="panel-header">
                    <div>
                        <h3>Login Session Terbaru</h3>
                        <p>Semua data login dipisah ke halaman ini supaya dashboard utama super admin tetap fokus ke manajemen akun.</p>
                    </div>
                    <span class="eyebrow">{{ $sessions->count() }} session</span>
                </div>
                <form method="GET" action="{{ route('super-admin.logins') }}" class="filter-bar">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email user...">
                    <select name="role">
                        <option value="">Semua role</option>
                        <option value="customer" @selected($roleFilter === 'customer')>Customer</option>
                        <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                        <option value="super_admin" @selected($roleFilter === 'super_admin')>Super Admin</option>
                    </select>
                    <div style="display:flex;gap:12px;">
                        <button type="submit" class="btn">Filter</button>
                        <a href="{{ route('super-admin.logins') }}" class="btn-secondary">Reset</a>
                    </div>
                </form>
                <div class="list">
                    @forelse ($sessions as $session)
                        <div class="login-card">
                            <div class="login-head">
                                <div>
                                    <h4>{{ $session->user?->name ?? 'User tidak ditemukan' }}</h4>
                                    <p class="muted" style="margin:0;">{{ $session->user?->email ?? '-' }}</p>
                                </div>
                                <span class="role-badge">{{ str_replace('_', ' ', $session->user?->role ?? 'unknown') }}</span>
                            </div>
                            <div class="meta-grid">
                                <div class="meta-box">
                                    <strong>Last Seen</strong>
                                    {{ optional($session->last_seen)->format('d M Y H:i:s') }}
                                </div>
                                <div class="meta-box">
                                    <strong>IP Address</strong>
                                    {{ $session->ip_address ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Session ID</strong>
                                    {{ $session->id }}
                                </div>
                                <div class="meta-box">
                                    <strong>User Agent</strong>
                                    {{ \Illuminate\Support\Str::limit($session->user_agent ?: '-', 80) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="login-card">
                            <h4>Belum ada data login</h4>
                            <p class="muted" style="margin:0;">Session user akan muncul di sini setelah ada yang login ke dashboard.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</body>
</html>
