
<!DOCTYPE html>
<html lang="id">
<body style="margin:0; padding:24px; background:#f5fafd; font-family:Arial, sans-serif; color:#16323f;">
    <div style="max-width:480px; margin:0 auto; background:#ffffff; border:1px solid #dcebf3; border-radius:12px; padding:24px;">
        <p style="margin:0 0 4px; font-size:12px; letter-spacing:1px; color:#627d8a;">SIMMAGANG BPS KOTA KEDIRI</p>
        <h2 style="margin:0 0 12px; color:#07486d;">{{ $notifikasi->judul }}</h2>

        <p style="margin:0 0 12px; line-height:1.6;">
            Halo {{ $notifikasi->user->name }},
        </p>

        @if ($notifikasi->isi)
            <p style="margin:0 0 20px; line-height:1.6;">{{ $notifikasi->isi }}</p>
        @endif

        @if ($pengirim)
            <p style="margin:0 0 20px; font-size:13px;">Dari: {{ $pengirim->name }} ({{ $pengirim->email }})</p>
        @endif

        <a href="{{ route('notifikasi.buka', $notifikasi) }}"
           style="display:inline-block; background:#0a6c9f; color:#ffffff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">
            Buka di SIMMAGANG
        </a>

        <p style="margin:24px 0 0; font-size:12px; color:#627d8a;">
            Email ini dikirim otomatis oleh sistem.
        </p>
    </div>
</body>
</html>