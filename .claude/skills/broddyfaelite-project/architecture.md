# Arsitektur

## Folder

```
app/
  Livewire/{Home,Info,Film,Musik,Merch,Collab,CollabDetail,Show}.php   halaman publik
  Livewire/Auth/{Login,Logout}.php                 login dibatasi 5x salah per menit
  Support/Media.php                                simpan/kompres/URL gambar
  Console/Commands/OptimizeImages.php              images:optimize
  Livewire/Admin/Dashboard.php
  Livewire/Admin/Auth/Index.php                    tambah/hapus akun + ubah role (hanya super admin)
  Livewire/Admin/{Collab,Film,Info,Logo,Merch,Musik,Show,Utama}/{X List,X Form,X Edit}.php
  Livewire/Partial/{Navbar,Footer}.php
  Models/            10 model, tanpa relasi
  Http/Middleware/TrackVisitor.php
  Http/Controllers/Controller.php                  kosong, tidak ada controller lain
bootstrap/app.php    mendaftarkan TrackVisitor sebagai middleware global; health `/up`
bootstrap/providers.php, app/Providers/AppServiceProvider.php (Gate `manage-users`)
config/              standar Laravel
                     routes/console.php: `admin:create`
database/            migrations, seeders, factories/UserFactory.php, database.sqlite (tidak dipakai)
routes/web.php       semua route web
resources/views/     lihat frontend.md
public/              css (style = publik, admin = panel), js, fonts, vendor/livewire, storage (symlink), mazer (kosong)
storage/app/public/img/{utama,logo,info,musik,merch,collab}/  upload (tidak masuk git)
storage/app/private/      cadangan SQL, gambar asli, img-cadangan.zip
storage/logs/laravel.log  besar; sebagian besar error lama yang sudah beres
tests/               Feature/AppTest.php (SQLite in-memory)
fonts/               salinan font Conthrax
vendor.zip           arsip vendor 29 MB yang ikut di-commit ke git
```

## Route

- Publik: tanpa middleware khusus. Nama: `home`, `info`, `collab`, `collab.detail`, `musik`, `film`, `merch`, `show`.
- `guest`: `login`. Tidak ada `/register`.
- Admin: `['auth','verified']`, prefix `admin`. `admin.dashboard`, `admin.auth.index` (`can:manage-users`), dan untuk tiap `{info,film,musik,merch,collab,show,logo,utama}`: `admin.X.index`, `admin.X.create`, `admin.X.edit` (`/admin/X/{X}/edit`, route model binding via UUID).

## Pola CRUD admin (ikuti saat menambah modul)

1. `XList`: `WithPagination`, `latest()->latest('id')->paginate(10)`, view memanggil `links('vendor.pagination.admin')`, `protected $listeners = ['deleteX']`, hapus file lalu record, `dispatch('x-deleted', id:)`.
2. `XForm`: satu komponen untuk create dan edit (`$mode`, `mount($x = null)`), validasi, `createX()`/`updateX()`, `#[Locked]` pada `$mode` dan `$existing*`, event sukses hanya dikirim bila simpan berhasil, upload dengan `WithFileUploads`, `dispatch('x-created'|'x-updated')`, gagal: `dispatch('failed-create-x', message:)`.
3. `XEdit`: pembungkus tipis yang merender `<livewire:admin.x.x-form :x="$x" />`.
4. Layout: `#[Layout('layout.auth')]` (Dashboard memakai `->layout()`).
5. JS: tombol hapus dari `<x-admin.actions type="x">` + daftarkan `x` di objek `modules` pada `public/js/admin-delete.js` (event delegation); notifikasi sukses/gagal di `public/js/livewire-alert.js` (redirect ke list).
6. Menu sidebar: `resources/views/layout/slide.blade.php`; route di `routes/web.php`.

## Upload dan gambar

Semua lewat `App\Support\Media`: `store($upload, $folder)` mengecilkan, memperbaiki orientasi EXIF, dan menyimpan WebP (GD) ke `storage/app/public/img/{folder}/{acak20}.webp`; `delete($path)`; `url($path)`. Kolom DB berisi `folder/nama.webp`.

| Folder | Lebar maks |
|---|---|
| `utama` | 1400 |
| `logo` | 600 |
| `info`, `musik`, `merch` | 900 |
| `collab` | 1600 |

Tinggi maks 2400, kualitas 80, batas 50 MP. File asli dipakai bila WebP malah lebih berat. Validasi form: png/jpg/jpeg/webp, 5 MB. Saat update, file baru disimpan dulu, baru yang lama dihapus. Film dan Show tanpa upload.

`php artisan images:optimize [--dry-run] [--prune]` merapikan gambar lama ke folder dan memindahkan file asli ke `storage/app/private/gambar-asli-*`.

Modul bergambar baru: tambahkan folder di `Media::FOLDERS` dan kolomnya di `app/Console/Commands/OptimizeImages.php`.

## Perilaku lain

- Toggle: `MerchList::toggleSold`, `ShowList::toggleTiket`.
- Dashboard: hitung musik/film/merch/collab/show + kunjungan hari ini dan bulan ini.
- `TrackVisitor` hanya mencatat GET yang berhasil di halaman publik (bukan `admin*`, `livewire*`, `storage*`, `login`, `up`).
- Pagination publik: musik/merch 12, film 6, collab 8, show 10; `latest()->latest('id')->paginate()` di `render()`, link biasa `?page=N` (view `vendor/pagination/public`), halaman di luar jangkauan = 404. Home tidak dipaginasi.
- Hak akses baru: definisikan Gate, pasang `can:` di route (diterapkan juga pada request Livewire), sembunyikan menu dengan `@can`.

## Pemulihan password (2026-12-10)
- Super Admin: tombol kunci di `/admin/auth` mengatur ulang password akun LAIN. Semua role: `/admin/password` (wajib password lama).
- Tamu: `/lupa-password` → email → `/reset-password/{token}`. Form hanya aktif bila `MAIL_MAILER` bukan `log`/`array`. Tautan dibangun dari `APP_URL`. Template `views/emails/reset-password.blade.php`.
- Cadangan: `php artisan admin:reset-password {email}`.
- Ganti password selalu lewat `User::changePassword()` (memutus sesi, "Ingat saya", dan token reset). Tes: `tests/Feature/PasswordTest.php`.

## Berjalan di subfolder
MAMP membuka app di `/broddyfaelite/public/`. Jangan tulis alamat berawalan `/` di view/JS: pakai `url()`/`route()`, di `livewire-alert.js` pakai `appBase`. `data-update-uri` Livewire dibetulkan lewat listener `RequestHandled` di `AppServiceProvider`.

## Foto bebas 2-8 (2026-12-12)
Souvenir dan Collab memakai `HasPhotoSlots` (trait) + `<x-admin.photos>`: foto bisa ditambah/dihapus/digeser, minimal 2, maksimal 8 (`Media::MIN_PHOTOS`/`MAX_PHOTOS`). Kolom `image1..image8` diisi berurutan lewat `photoColumns()`; `slots` dan `original` bersifat Locked. Collab: banner terpisah + galeri 2-8; Souvenir: size chart terpisah.

## Statistik, klik, dan log aktivitas (2026-12-12)
- `visitors`: baris baru berisi `page` (dinormalkan lewat `TrackVisitor::PAGES`), `item_id`, `source`, `device`, `visitor_hash`; `ip` TIDAK diisi (hash HMAC IP+browser). Bot, admin yang login, prefetch, dan `TRACK_IGNORE_IPS` tidak dicatat. Selalu pakai `Visitor::tracked()` saat menghitung.
- `clicks`: semua tautan keluar publik memakai `Outbound::url(kind, model)` -> `/go/{kind}/{id}` (tujuan diambil dari DB, hanya http/https). Tambah jenis baru di `Outbound::KINDS`.
- `activity_logs`: trait `LogsActivity` pada model konten dan User (hanya bila admin login). Login gagal dicatat di `Login`. `users.last_login_at`.
- Dashboard: `Admin\Dashboard` (rentang 7/30/90 lewat `?rentang=`), halaman `Admin\Activity` (superadmin). `php artisan stats:prune` (terjadwal harian; di hosting butuh cron `schedule:run`); retensi `STATS_KEEP_DAYS`.

