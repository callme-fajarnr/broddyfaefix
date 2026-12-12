<!doctype html>
<html lang="id">
<body style="margin:0; padding:24px; background:#f6f6f4; font-family:-apple-system,Segoe UI,Roboto,Arial,sans-serif; color:#1b1b1b">
    <table role="presentation" width="100%" style="max-width:480px; margin:0 auto; background:#fff; border:1px solid #e4e4e0; border-radius:8px">
        <tr>
            <td style="padding:28px">
                <h1 style="margin:0 0 16px; font-size:18px">Atur ulang password</h1>
                <p style="line-height:1.6">Halo {{ $user->name }}, ada permintaan untuk mengatur ulang password akun panel admin Broddyfae Anda.</p>
                <p style="margin:24px 0"><a href="{{ $url }}" style="display:inline-block; padding:11px 18px; background:#1b1b1b; color:#fff; text-decoration:none; border-radius:6px">Buat password baru</a></p>
                <p style="line-height:1.6; font-size:13px; color:#666">Tautan berlaku {{ $minutes }} menit dan hanya bisa dipakai sekali. Kalau Anda tidak memintanya, abaikan email ini; password tidak berubah.</p>
                <p style="line-height:1.6; font-size:13px; color:#666; word-break:break-all">{{ $url }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
