<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Submission</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{margin:0;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:#f8fbff;color:#0f172a}
        .wrap{max-width:920px;margin:0 auto;padding:28px}
        .card{background:#fff;border:1px solid #dbeafe;border-radius:24px;padding:28px;box-shadow:0 20px 45px rgba(15,23,42,.07)}
        h1{margin:0 0 8px;font-size:30px}
        p{margin:0 0 20px;color:#64748b}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .box{padding:16px;border-radius:18px;background:#f8fbff;border:1px solid #e6efff}
        .box strong{display:block;font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px}
        .proof{margin-top:18px;padding:18px;border-radius:18px;border:1px dashed #bfdbfe;background:#f8fbff}
        .proof img{max-width:280px;width:100%;border-radius:16px;margin-top:12px}
        .actions{margin-top:22px;display:flex;gap:10px;flex-wrap:wrap}
        .btn{display:inline-block;padding:12px 16px;border-radius:14px;text-decoration:none;font-weight:800}
        .btn-primary{background:#1d4ed8;color:#fff}
        .btn-secondary{background:#eff6ff;color:#1d4ed8}
        @media (max-width:700px){.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>Preview Submission #{{ $application->id }}</h1>
            <p>Ringkasan final data yang sudah dikirim ke sistem Mediamaz Scholar.</p>

            <div class="grid">
                <div class="box"><strong>Status Rencana</strong>{{ $application->plan_status_label ?: '-' }}</div>
                <div class="box"><strong>Nama</strong>{{ $application->full_name }}</div>
                <div class="box"><strong>Email</strong>{{ $application->email }}</div>
                <div class="box"><strong>WhatsApp</strong>{{ $application->whatsapp }}</div>
                <div class="box"><strong>Domisili</strong>{{ $application->domicile }}</div>
                <div class="box"><strong>Status Saat Ini</strong>{{ $application->status_target_label ?: '-' }}</div>
                <div class="box"><strong>Negara Tujuan</strong>{{ $application->country_target ?: '-' }}</div>
                <div class="box"><strong>Jurusan</strong>{{ $application->current_challenge ?: '-' }}</div>
                <div class="box"><strong>Mentor</strong>{{ $application->mentor_name ?: 'Tidak dipilih' }}</div>
                <div class="box"><strong>Layanan</strong>{{ $application->service_name ?: $application->package_name ?: '-' }}</div>
                <div class="box"><strong>Metode Bayar</strong>{{ $application->payment_method_label ?: '-' }}</div>
                <div class="box"><strong>Total</strong>Rp {{ number_format($application->total_price, 0, ',', '.') }}</div>
            </div>

            @if ($application->confusion_area || $application->search_stage || $application->current_knowledge)
                <div class="proof" style="margin-top:20px;">
                    <strong style="display:block;margin-bottom:10px;">Catatan Eksplorasi</strong>
                    @if ($application->confusion_area)
                        <div><strong style="display:inline;">Bagian yang membingungkan:</strong> {{ $application->confusion_area }}</div>
                    @endif
                    @if ($application->search_stage)
                        <div style="margin-top:8px;"><strong style="display:inline;">Tahap mencari informasi:</strong> {{ $application->search_stage }}</div>
                    @endif
                    @if ($application->current_knowledge)
                        <div style="margin-top:8px;"><strong style="display:inline;">Yang sudah diketahui:</strong> {{ $application->current_knowledge }}</div>
                    @endif
                </div>
            @endif

            <div class="proof">
                <strong style="display:block;">Bukti Pembayaran</strong>
                @if ($application->payment_proof_path)
                    @php
                        $proofUrl = Storage::disk('public')->url($application->payment_proof_path);
                        $isImage = str_ends_with(strtolower($application->payment_proof_path), '.jpg')
                            || str_ends_with(strtolower($application->payment_proof_path), '.jpeg')
                            || str_ends_with(strtolower($application->payment_proof_path), '.png');
                    @endphp
                    <div style="margin-top:10px;"><a href="{{ $proofUrl }}" target="_blank">{{ basename($application->payment_proof_path) }}</a></div>
                    @if ($isImage)
                        <img src="{{ $proofUrl }}" alt="Bukti pembayaran">
                    @endif
                @else
                    <div class="note">Belum ada file.</div>
                @endif
            </div>

            <div class="actions">
                <a href="{{ route('scholar.preview.pdf', $application) }}" class="btn btn-primary">Download PDF</a>
                <a href="{{ route('scholar.success', $application->id) }}" class="btn btn-secondary">Kembali ke success page</a>
            </div>
        </div>
    </div>
</body>
</html>
