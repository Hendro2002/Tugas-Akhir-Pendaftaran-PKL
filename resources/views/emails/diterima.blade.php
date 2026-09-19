<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran PKL Elmuna Diterima</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f9; font-family:'Segoe UI', Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#FFFFFF; border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10); overflow:hidden;">

                    {{-- Header navy --}}
                    <tr>
                        <td style="background:#123B63; padding:24px 32px;">
                            <h1 style="margin:0; color:#FFFFFF; font-size:20px; font-weight:700;">
                                Elmuna — Pendaftaran PKL
                            </h1>
                            <p style="margin:4px 0 0; color:rgba(255,255,255,.85); font-size:13px;">
                                Kabupaten Kebumen
                            </p>
                        </td>
                    </tr>

                    {{-- Isi --}}
                    <tr>
                        <td style="padding:28px 32px;">
                            <h2 style="margin:0 0 12px; color:#123B63; font-size:18px;">
                                Selamat, {{ $peserta->nama }}! 🎉
                            </h2>
                            <p style="margin:0 0 12px; color:#212529; font-size:14px; line-height:1.6;">
                                Pendaftaran PKL (Praktik Kerja Lapangan) Anda di
                                <strong>Elmuna</strong> telah <strong style="color:#198754;">DITERIMA</strong>.
                            </p>
                            <p style="margin:0 0 20px; color:#212529; font-size:14px; line-height:1.6;">
                                Berikut data pendaftaran Anda:
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0"
                                style="border-collapse:collapse; font-size:13px; margin-bottom:20px;">
                                <tr>
                                    <td style="border:1px solid #e9ecef; color:#6c757d; width:40%;">NIS</td>
                                    <td style="border:1px solid #e9ecef; font-weight:600;">{{ $peserta->nis }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9ecef; color:#6c757d;">Asal Sekolah</td>
                                    <td style="border:1px solid #e9ecef; font-weight:600;">{{ $peserta->asal_sekolah }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9ecef; color:#6c757d;">Jurusan</td>
                                    <td style="border:1px solid #e9ecef; font-weight:600;">{{ $peserta->jurusan }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9ecef; color:#6c757d;">No. Telepon</td>
                                    <td style="border:1px solid #e9ecef; font-weight:600;">{{ $peserta->telepon }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e9ecef; color:#6c757d;">Email</td>
                                    <td style="border:1px solid #e9ecef; font-weight:600;">{{ $peserta->email }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px; color:#212529; font-size:14px; line-height:1.6;">
                                Jadwal PKL (tanggal mulai &amp; selesai) akan diinformasikan
                                kemudian oleh admin Elmuna. Mohon pantau pesan WhatsApp/email Anda.
                            </p>
                            <p style="margin:0; color:#212529; font-size:14px; line-height:1.6;">
                                Terima kasih telah memilih Elmuna. Sampai jumpa!
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#F7F9FC; padding:16px 32px; border-top:1px solid #e9ecef;">
                            <p style="margin:0; color:#6c757d; font-size:12px;">
                                Email ini dikirim otomatis oleh Sistem Informasi Manajemen PKL Elmuna.
                                Mohon tidak membalas email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
