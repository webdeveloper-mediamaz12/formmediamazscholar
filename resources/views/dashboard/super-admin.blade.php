<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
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
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:18px}
        .stat-card,.panel,.user-card{background:#fff;border:1px solid #deebff;border-radius:24px;box-shadow:0 16px 45px rgba(15,23,42,.06)}
        .stat-card{padding:20px}
        .stat-card strong{display:block;font-size:13px;color:var(--muted);margin-bottom:10px}
        .stat-card .value{font-size:32px;font-weight:900;letter-spacing:-.04em}
        .stat-card .sub{margin-top:8px;color:var(--muted);font-size:13px}
        .panel{padding:22px;margin-bottom:18px}
        .panel-header{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:18px}
        .panel-header h3{margin:0 0 6px;font-size:20px}
        .panel-header p{margin:0;color:var(--muted)}
        .eyebrow{display:inline-flex;padding:6px 10px;border-radius:999px;background:var(--blue-soft);color:#1e40af;font-size:12px;font-weight:800}
        .notice{margin-bottom:16px;padding:12px 14px;border-radius:16px;background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
        .alert{margin-bottom:16px;padding:12px 14px;border-radius:16px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        .list{display:grid;gap:16px}
        .user-card{padding:20px}
        .user-head{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap}
        .user-head h4{margin:0 0 6px;font-size:21px}
        .muted{color:var(--muted)}
        .meta-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:16px}
        .meta-box{padding:14px;border-radius:18px;background:#f8fbff;border:1px solid #e6efff}
        .meta-box strong{display:block;margin-bottom:6px;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
        .role-badge{display:inline-flex;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:800;text-transform:capitalize}
        .status-active,.status-inactive{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:800}
        .status-active{background:#dcfce7;color:#166534}
        .status-inactive{background:#fee2e2;color:#b91c1c}
        .field-grid{display:grid;grid-template-columns:1fr 1fr auto;gap:12px;margin-top:16px}
        .field label{display:block;margin-bottom:8px;font-size:13px;font-weight:700}
        .field select{width:100%;box-sizing:border-box;border:1px solid #cfe0ff;border-radius:16px;padding:12px 14px;font-size:14px;background:#fff}
        .btn{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer;font-size:14px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 18px 30px rgba(37,99,235,.18)}
        @media (max-width: 1200px){.stats,.meta-grid,.field-grid{grid-template-columns:1fr 1fr}}
        @media (max-width: 1000px){body{overflow:auto}.layout{grid-template-columns:1fr;height:auto}.sidebar,.main{height:auto;overflow:visible}.sidebar-card{margin-top:0}}
        @media (max-width: 760px){.main{padding:18px}.topbar,.panel-header,.user-head{flex-direction:column}.stats,.meta-grid,.field-grid{grid-template-columns:1fr}.btn{width:100%}}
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
                <div class="nav-item active">
                    <div class="nav-icon">SA</div>
                    <div>
                        <strong>Dashboard</strong><br>
                    </div>
                </div>
                <a href="{{ route('super-admin.logins') }}" class="nav-item" style="margin-top:10px;">
                    <div class="nav-icon">LG</div>
                    <div>
                        <strong>Aktivitas Login</strong><br>
                    </div>
                </a>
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
                <p>Lihat akun yang terdaftar, aktivitas login, dan distribusi role dari sini.</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <h2>Dashboard Super Admin</h2>
                    <p>Tampilan ini fokus ke monitoring akun: siapa yang daftar, siapa yang login, dan snapshot user/session terbaru.</p>
                </div>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <strong>Total User</strong>
                    <div class="value">{{ $users->count() }}</div>
                    <div class="sub">Semua akun yang ada di sistem</div>
                </div>
                <div class="stat-card">
                    <strong>Super Admin</strong>
                    <div class="value">{{ $roleCounts['super_admin'] }}</div>
                    <div class="sub">Akun dengan akses tertinggi</div>
                </div>
                <div class="stat-card">
                    <strong>Admin</strong>
                    <div class="value">{{ $roleCounts['admin'] }}</div>
                    <div class="sub">Akun admin operasional</div>
                </div>
                <div class="stat-card">
                    <strong>Customer</strong>
                    <div class="value">{{ $roleCounts['customer'] }}</div>
                    <div class="sub">Akun customer terdaftar</div>
                </div>
            </div>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Daftar Akun Terdaftar</h3>
                        <p>Semua akun yang sudah daftar, lengkap dengan role dan jumlah submission.</p>
                    </div>
                    <span class="eyebrow">{{ $applicationsCount }} submission</span>
                </div>
                @if (session('status'))
                    <div class="notice">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert">{{ $errors->first() }}</div>
                @endif
                <div class="list">
                    @foreach ($users as $user)
                        <div class="user-card">
                            <div class="user-head">
                                <div>
                                    <h4>{{ $user->name }}</h4>
                                    <p class="muted" style="margin:0;">{{ $user->email }}</p>
                                </div>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                    <span class="role-badge">{{ str_replace('_', ' ', $user->role) }}</span>
                                    <span class="{{ $user->is_active ? 'status-active' : 'status-inactive' }}">{{ $user->is_active ? 'active' : 'inactive' }}</span>
                                </div>
                            </div>
                            <div class="meta-grid">
                                <div class="meta-box">
                                    <strong>Dibuat</strong>
                                    {{ $user->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="meta-box">
                                    <strong>Submission</strong>
                                    {{ $user->scholarApplications()->count() }}
                                </div>
                                <div class="meta-box">
                                    <strong>Verified Email</strong>
                                    {{ $user->email_verified_at ? 'Ya' : 'Belum' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Role</strong>
                                    {{ str_replace('_', ' ', $user->role) }}
                                </div>
                            </div>

                            <form method="POST" action="{{ route('super-admin.users.update', $user) }}">
                                @csrf
                                @method('PATCH')
                                <div class="field-grid">
                                    <div class="field">
                                        <label for="role_{{ $user->id }}">Role</label>
                                        <select id="role_{{ $user->id }}" name="role">
                                            <option value="customer" @selected($user->role === 'customer')>Customer</option>
                                            <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                            <option value="super_admin" @selected($user->role === 'super_admin')>Super Admin</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="is_active_{{ $user->id }}">Status Akun</label>
                                        <select id="is_active_{{ $user->id }}" name="is_active">
                                            <option value="1" @selected($user->is_active)>Active</option>
                                            <option value="0" @selected(! $user->is_active)>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="field" style="align-self:end;">
                                        <button type="submit" class="btn">Update User</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>
    </div>
</body>
</html>
