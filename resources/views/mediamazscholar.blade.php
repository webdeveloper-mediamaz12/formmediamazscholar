<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediamaz Scholar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#eff6ff;
            --panel:#ffffff;
            --line:#dbeafe;
            --line-strong:#bfdbfe;
            --text:#0f172a;
            --muted:#64748b;
            --blue:#1d4ed8;
            --blue-2:#2563eb;
            --soft:#f8fbff;
            --danger:#dc2626;
            --green:#16a34a;
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:linear-gradient(180deg,#eff6ff,#f8fbff);color:var(--text)}
        button,input,select,textarea{font:inherit}
        a{text-decoration:none}
        .site-shell{min-height:100vh;display:flex;flex-direction:column}
        .site-header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.82);backdrop-filter:blur(16px);border-bottom:1px solid rgba(191,219,254,.8)}
        .header-inner{max-width:1280px;margin:0 auto;padding:16px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px}
        .header-brand{display:flex;align-items:center;gap:14px;min-width:0}
        .header-logo{width:52px;height:52px;border-radius:16px;overflow:hidden;background:#fff;border:1px solid var(--line);flex-shrink:0}
        .header-logo img{width:100%;height:100%;object-fit:cover}
        .header-copy{min-width:0}
        .header-copy strong{display:block;font-size:16px;line-height:1.2}
        .header-copy span{display:block;color:var(--muted);font-size:13px;line-height:1.5}
        .header-actions{display:flex;align-items:center;gap:12px}
        .header-login{display:inline-flex;align-items:center;justify-content:center;padding:12px 18px;border-radius:999px;border:1px solid #cfe0ff;background:#fff;color:#1e3a8a;font-weight:800;box-shadow:0 10px 24px rgba(37,99,235,.08);transition:.2s ease}
        .header-login:hover{transform:translateY(-1px);border-color:#93c5fd}
        .container{max-width:1280px;margin:0 auto;padding:24px}
        .card{background:rgba(255,255,255,.9);backdrop-filter:blur(14px);border:1px solid var(--line);border-radius:28px;box-shadow:0 30px 70px rgba(15,23,42,.08);overflow:hidden}
        .topbar{padding:28px 30px;border-bottom:1px solid #edf4ff;background:linear-gradient(135deg,#ffffff,#f8fbff)}
        .brand{display:flex;align-items:center;gap:14px;margin-bottom:20px}
        .brand-logo{width:58px;height:58px;border-radius:18px;overflow:hidden;background:#fff;border:1px solid var(--line)}
        .brand-logo img{width:100%;height:100%;object-fit:cover}
        .brand h1{margin:0 0 4px;font-size:26px}
        .brand p{margin:0;color:var(--muted)}
        .steps{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
        .step{display:flex;align-items:center;gap:12px;padding:14px;border-radius:20px;background:#fff;border:1px solid #e6efff;opacity:.7;transition:.2s ease}
        .step.active,.step.done{opacity:1;border-color:var(--line-strong)}
        .step.done{background:#eff6ff}
        .step.hidden{display:none}
        .step-circle{width:38px;height:38px;border-radius:999px;background:#e2e8f0;color:var(--muted);display:flex;align-items:center;justify-content:center;font-weight:800}
        .step.active .step-circle,.step.done .step-circle{background:linear-gradient(135deg,var(--blue),var(--blue-2));color:#fff}
        .step span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)}
        .step strong{font-size:14px}
        .content{padding:26px}
        .panel{width:100%;background:#fff;border:1px solid #edf4ff;border-radius:24px;padding:28px}
        .panel-title{margin:0 0 8px;font-size:28px;letter-spacing:-.03em}
        .panel-subtitle{margin:0 0 22px;color:var(--muted);line-height:1.7}
        .step-page{display:none}
        .step-page.active{display:block}
        .grid-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .field{margin-bottom:18px}
        .field label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}
        .input,.textarea,.select{width:100%;border:1px solid #cfe0ff;border-radius:16px;padding:13px 14px;background:#fff;outline:none;transition:.2s ease}
        .textarea{min-height:120px;resize:vertical}
        .input:focus,.textarea:focus,.select:focus,.search-select-trigger:focus,.search-select.open .search-select-trigger,.upload-box:focus-within{border-color:var(--blue);box-shadow:0 0 0 4px rgba(29,78,216,.08)}
        .option-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
        .radio-card{display:flex;gap:12px;padding:16px;border:1px solid #dbeafe;border-radius:18px;background:#fff;cursor:pointer;transition:.2s ease}
        .radio-card:hover{transform:translateY(-1px);border-color:#93c5fd}
        .radio-card input{margin-top:4px;accent-color:var(--blue)}
        .radio-card strong{display:block;margin-bottom:4px}
        .radio-card p{margin:0;color:var(--muted);font-size:13px;line-height:1.6}
        .branch-box{padding:18px;border-radius:22px;border:1px solid #dbeafe;background:#f8fbff;margin-bottom:18px}
        .branch-title{margin:0 0 8px;font-size:18px}
        .branch-copy{margin:0 0 18px;color:var(--muted);line-height:1.7}
        .search-select{position:relative}
        .search-select-trigger{width:100%;border:1px solid #cfe0ff;border-radius:16px;padding:13px 14px;background:#fff;display:flex;align-items:center;justify-content:space-between;gap:12px;text-align:left;cursor:pointer}
        .search-select-value{display:flex;align-items:center;gap:10px;min-width:0;flex:1}
        .search-select-placeholder{color:var(--muted)}
        .search-select-actions{display:flex;align-items:center;gap:8px}
        .search-select-clear{display:none;border:none;background:transparent;color:var(--muted);font-size:18px;line-height:1;cursor:pointer;padding:0}
        .search-select.has-value .search-select-clear{display:inline-block}
        .search-select-caret{font-size:12px;color:var(--muted)}
        .search-select-panel{position:absolute;top:calc(100% + 8px);left:0;right:0;z-index:20;display:none;background:#fff;border:1px solid #dbe8ff;border-radius:18px;box-shadow:0 20px 40px rgba(15,23,42,.12);padding:12px}
        .search-select.open .search-select-panel{display:block}
        .search-select-input{width:100%;border:1px solid #d7e5ff;border-radius:12px;padding:11px 12px;outline:none;margin-bottom:10px}
        .search-select-list{max-height:260px;overflow:auto;display:grid;gap:6px}
        .search-select-option{border:none;border-radius:12px;background:#fff;padding:11px 12px;text-align:left;cursor:pointer}
        .search-select-option:hover,.search-select-option:focus,.search-select-option.is-selected{background:#eff6ff}
        .search-select-meta{display:block;font-size:11px;color:var(--muted);margin-bottom:2px}
        .search-select-empty{font-size:13px;color:var(--muted);padding:8px 6px}
        .service-grid,.mentor-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
        .service-list-column{display:grid;gap:16px}
        .service-card,.mentor-card{position:relative;border:1px solid #dbeafe;border-radius:24px;padding:22px;background:#fff;cursor:pointer;transition:.2s ease}
        .service-card:hover,.mentor-card:hover{transform:translateY(-2px);border-color:#93c5fd}
        .service-card.selected,.mentor-card.selected{border-color:#2563eb;box-shadow:0 18px 36px rgba(37,99,235,.14);background:linear-gradient(180deg,#ffffff,#f8fbff)}
        .service-card input,.mentor-card input{position:absolute;opacity:0;pointer-events:none}
        .service-head,.mentor-head{display:flex;justify-content:space-between;gap:12px;align-items:flex-start}
        .service-badge,.mentor-badge{display:inline-flex;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1e3a8a;font-size:11px;font-weight:800}
        .service-price,.mentor-price{font-weight:900;font-size:22px}
        .service-name,.mentor-name{margin:12px 0 4px;font-size:18px}
        .service-role,.mentor-role{margin:0 0 10px;color:var(--muted);font-size:13px}
        .service-list,.mentor-list{margin:0;padding-left:18px;color:var(--muted);font-size:13px;line-height:1.7}
        .service-caption{margin:4px 0 14px;color:var(--muted);font-size:13px;line-height:1.6}
        .service-pill-row{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
        .service-pill{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1e3a8a;font-size:11px;font-weight:800}
        .service-hero{margin-bottom:18px;padding:20px 22px;border-radius:24px;background:linear-gradient(135deg,#0f172a,#1d4ed8);color:#dbeafe}
        .service-hero-top{display:flex;justify-content:space-between;gap:14px;align-items:flex-start}
        .service-hero h3{margin:0;font-size:24px;color:#fff}
        .service-hero p{margin:8px 0 0;color:#cbd5e1;font-size:14px;line-height:1.7}
        .service-hero-badge{display:inline-flex;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.12);color:#bfdbfe;font-size:12px;font-weight:800}
        .service-selection-chip{display:none;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:#dbeafe;color:#1d4ed8;font-size:12px;font-weight:800}
        .service-card.selected .service-selection-chip{display:inline-flex}
        .service-card-top{display:flex;justify-content:space-between;gap:14px;align-items:flex-start;margin-bottom:8px}
        .service-card-pricing{display:flex;flex-direction:column;align-items:flex-end;gap:8px}
        .service-market-note{font-size:12px;color:var(--muted);text-align:right}
        .service-comparison{display:none;margin-top:18px;padding:18px;border-radius:20px;background:linear-gradient(180deg,#eff6ff,#f8fbff);border:1px solid #bfdbfe}
        .service-card.selected .service-comparison{display:block}
        .service-comparison-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:14px}
        .service-comparison-box{padding:14px;border-radius:18px;background:#fff;border:1px solid #dbeafe}
        .service-comparison-box strong{display:block;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px}
        .service-comparison-box span{display:block;font-size:24px;font-weight:900;color:#0f172a}
        .service-comparison-box small{display:block;margin-top:6px;color:var(--muted);line-height:1.6}
        .service-comparison-box.is-primary{background:linear-gradient(135deg,#dbeafe,#eff6ff);border-color:#93c5fd}
        .service-bars{display:grid;gap:10px}
        .service-bar-row{display:grid;grid-template-columns:110px minmax(0,1fr) auto;gap:10px;align-items:center}
        .service-bar-label{font-size:12px;font-weight:700;color:#334155}
        .service-bar-track{position:relative;height:10px;border-radius:999px;background:#dbeafe;overflow:hidden}
        .service-bar-fill{position:absolute;inset:0 auto 0 0;border-radius:999px}
        .service-bar-fill.primary{background:linear-gradient(135deg,#1d4ed8,#2563eb)}
        .service-bar-fill.secondary{background:linear-gradient(135deg,#94a3b8,#cbd5e1)}
        .service-bar-value{font-size:12px;font-weight:800;color:#0f172a;white-space:nowrap}
        .service-saving-banner{margin-top:14px;padding:14px 16px;border-radius:18px;background:#dcfce7;color:#166534;font-size:13px;line-height:1.7}
        .service-saving-banner strong{display:block;font-size:16px;color:#166534;margin-bottom:4px}
        .mentor-card{display:flex;flex-direction:column;height:100%;overflow:hidden}
        .mentor-photo-wrap{margin:14px 0 14px}
        .mentor-photo{position:relative;width:100%;aspect-ratio:5/4;border-radius:20px;overflow:hidden;background:linear-gradient(135deg,#dbeafe,#bfdbfe,#e0f2fe);display:flex;align-items:center;justify-content:center;color:#1e3a8a;font-size:42px;font-weight:900}
        .mentor-photo::after{content:"";position:absolute;inset:auto 0 0 0;height:42%;background:linear-gradient(180deg,rgba(15,23,42,0),rgba(15,23,42,.22))}
        .mentor-photo img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block}
        .mentor-meta{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px}
        .mentor-copy{min-width:0}
        .mentor-price-badge{display:inline-flex;align-items:center;padding:8px 12px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:800;white-space:nowrap}
        .mentor-note{margin:0 0 14px;color:var(--muted);font-size:13px;line-height:1.7}
        .mentor-list{margin-top:auto}
        .payment-card{padding:18px;border:1px solid #dbeafe;border-radius:22px;background:#fff;margin-bottom:14px}
        .payment-card.hidden{display:none}
        .payment-box{padding:18px;border-radius:18px;background:#f8fbff;border:1px dashed #bfdbfe}
        .payment-box strong{display:block;margin-bottom:6px}
        .upload-box{border:1px dashed #93c5fd;border-radius:20px;background:#f8fbff;padding:18px}
        .upload-box input{display:block;width:100%;margin-top:10px}
        .proof-preview{margin-top:14px;border:1px solid #dbeafe;border-radius:18px;background:#fff;padding:14px}
        .proof-preview img{max-width:100%;border-radius:14px}
        .summary-box{border:1px dashed #93c5fd;border-radius:18px;background:#f8fbff;padding:18px}
        .summary-row{display:flex;justify-content:space-between;gap:16px;padding:10px 0;border-bottom:1px dashed #d6e5ff;font-size:14px}
        .summary-row:last-child{border-bottom:none}
        .summary-row span:first-child{color:var(--muted)}
        .sidebar{display:flex;flex-direction:column;gap:16px}
        .sticky{position:sticky;top:24px}
        .side-box{padding:20px;border-radius:24px;background:#fff;border:1px solid #e5eefc}
        .side-title{margin:0 0 10px;font-size:17px}
        .side-copy{margin:0;color:var(--muted);line-height:1.7;font-size:13px}
        .service-highlight{margin-top:16px;padding:16px;border-radius:18px;background:#eff6ff}
        .service-highlight strong{display:block;margin-bottom:6px}
        .note{font-size:12px;color:var(--muted);line-height:1.6}
        .alert{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:14px 16px;border-radius:16px;margin-bottom:18px}
        .error-text{color:var(--danger);font-size:12px;margin-top:6px}
        .checkline{display:flex;align-items:flex-start;gap:10px;margin-top:12px}
        .checkline input{margin-top:4px;accent-color:var(--blue)}
        .nav-actions{display:flex;justify-content:space-between;gap:12px;margin-top:24px}
        .btn{border:none;border-radius:16px;padding:13px 18px;font-weight:800;cursor:pointer}
        .btn-primary{background:linear-gradient(135deg,var(--blue),var(--blue-2));color:#fff;box-shadow:0 12px 24px rgba(37,99,235,.2)}
        .btn-secondary{background:#eff6ff;color:#1e3a8a;border:1px solid #cfe0ff}
        .btn-success{background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff}
        .preview-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px}
        .promo-modal{position:fixed;inset:0;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:20px;z-index:60}
        .promo-modal.is-open{display:flex}
        .promo-dialog{position:relative;width:min(520px,100%);background:#fff;border-radius:24px;padding:14px;border:1px solid #dbeafe;box-shadow:0 24px 60px rgba(15,23,42,.28)}
        .promo-image{display:block;width:100%;height:auto;border-radius:18px;object-fit:contain}
        .promo-close{position:absolute;top:8px;right:8px;width:36px;height:36px;border:none;border-radius:999px;background:rgba(255,255,255,.92);font-size:22px;cursor:pointer}
        .site-footer{margin-top:auto;padding:0 24px 28px}
        .footer-card{max-width:1280px;margin:0 auto;background:linear-gradient(135deg,#0f172a,#1e3a8a);color:#e2e8f0;border-radius:28px;padding:28px 30px;box-shadow:0 24px 60px rgba(15,23,42,.18)}
        .footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:24px}
        .footer-brand{display:flex;align-items:flex-start;gap:14px}
        .footer-brand-logo{width:54px;height:54px;border-radius:18px;overflow:hidden;background:rgba(255,255,255,.1);border:1px solid rgba(191,219,254,.2);flex-shrink:0}
        .footer-brand-logo img{width:100%;height:100%;object-fit:cover}
        .footer-brand h3,.footer-title{margin:0 0 10px}
        .footer-copy,.footer-links a,.footer-bottom{color:#cbd5e1;font-size:14px;line-height:1.7}
        .footer-links{display:grid;gap:8px}
        .footer-links a{transition:.2s ease}
        .footer-links a:hover{color:#fff}
        .footer-bottom{margin-top:22px;padding-top:18px;border-top:1px solid rgba(191,219,254,.18);display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}
        @media (max-width: 1040px){.steps{grid-template-columns:1fr 1fr}.service-grid,.mentor-grid,.option-grid,.grid-2,.footer-grid,.service-comparison-grid{grid-template-columns:1fr}.service-bar-row{grid-template-columns:90px minmax(0,1fr) auto}}
        @media (max-width: 680px){.header-inner,.container,.site-footer{padding-left:14px;padding-right:14px}.header-inner{padding-top:14px;padding-bottom:14px;align-items:flex-start;flex-direction:column}.header-actions{width:100%}.header-login,.btn{width:100%}.topbar,.content,.footer-card,.panel{padding:18px}.steps{grid-template-columns:1fr}.nav-actions{flex-direction:column}}
        @media print{
            body *{visibility:hidden}
            body.print-preview #previewStep,
            body.print-preview #previewStep *{visibility:visible}
            body.print-preview #previewStep{position:absolute;inset:0;padding:0}
            body.print-preview .nav-actions,
            body.print-preview .preview-actions{display:none !important}
        }
    </style>
</head>
<body>
    @php
        $viewErrors = $errors ?? session('errors');
        $hasAnyErrors = $viewErrors ? $viewErrors->any() : false;
        $hasPaymentErrors = $viewErrors ? $viewErrors->hasAny(['payment_method', 'payment_proof']) : false;
        $hasMentorErrors = $viewErrors ? $viewErrors->hasAny(['mentor_id', 'package_id']) : false;
        $hasStepTwoErrors = $viewErrors ? $viewErrors->hasAny([
            'full_name',
            'whatsapp',
            'email',
            'domicile',
            'status_target',
            'has_passport',
            'has_travel_history',
            'study_goal',
            'country_target',
            'current_challenge',
            'english_test_status',
            'major_clarity',
            'country_clarity',
            'university_clarity',
            'confusion_area',
            'search_stage',
            'current_knowledge',
            'guidance_interest',
            'mentoring_preference',
            'preparation_timeline',
            'wants_initial_consultation',
        ]) : false;
        $hasAgreeError = $viewErrors ? $viewErrors->has('agree') : false;
    @endphp

    <div class="site-shell">
        <div class="promo-modal" id="promoModal" aria-hidden="true">
            <div class="promo-dialog" role="dialog" aria-modal="true" aria-label="Informasi promo">
                <button type="button" class="promo-close" id="promoCloseBtn" aria-label="Tutup popup">×</button>
                <img src="{{ asset('images/popup.jpg') }}" alt="Popup Mediamaz Scholar" class="promo-image">
            </div>
        </div>

        <header class="site-header">
            <div class="header-inner">
                <div class="header-brand">
                    <div class="header-logo">
                        <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                    </div>
                    <div class="header-copy">
                        <strong>Mediamaz Scholar</strong>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="{{ route('login') }}" class="header-login">Login</a>
                </div>
            </div>
        </header>

        <div class="container">
            <form method="POST" action="{{ route('scholar.submit') }}" id="scholarForm" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="topbar">
                        <div class="brand">
                            <div class="brand-logo">
                                <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo">
                            </div>
                            <div>
                                <h1>Mediamaz Scholar</h1>
                                <p>Form konsultasi study abroad, mentoring, dan pembayaran awal</p>
                            </div>
                        </div>

                        <div class="steps">
                            <div class="step active" data-step-indicator="1">
                                <div class="step-circle">1</div>
                                <div><span>Step 1</span><strong>Kondisi Awal</strong></div>
                            </div>
                            <div class="step" data-step-indicator="2">
                                <div class="step-circle">2</div>
                                <div><span>Step 2</span><strong>Data & Arah Studi</strong></div>
                            </div>
                            <div class="step" data-step-indicator="3" id="serviceIndicator">
                                <div class="step-circle">3</div>
                                <div><span>Step 3</span><strong>Pilih Layanan</strong></div>
                            </div>
                            <div class="step" data-step-indicator="4">
                                <div class="step-circle">4</div>
                                <div><span>Step 4</span><strong>Preview & Konfirmasi</strong></div>
                            </div>
                            <div class="step" data-step-indicator="5">
                                <div class="step-circle">5</div>
                                <div><span>Step 5</span><strong>Pembayaran</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="content">
                    <div class="panel">
                        @if ($viewErrors && $viewErrors->any())
                            <div class="alert">
                                <strong>Masih ada data yang belum valid.</strong><br>
                                Cek lagi field yang wajib diisi ya.
                            </div>
                        @endif

                        <section class="step-page active" data-step-page="1">
                            <h2 class="panel-title">Sebelumnya sudah punya rencana atau belum?</h2>
                            <p class="panel-subtitle">Pilih kondisi kamu sekarang. Dari sini flow form akan menyesuaikan otomatis.</p>

                            <div class="option-grid">
                                <label class="radio-card">
                                    <input type="radio" name="plan_status" value="sudah" {{ old('plan_status') === 'sudah' ? 'checked' : '' }}>
                                    <div>
                                        <strong>Sudah</strong>
                                        <p>Sudah punya gambaran jurusan, negara, dan ingin lanjut ke proses yang lebih terarah.</p>
                                    </div>
                                </label>
                                <label class="radio-card">
                                    <input type="radio" name="plan_status" value="belum" {{ old('plan_status') === 'belum' ? 'checked' : '' }}>
                                    <div>
                                        <strong>Belum</strong>
                                        <p>Masih bingung mulai dari mana dan butuh dibimbing dari nol sampai siap daftar.</p>
                                    </div>
                                </label>
                            </div>
                            @error('plan_status') <div class="error-text">{{ $message }}</div> @enderror
                        </section>

                        <section class="step-page" data-step-page="2">
                            <h2 class="panel-title">Data & Arah Studi</h2>
                            <p class="panel-subtitle">Isi bagian ini sesuai kondisi kamu sekarang. Kalau belum punya plan, kami akan tangkap titik bingungnya lebih detail.</p>

                            <div class="branch-box" id="plannedBranch">
                                <h3 class="branch-title">Flow Untuk Yang Sudah Punya Rencana</h3>
                                <p class="branch-copy">Isi tujuan studi dan data diri supaya tim kami bisa langsung follow up ke tahap yang lebih spesifik.</p>

                                <div class="field">
                                    <label>Jenjang studi yang ingin Anda ambil</label>
                                    <div class="option-grid">
                                        <label class="radio-card">
                                            <input type="radio" name="study_goal" value="s1" {{ old('study_goal') === 's1' ? 'checked' : '' }}>
                                            <div><strong>S1 / Bachelor Degree</strong><p>Untuk rencana studi jenjang sarjana di universitas luar negeri.</p></div>
                                        </label>
                                        <label class="radio-card">
                                            <input type="radio" name="study_goal" value="s2" {{ old('study_goal') === 's2' ? 'checked' : '' }}>
                                            <div><strong>S2 / Master Degree</strong><p>Untuk kandidat yang ingin lanjut studi pascasarjana atau profesional.</p></div>
                                        </label>
                                        <label class="radio-card">
                                            <input type="radio" name="study_goal" value="s3" {{ old('study_goal') === 's3' ? 'checked' : '' }}>
                                            <div><strong>S3 / Doctoral Degree</strong><p>Untuk rencana studi doktoral atau jalur riset.</p></div>
                                        </label>
                                        <label class="radio-card">
                                            <input type="radio" name="study_goal" value="belum_yakin" {{ old('study_goal') === 'belum_yakin' ? 'checked' : '' }}>
                                            <div><strong>Belum yakin</strong><p>Kalau jenjang studinya masih dipertimbangkan.</p></div>
                                        </label>
                                    </div>
                                    @error('study_goal') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="field">
                                    <label for="country_target">Di negara mana Anda ingin melanjutkan studi?</label>
                                    <div class="search-select" id="countrySelect">
                                        <input type="hidden" id="country_target" name="country_target" value="{{ old('country_target') }}">
                                        <button type="button" class="search-select-trigger" id="countrySelectTrigger" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="search-select-value" id="countrySelectValue"><span class="search-select-placeholder">Pilih negara tujuan</span></span>
                                            <span class="search-select-actions">
                                                <span class="search-select-clear" id="countrySelectClear" aria-label="Hapus pilihan">×</span>
                                                <span class="search-select-caret">▼</span>
                                            </span>
                                        </button>
                                        <div class="search-select-panel" id="countrySelectPanel">
                                            <input type="text" class="search-select-input" id="countrySearchInput" placeholder="Cari negara...">
                                            <div class="search-select-list" id="countrySelectList" role="listbox">
                                                <button type="button" class="search-select-option country-option" data-value="Australia" data-label="🇦🇺 Australia">🇦🇺 Australia</button>
                                                <button type="button" class="search-select-option country-option" data-value="Malaysia" data-label="🇲🇾 Malaysia">🇲🇾 Malaysia</button>
                                                <button type="button" class="search-select-option country-option" data-value="Inggris (UK)" data-label="🇬🇧 Inggris (UK)">🇬🇧 Inggris (UK)</button>
                                                <button type="button" class="search-select-option country-option" data-value="Amerika Serikat" data-label="🇺🇸 Amerika Serikat">🇺🇸 Amerika Serikat</button>
                                                <button type="button" class="search-select-option country-option" data-value="Kanada" data-label="🇨🇦 Kanada">🇨🇦 Kanada</button>
                                                <button type="button" class="search-select-option country-option" data-value="Jepang" data-label="🇯🇵 Jepang">🇯🇵 Jepang</button>
                                                <button type="button" class="search-select-option country-option" data-value="Jerman" data-label="🇩🇪 Jerman">🇩🇪 Jerman</button>
                                                <button type="button" class="search-select-option country-option" data-value="Singapura" data-label="🇸🇬 Singapura">🇸🇬 Singapura</button>
                                                <button type="button" class="search-select-option country-option" data-value="Korea Selatan" data-label="🇰🇷 Korea Selatan">🇰🇷 Korea Selatan</button>
                                                <button type="button" class="search-select-option country-option" data-value="China" data-label="🇨🇳 China">🇨🇳 China</button>
                                                <button type="button" class="search-select-option country-option" data-value="Belanda" data-label="🇳🇱 Belanda">🇳🇱 Belanda</button>
                                                <button type="button" class="search-select-option country-option" data-value="Prancis" data-label="🇫🇷 Prancis">🇫🇷 Prancis</button>
                                                <button type="button" class="search-select-option country-option" data-value="Turki" data-label="🇹🇷 Turki">🇹🇷 Turki</button>
                                                <button type="button" class="search-select-option country-option" data-value="Mesir" data-label="🇪🇬 Mesir">🇪🇬 Mesir</button>
                                                <button type="button" class="search-select-option country-option" data-value="Selandia Baru" data-label="🇳🇿 Selandia Baru">🇳🇿 Selandia Baru</button>
                                            </div>
                                            <div class="search-select-empty" id="countrySelectEmpty" style="display:none;">Negara tidak ditemukan.</div>
                                        </div>
                                    </div>
                                    @error('country_target') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="field">
                                    <label for="current_challenge">Jurusan atau program yang ingin dipilih</label>
                                    <div class="search-select" id="programSelect">
                                        <input type="hidden" id="current_challenge" name="current_challenge" value="{{ old('current_challenge') }}">
                                        <button type="button" class="search-select-trigger" id="programSelectTrigger" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="search-select-value" id="programSelectValue"><span class="search-select-placeholder">Pilih jurusan / program</span></span>
                                            <span class="search-select-actions">
                                                <span class="search-select-clear" id="programSelectClear" aria-label="Hapus pilihan jurusan">×</span>
                                                <span class="search-select-caret">▼</span>
                                            </span>
                                        </button>
                                        <div class="search-select-panel" id="programSelectPanel">
                                            <input type="text" class="search-select-input" id="programSearchInput" placeholder="Cari jurusan...">
                                            <div class="search-select-list" id="programSelectList" role="listbox">
                                                @foreach ($programGroups as $category => $programs)
                                                    @foreach ($programs as $program)
                                                        <button type="button" class="search-select-option program-option" data-value="{{ $program }}" data-label="{{ $program }}" data-category="{{ $category }}">
                                                            <span><span class="search-select-meta">{{ $category }}</span>{{ $program }}</span>
                                                        </button>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                            <div class="search-select-empty" id="programSelectEmpty" style="display:none;">Jurusan tidak ditemukan.</div>
                                        </div>
                                    </div>
                                    @error('current_challenge') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="field">
                                    <label>Kondisi persiapan studi saat ini</label>
                                    <div class="option-grid">
                                        <label class="radio-card">
                                            <input type="radio" name="english_test_status" value="belum_ada" {{ old('english_test_status') === 'belum_ada' ? 'checked' : '' }}>
                                            <div><strong>Masih tahap awal</strong><p>Baru mulai riset kampus, negara, dan kebutuhan pendaftaran.</p></div>
                                        </label>
                                        <label class="radio-card">
                                            <input type="radio" name="english_test_status" value="sedang_persiapan" {{ old('english_test_status') === 'sedang_persiapan' ? 'checked' : '' }}>
                                            <div><strong>Sedang persiapan</strong><p>Sudah punya rencana awal dan sedang menyiapkan dokumen atau tes bahasa.</p></div>
                                        </label>
                                    </div>
                                    @error('english_test_status') <div class="error-text">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="branch-box" id="exploratoryBranch">
                                <h3 class="branch-title">Flow Untuk Yang Masih Bingung</h3>
                                <p class="branch-copy">Bagian ini bantu kami memahami titik bingung kamu supaya mentor dan roadmap yang dikasih nanti lebih pas.</p>

                                <div class="grid-2">
                                    <div class="field">
                                        <label>Apakah jurusan sudah jelas?</label>
                                        <select class="select" name="major_clarity" id="major_clarity">
                                            <option value="">Pilih jawaban</option>
                                            <option value="sudah" @selected(old('major_clarity') === 'sudah')>Sudah</option>
                                            <option value="belum" @selected(old('major_clarity') === 'belum')>Belum</option>
                                        </select>
                                        @error('major_clarity') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label>Apakah negara sudah jelas?</label>
                                        <select class="select" name="country_clarity" id="country_clarity">
                                            <option value="">Pilih jawaban</option>
                                            <option value="sudah" @selected(old('country_clarity') === 'sudah')>Sudah</option>
                                            <option value="belum" @selected(old('country_clarity') === 'belum')>Belum</option>
                                        </select>
                                        @error('country_clarity') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label>Apakah universitas sudah jelas?</label>
                                        <select class="select" name="university_clarity" id="university_clarity">
                                            <option value="">Pilih jawaban</option>
                                            <option value="sudah" @selected(old('university_clarity') === 'sudah')>Sudah</option>
                                            <option value="belum" @selected(old('university_clarity') === 'belum')>Belum</option>
                                        </select>
                                        @error('university_clarity') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label>Jika ada program yang membantu Anda, apakah Anda tertarik ikut?</label>
                                        <select class="select" name="guidance_interest" id="guidance_interest">
                                            <option value="">Pilih jawaban</option>
                                            <option value="yes" @selected(old('guidance_interest') === 'yes')>Tertarik</option>
                                            <option value="no" @selected(old('guidance_interest') === 'no')>Belum tertarik</option>
                                        </select>
                                        @error('guidance_interest') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="confusion_area">Jika belum, bagian mana yang paling membingungkan bagi Anda?</label>
                                    <textarea class="textarea" name="confusion_area" id="confusion_area">{{ old('confusion_area') }}</textarea>
                                    @error('confusion_area') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="field">
                                    <label for="search_stage">Apakah Anda masih dalam tahap mencari informasi atau belum mulai sama sekali?</label>
                                    <textarea class="textarea" name="search_stage" id="search_stage">{{ old('search_stage') }}</textarea>
                                    @error('search_stage') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="field">
                                    <label for="current_knowledge">Sejauh ini, apa saja yang sudah Anda ketahui tentang studi lanjut?</label>
                                    <textarea class="textarea" name="current_knowledge" id="current_knowledge">{{ old('current_knowledge') }}</textarea>
                                    @error('current_knowledge') <div class="error-text">{{ $message }}</div> @enderror
                                </div>

                                <div class="grid-2">
                                    <div class="field">
                                        <label>Lebih nyaman dibimbing secara</label>
                                        <select class="select" name="mentoring_preference" id="mentoring_preference">
                                            <option value="">Pilih model bimbingan</option>
                                            <option value="one_on_one" @selected(old('mentoring_preference') === 'one_on_one')>1-on-1 (personal mentoring)</option>
                                            <option value="group" @selected(old('mentoring_preference') === 'group')>Group mentoring</option>
                                        </select>
                                        @error('mentoring_preference') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label>Kapan berencana mulai mempersiapkan studi?</label>
                                        <select class="select" name="preparation_timeline" id="preparation_timeline">
                                            <option value="">Pilih waktu</option>
                                            <option value="tahun_ini" @selected(old('preparation_timeline') === 'tahun_ini')>Tahun ini</option>
                                            <option value="tahun_depan" @selected(old('preparation_timeline') === 'tahun_depan')>Tahun depan</option>
                                        </select>
                                        @error('preparation_timeline') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="field">
                                    <label>Jika kami bantu arahkan dari nol sampai siap daftar, apakah Anda ingin dijadwalkan sesi konsultasi awal?</label>
                                    <div class="option-grid">
                                        <label class="radio-card">
                                            <input type="radio" name="wants_initial_consultation" value="yes" {{ old('wants_initial_consultation') === 'yes' ? 'checked' : '' }}>
                                            <div><strong>Ya</strong><p>Saya ingin dijadwalkan sesi konsultasi awal.</p></div>
                                        </label>
                                        <label class="radio-card">
                                            <input type="radio" name="wants_initial_consultation" value="no" {{ old('wants_initial_consultation') === 'no' ? 'checked' : '' }}>
                                            <div><strong>Belum</strong><p>Belum ingin dijadwalkan untuk sekarang.</p></div>
                                        </label>
                                    </div>
                                    @error('wants_initial_consultation') <div class="error-text">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="branch-box">
                                <h3 class="branch-title">Data Diri</h3>
                                <p class="branch-copy">Bagian ini tetap wajib diisi untuk kebutuhan follow up admin.</p>

                                <div class="grid-2">
                                    <div class="field">
                                        <label for="full_name">Nama lengkap</label>
                                        <input class="input" type="text" id="full_name" name="full_name" value="{{ old('full_name') }}">
                                        @error('full_name') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label for="whatsapp">Nomor WhatsApp</label>
                                        <input class="input" type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}">
                                        @error('whatsapp') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label for="email">Email aktif</label>
                                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}">
                                        @error('email') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label for="domicile">Domisili</label>
                                        <input class="input" type="text" id="domicile" name="domicile" value="{{ old('domicile') }}">
                                        @error('domicile') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label for="status_target">Status saat ini</label>
                                        <select class="select" id="status_target" name="status_target">
                                            <option value="">Pilih status</option>
                                            <option value="pelajar" @selected(old('status_target') === 'pelajar')>Pelajar</option>
                                            <option value="mahasiswa" @selected(old('status_target') === 'mahasiswa')>Mahasiswa</option>
                                            <option value="fresh_graduate" @selected(old('status_target') === 'fresh_graduate')>Fresh Graduate</option>
                                            <option value="karyawan" @selected(old('status_target') === 'karyawan')>Karyawan</option>
                                        </select>
                                        @error('status_target') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="field">
                                        <label for="has_passport">Apakah sudah memiliki paspor?</label>
                                        <select class="select" id="has_passport" name="has_passport">
                                            <option value="">Pilih jawaban</option>
                                            <option value="yes" @selected(old('has_passport') === 'yes')>Ya</option>
                                            <option value="no" @selected(old('has_passport') === 'no')>Tidak</option>
                                        </select>
                                        @error('has_passport') <div class="error-text">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="has_travel_history">Apakah pernah ke luar negeri?</label>
                                    <select class="select" id="has_travel_history" name="has_travel_history">
                                        <option value="">Pilih jawaban</option>
                                        <option value="yes" @selected(old('has_travel_history') === 'yes')>Ya</option>
                                        <option value="no" @selected(old('has_travel_history') === 'no')>Tidak</option>
                                    </select>
                                    @error('has_travel_history') <div class="error-text">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </section>

                        <section class="step-page" data-step-page="3">
                            <div id="plannedServiceStep">
                                <h2 class="panel-title">Pilih Layanan</h2>
                                <p class="panel-subtitle">Pilih layanan yang paling relevan untuk kebutuhan berikutnya. Begitu kamu klik satu layanan, ringkasan value dan market comparison langsung muncul di kartu yang sama supaya nggak perlu pindah fokus atau scroll ke panel lain.</p>

                                <div class="service-hero">
                                    <div class="service-hero-top">
                                        <div>
                                            <h3>Pilih, lihat value, lalu lanjut</h3>
                                            <p>Setiap kartu sekarang langsung menampilkan perbandingan harga saat dipilih. Fokus user tetap di satu area, jadi keputusan terasa lebih cepat dan nyaman.</p>
                                        </div>
                                        <span class="service-hero-badge">No extra scroll</span>
                                    </div>
                                </div>

                                <div class="service-list-column">
                                    @foreach ($packageServices as $service)
                                        @php
                                            $marketStarter = (int) round($service['price'] * 1.28, -4);
                                            $marketPremium = (int) round($service['price'] * 1.52, -4);
                                            $saving = $marketStarter - $service['price'];
                                            $highestPrice = max($service['price'], $marketStarter, $marketPremium, 1);
                                            $primaryWidth = max(18, (int) round(($service['price'] / $highestPrice) * 100));
                                            $starterWidth = max(18, (int) round(($marketStarter / $highestPrice) * 100));
                                            $premiumWidth = max(18, (int) round(($marketPremium / $highestPrice) * 100));
                                        @endphp
                                        <label class="service-card{{ old('package_id') === $service['id'] ? ' selected' : '' }}" data-service-card>
                                            <input type="radio" name="package_id" value="{{ $service['id'] }}" data-service-name="{{ $service['name'] }}" data-service-price="{{ $service['price'] }}" data-service-category="{{ $service['category'] }}" data-market-starter="{{ $marketStarter }}" data-market-premium="{{ $marketPremium }}" data-service-saving="{{ $saving }}" {{ old('package_id') === $service['id'] ? 'checked' : '' }}>
                                            <div class="service-card-top">
                                                <div>
                                                    <span class="service-badge">{{ $service['category'] }}</span>
                                                    <h3 class="service-name">{{ $service['name'] }}</h3>
                                                    <p class="service-caption">Pendampingan terarah dengan positioning harga yang tetap efisien untuk layanan sejenis.</p>
                                                </div>
                                                <div class="service-card-pricing">
                                                    <div class="service-price">Rp {{ number_format($service['price'], 0, ',', '.') }}</div>
                                                    <div class="service-selection-chip">Dipilih</div>
                                                    <div class="service-market-note">Pasaran mulai Rp {{ number_format($marketStarter, 0, ',', '.') }}</div>
                                                </div>
                                            </div>
                                            <div class="service-pill-row">
                                                <span class="service-pill">Mediamaz lebih hemat</span>
                                                <span class="service-pill">Hemat sekitar Rp {{ number_format($saving, 0, ',', '.') }}</span>
                                            </div>
                                            <ul class="service-list">
                                                @foreach ($service['description'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>

                                            <div class="service-comparison">
                                                <div class="service-comparison-grid">
                                                    <div class="service-comparison-box is-primary">
                                                        <strong>Harga Mediamaz</strong>
                                                        <span>Rp {{ number_format($service['price'], 0, ',', '.') }}</span>
                                                        <small>Harga aktif untuk layanan yang sedang kamu pilih.</small>
                                                    </div>
                                                    <div class="service-comparison-box">
                                                        <strong>Harga Pasaran</strong>
                                                        <span>Rp {{ number_format($marketStarter, 0, ',', '.') }}</span>
                                                        <small>Simulasi harga awal layanan sejenis di luar Mediamaz.</small>
                                                    </div>
                                                </div>

                                                <div class="service-bars">
                                                    <div class="service-bar-row">
                                                        <div class="service-bar-label">Mediamaz</div>
                                                        <div class="service-bar-track"><span class="service-bar-fill primary" style="width:{{ $primaryWidth }}%;"></span></div>
                                                        <div class="service-bar-value">Rp {{ number_format($service['price'], 0, ',', '.') }}</div>
                                                    </div>
                                                    <div class="service-bar-row">
                                                        <div class="service-bar-label">Kompetitor A</div>
                                                        <div class="service-bar-track"><span class="service-bar-fill secondary" style="width:{{ $starterWidth }}%;"></span></div>
                                                        <div class="service-bar-value">Rp {{ number_format($marketStarter, 0, ',', '.') }}</div>
                                                    </div>
                                                    <div class="service-bar-row">
                                                        <div class="service-bar-label">Kompetitor B</div>
                                                        <div class="service-bar-track"><span class="service-bar-fill secondary" style="width:{{ $premiumWidth }}%;"></span></div>
                                                        <div class="service-bar-value">Rp {{ number_format($marketPremium, 0, ',', '.') }}</div>
                                                    </div>
                                                </div>

                                                <div class="service-saving-banner">
                                                    <strong>Hemat Rp {{ number_format($saving, 0, ',', '.') }}</strong>
                                                    Layanan ini tetap kompetitif dan lebih ramah budget dibanding simulasi harga pasaran awal.
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('package_id') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div id="mentorServiceStep">
                                <h2 class="panel-title">Pilih Mentor</h2>
                                <p class="panel-subtitle">Step ini khusus untuk yang masih butuh arahan dari nol. Pilih mentor yang paling cocok dengan kebutuhan kamu.</p>

                                <div class="mentor-grid">
                                    @foreach ($mentors as $mentor)
                                        <label class="mentor-card{{ old('mentor_id') === $mentor['id'] ? ' selected' : '' }}" data-mentor-card>
                                            <input type="radio" name="mentor_id" value="{{ $mentor['id'] }}" data-mentor-name="{{ $mentor['name'] }}" data-mentor-role="{{ $mentor['role'] }}" data-mentor-price="{{ $mentor['price'] }}" {{ old('mentor_id') === $mentor['id'] ? 'checked' : '' }}>
                                            <div class="mentor-head">
                                                <span class="mentor-badge">Mentor Pilihan</span>
                                            </div>
                                            <div class="mentor-photo-wrap">
                                                <div class="mentor-photo">
                                                    @if (!empty($mentor['photo']))
                                                        <img src="{{ $mentor['photo'] }}" alt="{{ $mentor['name'] }}">
                                                    @else
                                                        {{ strtoupper(substr($mentor['name'], 0, 1)) }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="mentor-meta">
                                                <div class="mentor-copy">
                                                    <h3 class="mentor-name">{{ $mentor['name'] }}</h3>
                                                    <p class="mentor-role">{{ $mentor['role'] }}</p>
                                                </div>
                                                <div class="mentor-price-badge">Rp {{ number_format($mentor['price'], 0, ',', '.') }}</div>
                                            </div>
                                            <p class="mentor-note">Mentor ini cocok untuk bantu kamu menyusun langkah awal, validasi arah studi, dan menentukan next step yang realistis.</p>
                                            <ul class="mentor-list">
                                                <li>Sesi mentoring terarah untuk study abroad.</li>
                                                <li>Cocok untuk bantu bikin roadmap dan next step.</li>
                                                <li>Akan dibaca admin untuk follow up yang lebih relevan.</li>
                                            </ul>
                                        </label>
                                    @endforeach
                                </div>
                                @error('mentor_id') <div class="error-text">{{ $message }}</div> @enderror
                            </div>
                        </section>

                        <section class="step-page" data-step-page="4" id="previewStep">
                            <h2 class="panel-title">Preview & Konfirmasi</h2>
                            <p class="panel-subtitle">Cek ringkasan data sebelum lanjut ke pembayaran. Kamu juga bisa unduh versi PDF preview dari data yang sudah diisi.</p>

                            <div class="summary-box">
                                <div class="summary-row"><span>Status rencana</span><strong id="review-plan-status">-</strong></div>
                                <div class="summary-row"><span>Nama lengkap</span><strong id="review-full-name">-</strong></div>
                                <div class="summary-row"><span>WhatsApp</span><strong id="review-whatsapp">-</strong></div>
                                <div class="summary-row"><span>Email</span><strong id="review-email">-</strong></div>
                                <div class="summary-row"><span>Domisili</span><strong id="review-domicile">-</strong></div>
                                <div class="summary-row"><span>Status saat ini</span><strong id="review-status-target">-</strong></div>
                                <div class="summary-row"><span>Negara</span><strong id="review-country">-</strong></div>
                                <div class="summary-row"><span>Jurusan</span><strong id="review-program">-</strong></div>
                                <div class="summary-row"><span>Mentor</span><strong id="review-mentor">Tidak dipilih</strong></div>
                                <div class="summary-row"><span>Layanan</span><strong id="review-service">-</strong></div>
                                <div class="summary-row"><span>Total</span><strong id="review-total">-</strong></div>
                            </div>

                            <div class="preview-actions">
                                <button type="button" class="btn btn-secondary" id="downloadPreviewBtn">Unduh PDF Preview</button>
                            </div>
                        </section>

                        <section class="step-page" data-step-page="5">
                            <h2 class="panel-title">Pembayaran</h2>
                            <p class="panel-subtitle">Pilih metode pembayaran, lalu upload bukti bayar agar admin bisa langsung follow up.</p>

                            <div class="summary-box" style="margin-bottom:18px;">
                                <div class="summary-row">
                                    <span>Layanan</span>
                                    <strong id="payment-service-name">Belum dipilih</strong>
                                </div>
                                <div class="summary-row">
                                    <span>Total</span>
                                    <strong id="payment-service-total">Rp 0</strong>
                                </div>
                            </div>

                            <div class="field">
                                <label>Metode pembayaran</label>
                                <div class="option-grid">
                                    @foreach ($paymentMethods as $key => $method)
                                        <label class="radio-card">
                                            <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method') === $key ? 'checked' : '' }}>
                                            <div>
                                                <strong>{{ $method['label'] }}</strong>
                                                <p>
                                                    @if ($key === 'transfer')
                                                        Lihat nomor rekening resmi setelah metode ini dipilih.
                                                    @elseif ($key === 'qris')
                                                        Scan QRIS dan upload bukti bayar setelah transfer selesai.
                                                    @else
                                                        Admin akan follow up skema cicilan internal secara manual.
                                                    @endif
                                                </p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('payment_method') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="payment-card hidden" id="transferInfo">
                                <div class="payment-box">
                                    <strong>Transfer Bank</strong>
                                    <div>Bank: {{ $paymentMethods['transfer']['account_bank'] }}</div>
                                    <div>No. Rekening: {{ $paymentMethods['transfer']['account_number'] }}</div>
                                    <div>Atas Nama: {{ $paymentMethods['transfer']['account_name'] }}</div>
                                </div>
                            </div>

                            <div class="payment-card hidden" id="qrisInfo">
                                <div class="payment-box">
                                    <strong>QRIS</strong>
                                    @if ($qrisImageUrl)
                                        <img src="{{ $qrisImageUrl }}" alt="QRIS Mediamaz Scholar" style="max-width:220px;width:100%;border-radius:18px;margin-top:12px;">
                                    @else
                                        <div class="note" style="margin-top:10px;">Tambahkan file <code>public/images/qris.jpg</code> agar gambar QRIS tampil di sini.</div>
                                    @endif
                                </div>
                            </div>

                            <div class="payment-card hidden" id="installmentInfo">
                                <div class="payment-box">
                                    <strong>Cicilan Internal</strong>
                                    <div class="note">Tim admin akan follow up manual untuk skema pembayaran bertahap setelah form masuk.</div>
                                </div>
                            </div>

                            <div class="field">
                                <label for="payment_proof">Upload bukti pembayaran</label>
                                <div class="upload-box">
                                    <div class="note">Format: JPG, PNG, atau PDF. Maksimal 4 MB.</div>
                                    <input type="file" name="payment_proof" id="payment_proof" accept=".jpg,.jpeg,.png,.pdf">
                                </div>
                                @error('payment_proof') <div class="error-text">{{ $message }}</div> @enderror
                                <div class="proof-preview" id="proofPreview" style="display:none;"></div>
                            </div>

                            <label class="checkline">
                                <input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }}>
                                <span>Saya menyetujui data ini diproses oleh tim Mediamaz Scholar untuk kebutuhan konsultasi, pembayaran, follow up admin, dan pengiriman notifikasi.</span>
                            </label>
                            @error('agree') <div class="error-text">{{ $message }}</div> @enderror
                        </section>

                        <div class="nav-actions">
                            <button type="button" class="btn btn-secondary" id="prevBtn">Kembali</button>
                            <button type="button" class="btn btn-primary" id="nextBtn">Lanjut</button>
                            <button type="submit" class="btn btn-success" id="submitBtn" style="display:none;">Kirim Form</button>
                        </div>
                    </div>

                    </div>
                </div>
            </form>
        </div>

        <footer class="site-footer">
            <div class="footer-card">
                <div class="footer-grid">
                    <div>
                        <div class="footer-brand">
                            <div class="footer-brand-logo">
                                <img src="{{ asset('images/mediamazsc.png') }}" alt="Logo Mediamaz Scholar">
                            </div>
                            <div>
                                <h3>Mediamaz Scholar</h3>
                                <div class="footer-copy">Partner untuk konsultasi study abroad, pemilihan program, mentoring, dan pendampingan awal sampai siap lanjut ke proses berikutnya.</div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="footer-title">Navigasi</h3>
                        <div class="footer-links">
                            <a href="{{ route('scholar.form') }}">Form Konsultasi</a>
                            <a href="{{ route('login') }}">Login</a>
                            <a href="{{ route('register') }}">Register</a>
                        </div>
                    </div>
                    <div>
                        <h3 class="footer-title">Layanan</h3>
                        <div class="footer-links">
                            <a href="{{ route('scholar.form') }}">Study Abroad Planning</a>
                            <a href="{{ route('scholar.form') }}">Mentoring & Consultation</a>
                            <a href="{{ route('scholar.form') }}">Payment Confirmation</a>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>&copy; {{ date('Y') }} Mediamaz Scholar. All rights reserved.</span>
                    <span>Build your study abroad path with clear guidance.</span>
                </div>
            </div>
        </footer>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 5;
        const hasAnyErrors = @json($hasAnyErrors);
        const hasPaymentErrors = @json($hasPaymentErrors);
        const hasMentorErrors = @json($hasMentorErrors);
        const hasStepTwoErrors = @json($hasStepTwoErrors);
        const hasAgreeError = @json($hasAgreeError);

        const pages = document.querySelectorAll('[data-step-page]');
        const indicators = document.querySelectorAll('[data-step-indicator]');
        const serviceIndicator = document.getElementById('serviceIndicator');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const scholarForm = document.getElementById('scholarForm');
        const promoModal = document.getElementById('promoModal');
        const promoCloseBtn = document.getElementById('promoCloseBtn');
        const downloadPreviewBtn = document.getElementById('downloadPreviewBtn');

        const countrySelect = document.getElementById('countrySelect');
        const countryInput = document.getElementById('country_target');
        const countryTrigger = document.getElementById('countrySelectTrigger');
        const countryValue = document.getElementById('countrySelectValue');
        const countrySearchInput = document.getElementById('countrySearchInput');
        const countryOptions = Array.from(document.querySelectorAll('.country-option'));
        const countryEmpty = document.getElementById('countrySelectEmpty');
        const countryClear = document.getElementById('countrySelectClear');

        const programSelect = document.getElementById('programSelect');
        const programInput = document.getElementById('current_challenge');
        const programTrigger = document.getElementById('programSelectTrigger');
        const programValue = document.getElementById('programSelectValue');
        const programSearchInput = document.getElementById('programSearchInput');
        const programOptions = Array.from(document.querySelectorAll('.program-option'));
        const programEmpty = document.getElementById('programSelectEmpty');
        const programClear = document.getElementById('programSelectClear');

        const plannedBranch = document.getElementById('plannedBranch');
        const exploratoryBranch = document.getElementById('exploratoryBranch');
        const transferInfo = document.getElementById('transferInfo');
        const qrisInfo = document.getElementById('qrisInfo');
        const installmentInfo = document.getElementById('installmentInfo');
        const proofInput = document.getElementById('payment_proof');
        const proofPreview = document.getElementById('proofPreview');
        const plannedServiceStep = document.getElementById('plannedServiceStep');
        const mentorServiceStep = document.getElementById('mentorServiceStep');
        function formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
        }

        function selectedPlanStatus() {
            return document.querySelector('input[name="plan_status"]:checked')?.value || '';
        }

        function isPlannedFlow() {
            return selectedPlanStatus() === 'sudah';
        }

        function activeSteps() {
            return [1, 2, 3, 4, 5];
        }

        function previousStep(step) {
            const steps = activeSteps();
            const index = steps.indexOf(step);
            return index > 0 ? steps[index - 1] : step;
        }

        function nextStep(step) {
            const steps = activeSteps();
            const index = steps.indexOf(step);
            return index >= 0 && index < steps.length - 1 ? steps[index + 1] : step;
        }

        function updateStepUI() {
            pages.forEach(page => {
                page.classList.toggle('active', Number(page.dataset.stepPage) === currentStep);
            });

            const steps = activeSteps();
            indicators.forEach(indicator => {
                const step = Number(indicator.dataset.stepIndicator);
                indicator.classList.remove('active', 'done', 'hidden');

                if (!steps.includes(step)) {
                    indicator.classList.add('hidden');
                    return;
                }

                if (step < currentStep && steps.indexOf(step) < steps.indexOf(currentStep)) {
                    indicator.classList.add('done');
                    indicator.querySelector('.step-circle').textContent = '✓';
                } else {
                    indicator.querySelector('.step-circle').textContent = step;
                }

                if (step === currentStep) {
                    indicator.classList.add('active');
                }
            });

            serviceIndicator.classList.remove('hidden');
            plannedBranch.style.display = isPlannedFlow() ? 'block' : 'none';
            exploratoryBranch.style.display = isPlannedFlow() ? 'none' : 'block';
            plannedServiceStep.style.display = isPlannedFlow() ? 'block' : 'none';
            mentorServiceStep.style.display = isPlannedFlow() ? 'none' : 'block';
            serviceIndicator.querySelector('strong').textContent = isPlannedFlow() ? 'Pilih Layanan' : 'Pilih Mentor';

            prevBtn.style.display = currentStep === 1 ? 'none' : 'inline-block';
            nextBtn.style.display = currentStep === activeSteps()[activeSteps().length - 1] ? 'none' : 'inline-block';
            submitBtn.style.display = currentStep === activeSteps()[activeSteps().length - 1] ? 'inline-block' : 'none';

            updateServiceSummary();
        }

        function getCheckedValue(name) {
            return document.querySelector(`input[name="${name}"]:checked`)?.value || '';
        }

        function updateCountryTrigger() {
            const selected = countryOptions.find(option => option.dataset.value === countryInput.value);

            countryOptions.forEach(option => {
                option.classList.toggle('is-selected', option.dataset.value === countryInput.value);
            });

            if (selected) {
                countryValue.innerHTML = `<span>${selected.dataset.label}</span>`;
                countrySelect.classList.add('has-value');
            } else {
                countryValue.innerHTML = '<span class="search-select-placeholder">Pilih negara tujuan</span>';
                countrySelect.classList.remove('has-value');
            }
        }

        function filterOptions(options, keyword, emptyState) {
            const normalized = keyword.trim().toLowerCase();
            let visible = 0;

            options.forEach(option => {
                const haystack = `${option.dataset.label} ${option.dataset.category || ''} ${option.dataset.value}`.toLowerCase();
                const matches = haystack.includes(normalized);
                option.style.display = matches ? 'block' : 'none';
                if (matches) visible++;
            });

            emptyState.style.display = visible ? 'none' : 'block';
        }

        function updateProgramTrigger() {
            const selected = programOptions.find(option => option.dataset.value === programInput.value);

            programOptions.forEach(option => {
                option.classList.toggle('is-selected', option.dataset.value === programInput.value);
            });

            if (selected) {
                programValue.innerHTML = `<span>${selected.dataset.label}</span>`;
                programSelect.classList.add('has-value');
            } else {
                programValue.innerHTML = '<span class="search-select-placeholder">Pilih jurusan / program</span>';
                programSelect.classList.remove('has-value');
            }
        }

        function selectOption(input, wrapper, trigger, valueNode, option, placeholder) {
            input.value = option ? option.dataset.value : '';

            if (option) {
                valueNode.innerHTML = `<span>${option.dataset.label}</span>`;
                wrapper.classList.add('has-value');
            } else {
                valueNode.innerHTML = `<span class="search-select-placeholder">${placeholder}</span>`;
                wrapper.classList.remove('has-value');
            }

            trigger.setAttribute('aria-expanded', 'false');
            wrapper.classList.remove('open');
            updateReview();
        }

        function selectedMentor() {
            const selected = document.querySelector('input[name="mentor_id"]:checked');
            if (!selected) return null;
            return {
                id: selected.value,
                name: selected.dataset.mentorName,
                role: selected.dataset.mentorRole,
                price: Number(selected.dataset.mentorPrice || 0),
            };
        }

        function selectedPackage() {
            const selected = document.querySelector('input[name="package_id"]:checked');
            if (!selected) return null;
            return {
                id: selected.value,
                name: selected.dataset.serviceName,
                price: Number(selected.dataset.servicePrice || 0),
                category: selected.dataset.serviceCategory || '',
                marketStarter: Number(selected.dataset.marketStarter || 0),
                marketPremium: Number(selected.dataset.marketPremium || 0),
                saving: Number(selected.dataset.serviceSaving || 0),
            };
        }

        function selectedService() {
            if (isPlannedFlow()) {
                const selected = selectedPackage();
                return selected ? { name: selected.name, price: selected.price } : { name: 'Belum pilih layanan', price: 0 };
            }

            const mentor = selectedMentor();
            return mentor ? { name: mentor.name, price: mentor.price } : { name: 'Belum pilih mentor', price: 0 };
        }

        function updateServiceSummary() {
            const service = selectedService();
            const serviceName = document.getElementById('payment-service-name');
            const serviceTotal = document.getElementById('payment-service-total');

            if (serviceName) serviceName.textContent = service.name;
            if (serviceTotal) serviceTotal.textContent = formatRupiah(service.price);

            document.querySelectorAll('[data-mentor-card]').forEach(card => {
                const checked = card.querySelector('input')?.checked;
                card.classList.toggle('selected', Boolean(checked));
            });

            document.querySelectorAll('[data-service-card]').forEach(card => {
                const checked = card.querySelector('input')?.checked;
                card.classList.toggle('selected', Boolean(checked));
            });
        }

        function updatePaymentInfo() {
            const method = getCheckedValue('payment_method');
            transferInfo.classList.toggle('hidden', method !== 'transfer');
            qrisInfo.classList.toggle('hidden', method !== 'qris');
            installmentInfo.classList.toggle('hidden', method !== 'installment');
        }

        function updateProofPreview() {
            const file = proofInput.files?.[0];

            if (!file) {
                proofPreview.style.display = 'none';
                proofPreview.innerHTML = '';
                return;
            }

            proofPreview.style.display = 'block';

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    proofPreview.innerHTML = `<strong>Preview bukti bayar</strong><div style="margin-top:10px;"><img src="${event.target.result}" alt="Preview bukti pembayaran"></div>`;
                };
                reader.readAsDataURL(file);
                return;
            }

            proofPreview.innerHTML = `<strong>File terpilih</strong><div class="note" style="margin-top:10px;">${file.name}</div>`;
        }

        function updateReview() {
            const planMap = { sudah: 'Sudah punya rencana', belum: 'Belum punya rencana' };
            const yesNo = { yes: 'Ya', no: 'Tidak' };
            const service = selectedService();
            const mentor = selectedMentor();
            const selectedCountry = countryOptions.find(option => option.dataset.value === countryInput.value);
            const selectedProgram = programOptions.find(option => option.dataset.value === programInput.value);

            document.getElementById('review-plan-status').textContent = planMap[selectedPlanStatus()] || '-';
            document.getElementById('review-full-name').textContent = document.getElementById('full_name').value || '-';
            document.getElementById('review-whatsapp').textContent = document.getElementById('whatsapp').value || '-';
            document.getElementById('review-email').textContent = document.getElementById('email').value || '-';
            document.getElementById('review-domicile').textContent = document.getElementById('domicile').value || '-';
            document.getElementById('review-status-target').textContent = document.getElementById('status_target').selectedOptions[0]?.textContent || '-';
            document.getElementById('review-country').textContent = selectedCountry ? selectedCountry.dataset.label : '-';
            document.getElementById('review-program').textContent = selectedProgram ? selectedProgram.dataset.label : '-';
            document.getElementById('review-mentor').textContent = mentor ? `${mentor.name} • ${mentor.role}` : 'Tidak dipilih';
            document.getElementById('review-service').textContent = service.name;
            document.getElementById('review-total').textContent = formatRupiah(service.price);
        }

        function validateStep(step) {
            if (step === 1 && !selectedPlanStatus()) {
                alert('Pilih dulu apakah kamu sudah punya rencana atau belum.');
                return false;
            }

            if (step === 2) {
                const commonRequired = ['full_name', 'whatsapp', 'email', 'domicile', 'status_target', 'has_passport', 'has_travel_history'];
                const missingCommon = commonRequired.some(id => !document.getElementById(id).value.trim());

                if (missingCommon) {
                    alert('Lengkapi data diri dulu ya.');
                    return false;
                }

                if (isPlannedFlow()) {
                    if (!getCheckedValue('study_goal') || !countryInput.value || !programInput.value || !getCheckedValue('english_test_status')) {
                        alert('Lengkapi tujuan studi, negara, jurusan, dan kondisi persiapan dulu.');
                        return false;
                    }
                } else {
                    const exploratoryRequired = ['major_clarity', 'country_clarity', 'university_clarity', 'guidance_interest', 'mentoring_preference', 'preparation_timeline'];
                    const missingExploratory = exploratoryRequired.some(id => !document.getElementById(id).value.trim())
                        || !document.getElementById('confusion_area').value.trim()
                        || !document.getElementById('search_stage').value.trim()
                        || !document.getElementById('current_knowledge').value.trim()
                        || !getCheckedValue('wants_initial_consultation');

                    if (missingExploratory) {
                        alert('Lengkapi dulu bagian eksplorasi supaya mentor bisa diarahkan dengan tepat.');
                        return false;
                    }
                }
            }

            if (step === 3) {
                if (isPlannedFlow() && !selectedPackage()) {
                    alert('Pilih layanan dulu ya.');
                    return false;
                }

                if (!isPlannedFlow() && !selectedMentor()) {
                    alert('Pilih mentor dulu ya.');
                    return false;
                }
            }

            if (step === 4) {
                return true;
            }

            if (step === 5) {
                if (!getCheckedValue('payment_method')) {
                    alert('Pilih metode pembayaran dulu.');
                    return false;
                }

                if (!proofInput.files?.length) {
                    alert('Upload bukti pembayaran dulu sebelum lanjut.');
                    return false;
                }
            }

            return true;
        }

        function downloadPreviewPdf() {
            document.body.classList.add('print-preview');
            window.print();
            setTimeout(() => {
                document.body.classList.remove('print-preview');
            }, 300);
        }

        function openPromoModal() {
            promoModal.classList.add('is-open');
            promoModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closePromoModal() {
            promoModal.classList.remove('is-open');
            promoModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        nextBtn.addEventListener('click', function () {
            if (!validateStep(currentStep)) return;
            currentStep = nextStep(currentStep);
            updateStepUI();
            updateReview();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', function () {
            currentStep = previousStep(currentStep);
            updateStepUI();
            updateReview();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        document.querySelectorAll('input[name="plan_status"]').forEach(el => {
            el.addEventListener('change', function () {
                currentStep = 1;
                updateStepUI();
                updateReview();
            });
        });

        document.querySelectorAll('input[name="mentor_id"]').forEach(el => {
            el.addEventListener('change', function () {
                updateServiceSummary();
                updateReview();
            });
        });

        document.querySelectorAll('input[name="package_id"]').forEach(el => {
            el.addEventListener('change', function () {
                updateServiceSummary();
                updateReview();
            });
        });

        document.querySelectorAll('input[name="payment_method"]').forEach(el => {
            el.addEventListener('change', function () {
                updatePaymentInfo();
                updateReview();
            });
        });

        ['full_name', 'whatsapp', 'email', 'domicile', 'status_target', 'has_passport', 'has_travel_history', 'major_clarity', 'country_clarity', 'university_clarity', 'guidance_interest', 'mentoring_preference', 'preparation_timeline', 'confusion_area', 'search_stage', 'current_knowledge'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updateReview);
                el.addEventListener('change', updateReview);
            }
        });

        document.querySelectorAll('input[name="study_goal"], input[name="english_test_status"], input[name="wants_initial_consultation"]').forEach(el => {
            el.addEventListener('change', updateReview);
        });

        proofInput.addEventListener('change', updateProofPreview);
        downloadPreviewBtn?.addEventListener('click', downloadPreviewPdf);
        scholarForm.addEventListener('submit', function (event) {
            if (!validateStep(5)) {
                event.preventDefault();
                currentStep = 5;
                updateStepUI();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        countryTrigger.addEventListener('click', function () {
            countrySelect.classList.toggle('open');
            countryTrigger.setAttribute('aria-expanded', countrySelect.classList.contains('open') ? 'true' : 'false');
            if (countrySelect.classList.contains('open')) countrySearchInput.focus();
        });
        countrySearchInput.addEventListener('input', () => filterOptions(countryOptions, countrySearchInput.value, countryEmpty));
        countryOptions.forEach(option => option.addEventListener('click', () => selectOption(countryInput, countrySelect, countryTrigger, countryValue, option, 'Pilih negara tujuan')));
        countryClear.addEventListener('click', function (event) {
            event.stopPropagation();
            countrySearchInput.value = '';
            selectOption(countryInput, countrySelect, countryTrigger, countryValue, null, 'Pilih negara tujuan');
            filterOptions(countryOptions, '', countryEmpty);
        });

        programTrigger.addEventListener('click', function () {
            programSelect.classList.toggle('open');
            programTrigger.setAttribute('aria-expanded', programSelect.classList.contains('open') ? 'true' : 'false');
            if (programSelect.classList.contains('open')) programSearchInput.focus();
        });
        programSearchInput.addEventListener('input', () => filterOptions(programOptions, programSearchInput.value, programEmpty));
        programOptions.forEach(option => option.addEventListener('click', () => selectOption(programInput, programSelect, programTrigger, programValue, option, 'Pilih jurusan / program')));
        programClear.addEventListener('click', function (event) {
            event.stopPropagation();
            programSearchInput.value = '';
            selectOption(programInput, programSelect, programTrigger, programValue, null, 'Pilih jurusan / program');
            filterOptions(programOptions, '', programEmpty);
        });

        document.addEventListener('click', function (event) {
            if (!countrySelect.contains(event.target)) {
                countrySelect.classList.remove('open');
                countryTrigger.setAttribute('aria-expanded', 'false');
            }
            if (!programSelect.contains(event.target)) {
                programSelect.classList.remove('open');
                programTrigger.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closePromoModal();
                countrySelect.classList.remove('open');
                programSelect.classList.remove('open');
            }
        });

        promoCloseBtn?.addEventListener('click', closePromoModal);
        promoModal?.addEventListener('click', function (event) {
            if (event.target === promoModal) closePromoModal();
        });

        updateCountryTrigger();
        updateProgramTrigger();
        updateStepUI();
        updatePaymentInfo();
        updateProofPreview();
        updateReview();

        if (!hasAnyErrors) {
            openPromoModal();
        } else {
            if (hasPaymentErrors) currentStep = 5;
            if (hasMentorErrors) currentStep = 3;
            if (hasStepTwoErrors) currentStep = 2;
            if (hasAgreeError) currentStep = 5;
            updateStepUI();
        }
    </script>
</body>
</html>
