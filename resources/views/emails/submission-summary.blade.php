<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Submission Mediamaz Scholar</title>
</head>
<body style="margin:0;background:#f8fafc;color:#0f172a;font-family:Arial,sans-serif;">
    <div style="max-width:680px;margin:0 auto;padding:24px;">
        <div style="background:#ffffff;border:1px solid #dbeafe;border-radius:20px;padding:28px;">
            <h1 style="margin:0 0 12px;font-size:26px;">Submission berhasil dikirim</h1>
            <p style="margin:0 0 20px;line-height:1.7;color:#475569;">
                Halo {{ $application->full_name }}, berikut ringkasan submission kamu di Mediamaz Scholar.
            </p>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">ID Submission</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">#{{ $application->id }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">Email</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->email }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">WhatsApp</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->whatsapp }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">Status rencana</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->plan_status_label ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">Layanan</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->service_name ?: $application->package_name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">Mentor</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->mentor_name ?: 'Belum dipilih' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;color:#64748b;">Pembayaran</td>
                    <td style="padding:10px 0;border-bottom:1px solid #e2e8f0;font-weight:700;text-align:right;">{{ $application->payment_method_label ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0;color:#64748b;">Total</td>
                    <td style="padding:10px 0;font-weight:700;text-align:right;">Rp {{ number_format((int) $application->total_price, 0, ',', '.') }}</td>
                </tr>
            </table>

            <div style="margin-top:24px;">
                <a href="{{ $previewUrl }}" style="display:inline-block;padding:12px 18px;border-radius:12px;background:#1d4ed8;color:#ffffff;text-decoration:none;font-weight:700;margin-right:8px;margin-bottom:8px;">Lihat Preview</a>
                <a href="{{ $pdfUrl }}" style="display:inline-block;padding:12px 18px;border-radius:12px;background:#eff6ff;color:#1d4ed8;text-decoration:none;font-weight:700;margin-right:8px;margin-bottom:8px;">Download PDF</a>
                @if ($adminWhatsappUrl)
                    <a href="{{ $adminWhatsappUrl }}" style="display:inline-block;padding:12px 18px;border-radius:12px;background:#ecfdf5;color:#15803d;text-decoration:none;font-weight:700;margin-bottom:8px;">Chat WhatsApp Admin</a>
                @endif
            </div>

            <p style="margin:24px 0 0;line-height:1.7;color:#475569;">
                Simpan email ini sebagai ringkasan data yang sudah kamu kirim. Tim Mediamaz Scholar akan follow up dari submission ini.
            </p>
        </div>
    </div>
</body>
</html>
