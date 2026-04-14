<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP Loka Furniture</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Inter', Helvetica, Arial, sans-serif; background-color: #fff7ed;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 40px 0;" align="center">
                
                {{-- Main Card --}}
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="450" style="background-color: #ffffff; border-radius: 32px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(67, 20, 7, 0.1);">
                    
                    {{-- Header Gradient (Coklat ke Oren) --}}
                    <tr>
                        <td align="center" style="padding: 45px 20px; background: linear-gradient(135deg, #7c2d12 0%, #ea580c 100%);">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -0.5px; text-transform: uppercase;">Loka Furniture</h1>
                            <p style="color: rgba(255,255,255,0.9); margin-top: 5px; font-size: 13px; font-weight: 500; letter-spacing: 1px;">#HunianNyamanKualitasEksklusif</p>
                        </td>
                    </tr>
                    
                    {{-- Content --}}
                    <tr>
                        <td style="padding: 40px 35px; text-align: center;">
                            <h2 style="color: #431407; font-size: 22px; font-weight: 700; margin-bottom: 10px;">Verifikasi Akun Pelanggan</h2>
                            <p style="color: #78350f; font-size: 15px; line-height: 1.6; margin-bottom: 30px;">
                                Halo! Selamat datang di keluarga **Loka Furniture**. Gunakan kode OTP di bawah ini untuk mengamankan pendaftaran akun kamu:
                            </p>
                            
                            {{-- OTP Box (Nuansa Cream & Border Coklat) --}}
                            <div style="margin: 30px 0; padding: 25px; background-color: #fffaf5; border: 2px dashed #fed7aa; border-radius: 24px;">
                                <span style="font-size: 42px; font-weight: 900; letter-spacing: 14px; color: #9a3412; display: block; margin-left: 14px;">{{ $otp }}</span>
                            </div>
                            
                            <p style="color: #9a3412; font-size: 13px; margin-top: 30px; line-height: 1.5; background-color: #ffedd5; padding: 10px; border-radius: 12px; display: inline-block;">
                                Kode ini berlaku selama <strong style="color: #7c2d12;">5 menit</strong>.
                            </p>
                            
                            <p style="color: #a8a29e; font-size: 12px; margin-top: 20px;">
                                Jika kamu tidak merasa melakukan permintaan ini, abaikan email ini dengan aman.
                            </p>
                        </td>
                    </tr>
                    
                    {{-- Footer --}}
                    <tr>
                        <td style="padding: 30px; background-color: #fafaf9; text-align: center; border-top: 1px solid #f3f2f1;">
                            <p style="color: #78350f; font-size: 12px; margin: 0; font-weight: 600;">
                                &copy; 2026 <strong>Loka Furniture Indonesia</strong>.
                            </p>
                            <div style="margin-top: 12px;">
                                <a href="#" style="color: #ea580c; text-decoration: none; font-size: 11px; margin: 0 8px; font-weight: bold;">Katalog Terbaru</a>
                                <span style="color: #d6d3d1;">&bull;</span>
                                <a href="#" style="color: #ea580c; text-decoration: none; font-size: 11px; margin: 0 8px; font-weight: bold;">Pusat Bantuan</a>
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Legal Info --}}
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="450">
                    <tr>
                        <td style="padding: 20px; text-align: center;">
                            <p style="color: #a8a29e; font-size: 11px; line-height: 1.4;">
                                Anda menerima email ini karena mendaftar di lokafurniture.com.<br>
                                Workshop: Jl. Jati Luhur No. 12, Jawa Tengah, Indonesia.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>