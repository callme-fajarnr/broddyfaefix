---
name: broddyfaelite-project
description: Peta lengkap proyek broddyfaelite (Laravel 11 + Livewire 3, website band/artis + admin panel) - struktur folder, database & tabel, alur CRUD, frontend, dan bug yang sudah diketahui. Pakai SEBELUM mengerjakan tugas apa pun di proyek ini (fitur, bugfix, tampilan, database) supaya tidak perlu mempelajari ulang dari awal.
---

# Broddyfaelite

Website publik artis/band "Broddyfae" + panel admin untuk mengelola kontennya. Pemilik proyek berkomunikasi dalam bahasa Indonesia.

## Baca sesuai kebutuhan

| Tugas | File |
|---|---|
| Tabel, kolom, relasi, isi data, seeder | [database.md](database.md) |
| Folder, route, model, komponen Livewire, pola CRUD admin | [architecture.md](architecture.md) |
| Blade, layout, CSS, JavaScript, aset | [frontend.md](frontend.md) |
| Bug dan risiko yang sudah diketahui | [known-issues.md](known-issues.md) |

## Inti dalam satu layar

- Laravel 11.45, Livewire 3.6, PHP 8.4 (syarat composer ^8.2), MySQL 8.0 (MAMP, port 8889, database `broddyfae`; kredensial di `.env`).
- Halaman publik: `/`, `/info`, `/musik`, `/film`, `/merch`, `/collab`, `/collab/{id}`, `/show`. Auth: `/login` (registrasi publik dimatikan; super admin pertama lewat `php artisan admin:create`). Admin: `/admin/*`.
- Role di `users.role`: `superadmin` (semua) dan `admin` (konten saja, tanpa `/admin/auth`).
- Konten: `utamas`, `logos`, `infos`, `films`, `musiks`, `merches`, `collabs`, `shows`. Pelacakan: `visitors`. Akun: `users`.
- **Tidak ada foreign key atau relasi Eloquent.** Setiap tabel konten berdiri sendiri.
- Aset ditulis manual (`public/css/style.css` untuk publik, `public/css/admin.css` untuk panel admin, `public/js/*`). Vite/Tailwind ada di config tetapi tidak dipakai layout, jadi tidak perlu `npm run build`.
- Gambar: kolom DB menyimpan nama file; view memanggil `\App\Support\Media::url($nilai)` (nama file, URL penuh, atau placeholder); `public/storage` adalah symlink ke `storage/app/public`.

## Menjalankan dan memeriksa

```bash
php artisan serve          # MAMP MySQL harus menyala
php artisan route:list
# CLI MySQL:
/Applications/MAMP/Library/bin/mysql80/bin/mysql -h127.0.0.1 -P8889 -u root -p broddyfae
```

Test: `php artisan test` (SQLite in-memory, `tests/Feature/AppTest.php`). Database asli tidak tersentuh. Tambahkan test saat memperbaiki bug.

## Menjaga skill ini tetap benar

Dipetakan 2026-12-10 dari commit `97cf5dc`, lalu diperbarui setelah perbaikan bug pada hari yang sama (saat itu belum di-commit). Cek `git log` untuk perubahan sesudahnya. Kode adalah sumber kebenaran; kalau Anda mengubah skema, route, atau memperbaiki bug yang tercatat, perbarui file terkait di folder ini.
