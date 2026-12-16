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

## Hosting (Hostinger, broddyfae.com) — diperbarui 2026-12-15
- `symlink()`, `exec()`, `proc_open` dimatikan: `storage:link` dan `composer install` gagal di server. Gambar (`storage/app/public/img/`) disalin manual; `/storage/img/...` dilayani route `media` di `routes/web.php`. Cek kecocokan nama gambar: `php artisan images:check`.
- Proyek ada di root `public_html`; `.htaccess` di root meneruskan ke `public/` dan menutup file internal.
- DB produksi sudah benar: revisi hanya boleh menyentuh view/CSS/kode, jangan migrasi/seed tanpa izin.
- `.htaccess` root menutup `vendor/` kecuali `/vendor/livewire/` (JS Livewire dari `public/vendor/livewire`); jangan diblokir lagi.
