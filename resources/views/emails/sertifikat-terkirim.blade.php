<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sertifikat PKL Elmuna</title>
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
                                Elmuna — Sertifikat PKL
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
                                Halo, {{ $sertifikat->nama }}! 🎉
                            </h2>
                            <p style="margin:0 0 12px; color:#212529; font-size:14px; line-height:1.6;">
                                Selamat, Anda telah menyelesaikan Praktik Kerja Lapangan (PKL)
                                di <strong>Elmuna</strong>. Sertifikat Anda sudah diterbitkan.
                            </p>
                            <p style="margin:0 0 20px; color:#212529; font-size:14px; line-height:1.6;">
                                Klik tombol di bawah untuk melihat dan mencetak sertifikat Anda:
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $linkDownload }}"
                                            style="display:inline-block; background:#F47B20; color:#FFFFFF; text-decoration:none; font-size:15px; font-weight:700; padding:14px 36px; border-radius:8px;">
                                            Lihat &amp; Cetak Sertifikat
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px; color:#6c757d; font-size:12px; line-height:1.6;">
                                Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser:
                            </p>
                            <p style="margin:0 0 20px; color:#123B63; font-size:12px; word-break:break-all;">
                                {{ $linkDownload }}
                            </p>

                            <p style="margin:0; color:#212529; font-size:14px; line-height:1.6;">
                                Terima kasih telah mengikuti PKL di Elmuna. Sukses selalu!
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
