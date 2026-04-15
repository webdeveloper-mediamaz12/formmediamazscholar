<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mediamaz Scholar Submission</title>
    <style>
        body{font-family:DejaVu Sans, sans-serif;color:#0f172a;font-size:12px}
        h1{font-size:24px;margin-bottom:4px}
        p{color:#475569;margin-top:0}
        table{width:100%;border-collapse:collapse;margin-top:18px}
        td{border:1px solid #dbeafe;padding:10px;vertical-align:top}
        .label{width:35%;background:#eff6ff;font-weight:bold}
        .section{margin-top:20px;font-size:15px;font-weight:bold}
    </style>
</head>
<body>
    <h1>Submission #{{ $application->id }}</h1>
    <p>Preview data Mediamaz Scholar</p>

    <table>
        <tr><td class="label">Status Rencana</td><td>{{ $application->plan_status_label ?: '-' }}</td></tr>
        <tr><td class="label">Nama</td><td>{{ $application->full_name }}</td></tr>
        <tr><td class="label">Email</td><td>{{ $application->email }}</td></tr>
        <tr><td class="label">WhatsApp</td><td>{{ $application->whatsapp }}</td></tr>
        <tr><td class="label">Domisili</td><td>{{ $application->domicile }}</td></tr>
        <tr><td class="label">Tujuan Studi</td><td>{{ $application->study_goal_label ?: '-' }}</td></tr>
        <tr><td class="label">Negara</td><td>{{ $application->country_target ?: '-' }}</td></tr>
        <tr><td class="label">Jurusan</td><td>{{ $application->current_challenge ?: '-' }}</td></tr>
        <tr><td class="label">Mentor</td><td>{{ $application->mentor_name ?: 'Tidak dipilih' }}</td></tr>
        <tr><td class="label">Layanan</td><td>{{ $application->service_name ?: $application->package_name ?: '-' }}</td></tr>
        <tr><td class="label">Pembayaran</td><td>{{ $application->payment_method_label ?: '-' }}</td></tr>
        <tr><td class="label">Total</td><td>Rp {{ number_format($application->total_price, 0, ',', '.') }}</td></tr>
    </table>

    @if ($application->confusion_area || $application->search_stage || $application->current_knowledge)
        <div class="section">Catatan Eksplorasi</div>
        <table>
            <tr><td class="label">Bagian yang Membingungkan</td><td>{{ $application->confusion_area ?: '-' }}</td></tr>
            <tr><td class="label">Tahap Mencari Informasi</td><td>{{ $application->search_stage ?: '-' }}</td></tr>
            <tr><td class="label">Yang Sudah Diketahui</td><td>{{ $application->current_knowledge ?: '-' }}</td></tr>
        </table>
    @endif
</body>
</html>
