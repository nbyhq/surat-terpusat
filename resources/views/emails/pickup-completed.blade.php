@php
    $itemLabel = $incomingItem->item_type === 'letter' ? 'Surat' : 'Paket';

    $pickupTime = $pickupRecord->picked_up_at
        ? $pickupRecord->picked_up_at->format('d M Y, H:i')
        : '—';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $itemLabel }} Telah Diserahkan</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,sans-serif;color:#1e293b;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="padding:24px;background:#047857;color:#ffffff;">
            <div style="display:inline-block;padding:7px 9px;background:#ffffff;border-radius:10px;line-height:0;">
                <img src="{{ $message->embed(public_path('images/surat-terpusat-logo.png')) }}" alt="INTI SURAT TERPUSAT" width="104" style="display:block;width:104px;max-width:100%;height:auto;border:0;">
            </div>
            <p style="margin:8px 0 0;font-size:13px;color:#d1fae5;">Konfirmasi Serah Terima</p>
        </div>

        <div style="padding:28px 24px;">
            <p style="margin-top:0;">Yth. {{ $incomingItem->recipient_name_snapshot }},</p>

            <p style="line-height:1.6;">
                Kami informasikan bahwa {{ strtolower($itemLabel) }} yang ditujukan kepada Anda
                telah berhasil diserahkan dan dikonfirmasi oleh operator.
            </p>

            <div style="margin:24px 0;padding:18px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;">
                <h2 style="margin:0 0 16px;font-size:15px;color:#065f46;">Detail Serah Terima</h2>

                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Nomor Referensi</td>
                        <td style="padding:7px 0;font-weight:bold;">{{ $incomingItem->reference_no }}</td>
                    </tr>
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Jenis</td>
                        <td style="padding:7px 0;">{{ $itemLabel }}</td>
                    </tr>
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Perihal / Kiriman</td>
                        <td style="padding:7px 0;">{{ $incomingItem->title }}</td>
                    </tr>
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Pengambil</td>
                        <td style="padding:7px 0;font-weight:bold;">
                            {{ $pickupRecord->actual_picker_name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Waktu Serah Terima</td>
                        <td style="padding:7px 0;">{{ $pickupTime }}</td>
                    </tr>
                    <tr>
                        <td style="padding:7px 0;color:#64748b;">Status</td>
                        <td style="padding:7px 0;font-weight:bold;color:#047857;">Sudah Diambil</td>
                    </tr>
                </table>
            </div>

            <p style="line-height:1.6;">
                Email ini merupakan pemberitahuan bahwa proses serah terima telah tercatat
                dalam sistem pengelolaan kiriman.
            </p>

            <p style="margin-bottom:0;line-height:1.6;">
                Terima kasih.
            </p>
        </div>

        <div style="padding:18px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
            Email ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>
