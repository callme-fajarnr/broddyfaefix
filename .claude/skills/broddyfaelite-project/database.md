# Database `broddyfae` (MySQL 8.0.40, MAMP port 8889)

18 tabel, 15 migration. Skema live cocok dengan migration.

## Relasi

**Tidak ada satu pun foreign key**, dan model tidak punya `hasMany`/`belongsTo`. Satu-satunya hubungan logis: `sessions.user_id` -> `users.id` (hanya index, tanpa constraint). `password_reset_tokens.email` cocok secara logis dengan `users.email`.

```
users 1 --- n sessions (logis)
utamas, logos, infos, films, musiks, merches, collabs, shows, visitors  -> berdiri sendiri
```

## Tabel konten

Semua memakai `id char(36)` (UUID, trait `HasUuids`) dan `created_at`/`updated_at`. Semua punya PRIMARY KEY `id` (ditambahkan migration `2026_12_10_000002`).

| Tabel (model) | Kolom (varchar 255 NOT NULL kecuali ditulis lain) | Baris* | Catatan |
|---|---|---|---|
| `utamas` (Utama) | `foto1`..`foto6` nullable | 1 | Galeri beranda. foto1..6 menautkan ke collab, info, film, merch, musik, show |
| `logos` (Logo) | `logo` nullable | 1 | Dipakai yang `latest()` di navbar publik dan sidebar admin |
| `infos` (Info) | `image`, `deskripsi` text, `email_bisnis`, `email_label`, `email_booking`, `nomor_booking`, `instagram`, `spotify`, `youtube`, `itunes` (semua nullable) | 1 | Halaman publik mengambil `first()` |
| `films` (Film) | `judul`, `tahun`, `link_youtube` | 61 | |
| `musiks` (Musik) | `judul`, `cover`, `link_direct`, `ciptaan`, `link_spotify`, `link_itunes` | 62 | Link opsional; form menyimpan string kosong |
| `merches` (Merch) | `nama`, `rilisan`, `image1`, `image2`, `sold` tinyint(1) default 0, `link_shopee` | 62 | |
| `collabs` (Collab) | `banner`, `judul`, `tahun`, `image1`, `image2`, `image3`, `deskripsi` text | 41 | |
| `shows` (Show) | `tanggal` date, `name_acara`, `tempat`, `deskripsi` text, `tiket` tinyint(1) default 0 | 42 | `tiket` 1 = AVAILABLE. `link_tiket` varchar nullable, opsional (migration `2026_12_10_000001`) |

## Tabel pelacakan dan akun

- `visitors` (Visitor): `id` bigint AI (PK), `ip` nullable, `url` nullable, timestamps. 1646 baris. `url` adalah path tanpa garis miring depan, kecuali `/`; baris seperti `/collabs`, `/films` adalah data palsu dari seeder.
- `users` (User): `id` bigint AI (PK), `name`, `email` UNIQUE, `email_verified_at` nullable, `password` (cast `hashed`), `remember_token`, timestamps. 1 baris. `role` varchar(20) default `admin`, nilai `superadmin`/`admin` (migration `2026_12_10_000003`; akun yang sudah ada dijadikan superadmin).

## Tabel bawaan Laravel

| Tabel | Kolom kunci | Dipakai |
|---|---|---|
| `sessions` | `id` PK, `user_id` (index), `ip_address`, `user_agent`, `payload`, `last_activity` (index) | Ya (`SESSION_DRIVER=database`) |
| `cache`, `cache_locks` | `key` PK, `value`/`owner`, `expiration` | Ya (`CACHE_STORE=database`) |
| `jobs`, `job_batches`, `failed_jobs` | standar; `failed_jobs.uuid` UNIQUE | `QUEUE_CONNECTION=database`, belum ada job |
| `password_reset_tokens` | `email` PK, `token` | Belum ada fitur reset password |
| `migrations` | `id`, `migration`, `batch` | Sistem |

\* Jumlah baris per 2026-12-10, data lokal.

## Isi kolom gambar

`App\Support\Media::url()` menangani semuanya: path relatif di `storage/img/`, mis. `merch/abc.webp` (upload admin), URL `http(s)` (seeder), dan nilai yang filenya tidak ada, seperti `img/merch/dummy-1.jpg` dari seed lama (tampil `public/images/placeholder.svg`).

## Seeder (`database/seeders/DatabaseSeeder.php`)

Hanya jalan di environment `local`/`testing`. Membuat 1 user (`firstOrCreate`), lalu data dummy **hanya bila `collabs` dan `films` masih kosong**: 20 collabs, 30 films, 30 merches, 30 musiks, 20 shows, 500 visitors. Tidak mengisi `infos`, `logos`, `utamas`. Kredensial user seed ada di file itu; jangan disalin ke tempat lain.

`migrate:fresh` menghapus konten asli yang diunggah; minta izin pemilik dulu.

## Tambahan merches (2026-12-11)
`harga` (int, opsional), `deskripsi`, `ukuran` (teks dipisah koma), `size_chart`, `image3`..`image6` (semua nullable). Foto 1-4 wajib hanya saat membuat produk baru. Daftar kolom foto: `Merch::PHOTOS`.
