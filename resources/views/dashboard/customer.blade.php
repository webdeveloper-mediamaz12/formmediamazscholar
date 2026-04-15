<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --navy:#0f172a;
            --blue:#2563eb;
            --blue-soft:#eff6ff;
            --line:#dbeafe;
            --text:#0f172a;
            --muted:#64748b;
            --panel:#ffffff;
            --bg:#edf4ff;
            --green:#16a34a;
            --amber:#d97706;
            --red:#dc2626;
            --purple:#7c3aed;
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{margin:0;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:linear-gradient(180deg,#f8fbff,#edf4ff);color:var(--text);overflow:hidden}
        a{text-decoration:none}
        .layout{display:grid;grid-template-columns:290px minmax(0,1fr);height:100vh}
        .sidebar{height:100vh;overflow:hidden;background:linear-gradient(180deg,#020617,#172554);color:#fff;padding:28px 22px;display:flex;flex-direction:column;gap:22px}
        .brand{display:flex;align-items:center;gap:12px}
        .brand-logo{width:54px;height:54px;border-radius:16px;overflow:hidden;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center}
        .brand-logo img{width:100%;height:100%;object-fit:cover}
        .brand h1{font-size:18px;margin:0 0 4px}
        .brand p{margin:0;color:rgba(255,255,255,.72);font-size:13px}
        .nav-group{display:grid;gap:10px}
        .nav-label{font-size:11px;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.5);margin-bottom:4px}
        .nav-item{display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:16px;color:#fff;background:rgba(255,255,255,.06)}
        .nav-item.active{background:linear-gradient(135deg,rgba(37,99,235,.95),rgba(59,130,246,.75));box-shadow:0 18px 30px rgba(37,99,235,.25)}
        .nav-icon{width:34px;height:34px;border-radius:12px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px}
        .sidebar-card{margin-top:auto;padding:18px;border-radius:20px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.08)}
        .sidebar-card h3{margin:0 0 8px;font-size:16px}
        .sidebar-card p{margin:0;color:rgba(255,255,255,.72);font-size:13px;line-height:1.7}
        .sidebar-card .btn-link{display:inline-block;margin-top:14px;padding:11px 14px;border-radius:14px;background:#fff;color:#1e3a8a;font-weight:800}
        .main{height:100vh;overflow-y:auto;padding:28px}
        .topbar{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:22px}
        .topbar h2{margin:0 0 8px;font-size:30px;letter-spacing:-.03em}
        .topbar p{margin:0;color:var(--muted);line-height:1.7}
        .topbar-actions{display:flex;gap:12px;flex-wrap:wrap}
        .btn,.btn-secondary{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer;font-size:14px}
        .btn{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 18px 30px rgba(37,99,235,.18)}
        .btn-secondary{background:#fff;color:#1d4ed8;border:1px solid var(--line)}
        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px}
        .stat-card,.panel{background:var(--panel);border:1px solid #deebff;border-radius:24px;box-shadow:0 16px 45px rgba(15,23,42,.06)}
        .stat-card{padding:20px}
        .stat-card strong{display:block;font-size:13px;color:var(--muted);margin-bottom:10px}
        .stat-card .value{font-size:34px;font-weight:900;letter-spacing:-.04em}
        .stat-card .sub{margin-top:8px;color:var(--muted);font-size:13px}
        .panel{padding:22px}
        .panel-header{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:18px}
        .panel-header h3{margin:0 0 6px;font-size:20px}
        .panel-header p{margin:0;color:var(--muted)}
        .submission-list{display:grid;gap:16px}
        .submission-card{padding:22px;border:1px solid #e6efff;border-radius:22px;background:linear-gradient(180deg,#fff,#f8fbff)}
        .submission-head{display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap}
        .submission-head h4{margin:10px 0 6px;font-size:21px}
        .eyebrow{display:inline-flex;padding:6px 10px;border-radius:999px;background:var(--blue-soft);color:#1e40af;font-size:12px;font-weight:800}
        .muted{color:var(--muted)}
        .status-pending,.status-contacted,.status-in_review,.status-need_follow_up,.status-approved{display:inline-flex;align-items:center;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:800;text-transform:capitalize}
        .status-pending{background:#fef3c7;color:#92400e}
        .status-contacted{background:#dbeafe;color:#1d4ed8}
        .status-in_review{background:#ede9fe;color:#6d28d9}
        .status-need_follow_up{background:#fee2e2;color:#b91c1c}
        .status-approved{background:#dcfce7;color:#166534}
        .meta-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:16px}
        .meta-box{padding:14px;border-radius:18px;background:#fff;border:1px solid #e6efff}
        .meta-box strong{display:block;margin-bottom:6px;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
        .note-box{margin-top:16px;padding:16px;border-radius:18px;background:#f8fbff;border:1px dashed #bfdbfe}
        .note-box strong{display:block;margin-bottom:8px;font-size:13px}
        .empty{padding:26px;border-radius:22px;background:#fff;border:1px solid #e6efff}
        .empty h4{margin:0 0 8px;font-size:22px}
        .empty p{margin:0 0 16px;color:var(--muted)}
        @media (max-width: 1100px){body{overflow:auto}.layout{grid-template-columns:1fr;height:auto}.sidebar,.main{height:auto;overflow:visible}.sidebar{padding-bottom:18px}.sidebar-card{margin-top:0}.stats{grid-template-columns:1fr 1fr}}
        @media (max-width: 760px){.main{padding:18px}.topbar,.panel-header,.submission-head{flex-direction:column}.topbar-actions{width:100%}.stats,.meta-grid{grid-template-columns:1fr}.btn,.btn-secondary{width:100%}}
    </style>
</head>
<body>
    @php
        $applicationCount = $applications->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $pendingCount = $applications->whereIn('status', ['pending', 'need_follow_up', 'in_review', 'contacted'])->count();
    @endphp
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                </div>
                <div>
                    <h1>Mediamaz Scholar</h1>
                    <p>Customer Dashboard</p>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-label">Main Menu</div>
                <div class="nav-item active">
                    <div class="nav-icon">DB</div>
                    <div>
                        <strong>Dashboard</strong><br>
                    </div>
                </div>
                <a href="{{ route('profile.show') }}" class="nav-item">
                    <div class="nav-icon">PR</div>
                    <div>
                        <strong>Profile</strong><br>
                    </div>
                </a>
                <a href="{{ route('scholar.form') }}" class="nav-item">
                    <div class="nav-icon">FM</div>
                    <div>
                        <strong>Form Baru</strong><br>
                        <span style="color:rgba(255,255,255,.7);font-size:12px;">Isi pengajuan baru</span>
                    </div>
                </a>
            </div>

            <div class="sidebar-card">
                <div class="nav-label" style="margin-bottom:10px;">Account</div>
                <h3>{{ $user->name }}</h3>
                <p>Email akun: {{ $user->email }}</p>
                <form method="POST" action="{{ route('logout') }}" style="margin-top:14px;">
                    @csrf
                    <button type="submit" class="btn-link" style="border:none;cursor:pointer;">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <h2>Dashboard Customer</h2>
                    <p>Semua submission yang pakai email kamu akan otomatis muncul di sini. Tinggal pantau status dan catatan follow up dari admin.</p>
                </div>
                <div class="topbar-actions">
                    <a href="{{ route('scholar.form') }}" class="btn-secondary">Isi Form Baru</a>
                </div>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <strong>Total Submission</strong>
                    <div class="value">{{ $applicationCount }}</div>
                    <div class="sub">Semua pengajuan yang terhubung ke akun ini</div>
                </div>
                <div class="stat-card">
                    <strong>Masih Diproses</strong>
                    <div class="value">{{ $pendingCount }}</div>
                    <div class="sub">Pending, review, contacted, atau follow up</div>
                </div>
                <div class="stat-card">
                    <strong>Approved</strong>
                    <div class="value">{{ $approvedCount }}</div>
                    <div class="sub">Submission yang sudah approve</div>
                </div>
            </div>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Riwayat Submission</h3>
                        <p>Detail submission kamu ada di sini lengkap dengan update terbaru dari admin.</p>
                    </div>
                    <span class="eyebrow">{{ $applicationCount }} data</span>
                </div>

                <div class="submission-list">
                    @forelse ($applications as $application)
                        <article class="submission-card">
                            <div class="submission-head">
                                <div>
                                    <span class="eyebrow">Submission #{{ $application->id }}</span>
                                    <h4>{{ $application->package_name }}</h4>
                                    <p class="muted" style="margin:0;">{{ $application->study_goal_label }} • {{ $application->country_target ?: 'Negara belum diisi' }}</p>
                                </div>
                                <span class="status-{{ $application->status }}">{{ str_replace('_', ' ', ucfirst($application->status)) }}</span>
                            </div>

                            <div class="meta-grid">
                                <div class="meta-box">
                                    <strong>Total</strong>
                                    Rp {{ number_format($application->total_price, 0, ',', '.') }}
                                </div>
                                <div class="meta-box">
                                    <strong>Metode Bayar</strong>
                                    {{ $application->payment_method_label }}
                                </div>
                                <div class="meta-box">
                                    <strong>Tanggal Submit</strong>
                                    {{ $application->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="meta-box">
                                    <strong>Domisili</strong>
                                    {{ $application->domicile ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Paspor</strong>
                                    {{ $application->has_passport_label ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Pernah ke Luar Negeri</strong>
                                    {{ $application->has_travel_history_label ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Status Saat Ini</strong>
                                    {{ $application->status_target_label }}
                                </div>
                            </div>

                            <div class="note-box">
                                <strong>Catatan Admin</strong>
                                <div class="muted">{{ $application->admin_notes ?: 'Belum ada catatan follow up dari admin.' }}</div>
                            </div>
                        </article>
                    @empty
                        <div class="empty">
                            <h4>Belum ada submission</h4>
                            <p>Isi form dulu, nanti datanya otomatis muncul di dashboard ini.</p>
                            <a href="{{ route('scholar.form') }}" class="btn-secondary">Ke Form</a>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</body>
</html>
