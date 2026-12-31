<!DOCTYPE html>
<html lang="id">
<body style="margin:0; padding:24px; background:#f5fafd; font-family:Arial, sans-serif; color:#16323f;">
    <div style="max-width:480px; margin:0 auto; background:#ffffff; border:1px solid #dcebf3; border-radius:12px; padding:24px;">
        <p style="margin:0 0 4px; font-size:12px; color:#627d8a;">SIMMAGANG BPS KOTA KEDIRI</p>
        <h2 style="margin:0 0 12px; color:#07486d;">Pesan baru dari {{ $pengirim }}</h2>

        <p style="margin:0 0 12px;">Halo {{ $nama }},</p>

        <div style="margin:0 0 20px; padding:12px 16px; background:#e6f4fb; border-radius:8px; line-height:1.6;">
            {{ $isi }}
        </div>

        <a href="{{ $link }}" style="display:inline-block; background:#0a6c9f; color:#ffffff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">
            Balas di SIMMAGANG
        </a>

        <p style="margin:24px 0 0; font-size:12px; color:#627d8a;">
            Email otomatis. Balas lewat website, bukan lewat email ini.
        </p>
    </div>
</body>
</html>