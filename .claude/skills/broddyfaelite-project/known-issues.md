# Status bug

Daftar temuan 2026-12-10 sudah diperbaiki pada hari yang sama dan diuji (`php artisan test` + cek di Chrome headless).

## Yang masih perlu diperhatikan

Sebelum online (urusan server, bukan kode):
- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` domain asli, HTTPS.
- Pastikan akun admin tidak memakai password dari seeder.
- Jalankan `php artisan migrate --force` dan `php artisan storage:link` di server.
- Gambar di `storage/app/public/img` tidak ada di git: salin manual ke server.
- Server butuh PHP GD (WebP) + exif, `upload_max_filesize` minimal 6M (`public/.user.ini` hanya untuk PHP-FPM/CGI), Apache `mod_expires` dan `mod_deflate` (di Nginx atur sendiri).

Belum dikerjakan:
- Role hanya dua tingkat; belum ada hak akses per modul.
- Email belum disetel (`MAIL_MAILER=log`), jadi "Lupa password" lewat email belum aktif; di hosting isi SMTP dan `APP_URL`, lalu uji kirim sekali.
- `vendor.zip` masih ikut di git.
- Sisa scaffold tidak terpakai: `welcome.blade.php`, `views/baru`, config Vite/Tailwind.
- Baris `visitors` lama masih berisi `livewire/update` dan data seeder.
