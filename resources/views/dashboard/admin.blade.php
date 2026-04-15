<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --navy:#0f172a;
            --navy-2:#1e293b;
            --blue:#2563eb;
            --blue-soft:#eff6ff;
            --line:#dbeafe;
            --text:#0f172a;
            --muted:#64748b;
            --panel:#ffffff;
            --bg:#edf4ff;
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
        .stat-card,.panel,.submission-card{background:#fff;border:1px solid #deebff;border-radius:24px;box-shadow:0 16px 45px rgba(15,23,42,.06)}
        .stat-card{padding:20px}
        .stat-card strong{display:block;font-size:13px;color:var(--muted);margin-bottom:10px}
        .stat-card .value{font-size:32px;font-weight:900;letter-spacing:-.04em}
        .stat-card .sub{margin-top:8px;color:var(--muted);font-size:13px}
        .panel{padding:22px}
        .panel-header{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:18px}
        .panel-header h3{margin:0 0 6px;font-size:20px}
        .panel-header p{margin:0;color:var(--muted)}
        .eyebrow{display:inline-flex;padding:6px 10px;border-radius:999px;background:var(--blue-soft);color:#1e40af;font-size:12px;font-weight:800}
        .notice{margin-bottom:16px;padding:12px 14px;border-radius:16px;background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
        .submission-list{display:grid;gap:16px}
        .submission-card{padding:22px}
        .submission-head{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap}
        .submission-head h4{margin:10px 0 6px;font-size:22px}
        .muted{color:var(--muted)}
        .meta-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:16px}
        .meta-box{padding:14px;border-radius:18px;background:#f8fbff;border:1px solid #e6efff}
        .meta-box strong{display:block;margin-bottom:6px;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
        .field-grid{display:grid;grid-template-columns:1fr 1.5fr;gap:14px;margin-top:16px}
        .field label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}
        .field select,.field textarea{width:100%;box-sizing:border-box;border:1px solid #cfe0ff;border-radius:16px;padding:13px 14px;font-size:14px;background:#fff}
        .field textarea{min-height:120px;resize:vertical}
        .actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:16px}
        .btn,.btn-secondary{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer;font-size:14px}
        .btn{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 18px 30px rgba(37,99,235,.18)}
        .btn-secondary{background:#fff;color:#1d4ed8;border:1px solid var(--line)}
        @media (max-width: 1200px){.stats{grid-template-columns:1fr 1fr}.meta-grid{grid-template-columns:1fr 1fr}.field-grid{grid-template-columns:1fr}}
        @media (max-width: 1000px){body{overflow:auto}.layout{grid-template-columns:1fr;height:auto}.sidebar,.main{height:auto;overflow:visible}.sidebar-card{margin-top:0}}
        @media (max-width: 760px){.main{padding:18px}.topbar,.panel-header,.submission-head{flex-direction:column}.stats,.meta-grid{grid-template-columns:1fr}.btn,.btn-secondary{width:100%}}
    </style>
</head>
<body>
    @php
        $totalApplications = $applications->count();
        $pendingApplications = $applications->where('status', 'pending')->count();
        $followUpApplications = $applications->where('status', 'need_follow_up')->count();
        $approvedApplications = $applications->where('status', 'approved')->count();
    @endphp
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                </div>
                <div>
                    <h1>Mediamaz Scholar</h1>
                    <p>Admin Dashboard</p>
                </div>
            </div>

            <div>
                <div class="nav-label" style="margin-bottom:10px;">Main Menu</div>
                <div class="nav-item active">
                    <div class="nav-icon">DB</div>
                    <div>
                        <strong>Dashboard</strong><br>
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
                <h3>Admin Panel</h3>
                <p>Update status, catatan follow up, dan pantau submission customer dari satu tempat.</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <h2>Dashboard Admin</h2>
                    <p>Tampilan ini dibikin buat kerja harian admin: baca data customer, update status, dan kasih catatan follow up tanpa pindah halaman.</p>
                </div>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <strong>Total Submission</strong>
                    <div class="value">{{ $totalApplications }}</div>
                    <div class="sub">Semua data yang masuk ke sistem</div>
                </div>
                <div class="stat-card">
                    <strong>Pending</strong>
                    <div class="value">{{ $pendingApplications }}</div>
                    <div class="sub">Belum disentuh atau belum diproses</div>
                </div>
                <div class="stat-card">
                    <strong>Need Follow Up</strong>
                    <div class="value">{{ $followUpApplications }}</div>
                    <div class="sub">Butuh tindak lanjut admin</div>
                </div>
                <div class="stat-card">
                    <strong>Approved</strong>
                    <div class="value">{{ $approvedApplications }}</div>
                    <div class="sub">Submission yang sudah selesai</div>
                </div>
            </div>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Manajemen Submission</h3>
                        <p>Update data customer langsung dari card masing-masing submission.</p>
                    </div>
                    <span class="eyebrow">{{ $totalApplications }} submission</span>
                </div>

                @if (session('status'))
                    <div class="notice">{{ session('status') }}</div>
                @endif

                <div class="submission-list">
                    @foreach ($applications as $application)
                        <article class="submission-card">
                            <div class="submission-head">
                                <div>
                                    <span class="eyebrow">Submission #{{ $application->id }}</span>
                                    <h4>{{ $application->full_name }} • {{ $application->service_name ?: $application->package_name }}</h4>
                                    <p class="muted" style="margin:0;">{{ $application->email }} @if($application->user) • akun dashboard: {{ $application->user->name }} @endif</p>
                                </div>
                                <div class="actions" style="margin-top:0;">
                                    <a href="{{ route('scholar.success', $application->id) }}" class="btn-secondary">Lihat Success Page</a>
                                    <a href="{{ route('scholar.preview', $application) }}" class="btn-secondary">Preview</a>
                                </div>
                            </div>

                            <div class="meta-grid">
                                <div class="meta-box">
                                    <strong>Status Rencana</strong>
                                    {{ $application->plan_status_label ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Domisili</strong>
                                    {{ $application->domicile ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Country Target</strong>
                                    {{ $application->country_target ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Jurusan</strong>
                                    {{ $application->current_challenge ?: '-' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Mentor</strong>
                                    {{ $application->mentor_name ?: 'Tidak dipilih' }}
                                </div>
                                <div class="meta-box">
                                    <strong>Total</strong>
                                    Rp {{ number_format($application->total_price, 0, ',', '.') }}
                                </div>
                                <div class="meta-box">
                                    <strong>Dibuat</strong>
                                    {{ $application->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="meta-box">
                                    <strong>Status Saat Ini</strong>
                                    {{ $application->status_target_label ?: '-' }}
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
                                    <strong>Bukti Bayar</strong>
                                    @if ($application->payment_proof_path)
                                        <a href="{{ Storage::disk('public')->url($application->payment_proof_path) }}" target="_blank">Lihat file</a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                                @csrf
                                @method('PATCH')
                                <div class="field-grid">
                                    <div class="field">
                                        <label for="status_{{ $application->id }}">Status</label>
                                        <select id="status_{{ $application->id }}" name="status">
                                            @foreach ($statusOptions as $value => $label)
                                                <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="admin_notes_{{ $application->id }}">Catatan Admin</label>
                                        <textarea id="admin_notes_{{ $application->id }}" name="admin_notes" placeholder="Tulis hasil follow up, next step, atau kendala customer...">{{ $application->admin_notes }}</textarea>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button type="submit" class="btn">Update Submission</button>
                                </div>
                            </form>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>
    </div>
</body>
</html>
