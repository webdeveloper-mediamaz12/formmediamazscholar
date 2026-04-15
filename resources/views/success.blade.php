<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Berhasil Dikirim</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mediamazsc.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body{
            margin:0;
            font-family:Poppins, ui-sans-serif, system-ui, sans-serif;
            background:linear-gradient(180deg,#eff6ff,#f8fbff);
            color:#0f172a;
        }
        .wrap{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
        }
        .card{
            width:100%;
            max-width:680px;
            background:#fff;
            border:1px solid #dbeafe;
            border-radius:24px;
            box-shadow:0 20px 50px rgba(15,23,42,.08);
            padding:32px;
        }
        .badge{
            width:68px;
            height:68px;
            border-radius:999px;
            background:linear-gradient(135deg,#16a34a,#22c55e);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:32px;
            font-weight:900;
            margin-bottom:18px;
        }
        h1{
            margin:0 0 10px;
            font-size:30px;
        }
        p{
            color:#475569;
            line-height:1.7;
        }
        .box{
            margin-top:22px;
            border:1px solid #dbeafe;
            border-radius:18px;
            background:#f8fbff;
            padding:18px;
        }
        .row{
            display:flex;
            justify-content:space-between;
            gap:20px;
            padding:10px 0;
            border-bottom:1px dashed #cbd5e1;
        }
        .row:last-child{
            border-bottom:none;
        }
        .btn{
            display:inline-block;
            margin-top:24px;
            text-decoration:none;
            background:#1d4ed8;
            color:#fff;
            padding:13px 18px;
            border-radius:14px;
            font-weight:800;
            margin-right:10px;
        }
        .btn-secondary{
            background:#eff6ff;
            color:#1d4ed8;
        }
        .note{
            margin-top:16px;
            padding:14px 16px;
            border-radius:14px;
            background:#f8fbff;
            border:1px solid #dbeafe;
            color:#334155;
            line-height:1.7;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div class="badge">✓</div>
            <h1>Form berhasil dikirim</h1>
            <p>
                Mantap bro, data lu sudah masuk. Tim Mediamaz Scholar nanti bisa follow up dari data yang udah lu isi.
            </p>
            <div class="note">
                Ringkasan submission juga sudah diproses ke email customer. Kalau WhatsApp admin tersedia, halaman ini akan lanjut buka chat otomatis supaya customer bisa langsung konfirmasi.
            </div>

            <div class="box">
                <div class="row">
                    <span>ID Submission</span>
                    <strong>#{{ $application->id }}</strong>
                </div>
                <div class="row">
                    <span>Nama</span>
                    <strong>{{ $application->full_name }}</strong>
                </div>
                <div class="row">
                    <span>Email</span>
                    <strong>{{ $application->email }}</strong>
                </div>
                <div class="row">
                    <span>Status Rencana</span>
                    <strong>{{ $application->plan_status_label ?: '-' }}</strong>
                </div>
                <div class="row">
                    <span>Layanan</span>
                    <strong>{{ $application->service_name ?: $application->package_name }}</strong>
                </div>
                <div class="row">
                    <span>Mentor</span>
                    <strong>{{ $application->mentor_name ?: 'Belum dipilih' }}</strong>
                </div>
                <div class="row">
                    <span>Total</span>
                    <strong>Rp {{ number_format($application->total_price, 0, ',', '.') }}</strong>
                </div>
                <div class="row">
                    <span>Status</span>
                    <strong>{{ ucfirst(str_replace('_', ' ', $application->status)) }}</strong>
                </div>
            </div>

            @auth
                <a href="{{ route('dashboard') }}" class="btn">Masuk Dashboard</a>
            @else
                <a href="{{ route('register', ['name' => $application->full_name, 'email' => $application->email]) }}" class="btn">Buat Akun Dashboard</a>
                <a href="{{ route('login') }}" class="btn btn-secondary">Login Dashboard</a>
            @endauth

            <a href="{{ $previewUrl }}" class="btn btn-secondary">Lihat Preview</a>
            <a href="{{ $pdfUrl }}" class="btn btn-secondary">Download PDF</a>
            @if ($adminWhatsappUrl)
                <a href="{{ $adminWhatsappUrl }}" class="btn btn-secondary">Konfirmasi ke WhatsApp</a>
            @endif

            <a href="{{ route('scholar.form') }}" class="btn btn-secondary">Isi form lagi</a>
        </div>
    </div>
    @if ($adminWhatsappUrl)
        <script>
            window.setTimeout(function () {
                window.location.href = @json($adminWhatsappUrl);
            }, 1400);
        </script>
    @endif
</body>
</html>
