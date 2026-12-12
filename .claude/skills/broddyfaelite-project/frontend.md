# Frontend

## Layout

- `layout/app.blade.php` (publik + login): Bootstrap 5.0.2 CDN, Bootstrap Icons, `public/css/style.css`, `public/js/script.js`, `<livewire:partial.navbar />`. `<livewire:partial.footer />` di bawah konten. `@livewireScripts` tidak ditulis (Livewire menyuntikkan asetnya otomatis).
- `layout/auth.blade.php` = layout PANEL ADMIN (namanya warisan): hanya `css/admin.css`, Bootstrap Icons, SweetAlert2, `js/livewire-alert.js`, `js/admin-delete.js`. Tanpa Bootstrap/AdminLTE/jQuery; interaksi (menu HP, lightbox) pakai Alpine bawaan Livewire. Meng-include `layout/slide.blade.php` (sidebar). Skrip diberi `data-navigate-once` karena sidebar memakai `wire:navigate`.
- `layout/guest.blade.php`: halaman login.
- Komponen admin: `components/admin/{header,field,image,form-actions,actions,empty}.blade.php`. Pakai ini untuk halaman baru, jangan menulis markup/kelas sendiri. View `*-edit` hanya pembungkus yang memanggil `*-form`.
- Gaya admin: netral putih/hitam + hijau `#1f7a45`, font sistem. Sidebar jadi off-canvas di ≤980px; tabel jadi kartu di ≤720px (setiap `td` butuh `data-label`). Grafik Dashboard = bar CSS yang dirender server.

## View publik (`resources/views/`)

`home` (galeri 6 foto), `info` (bio + kontak, `.scroll-content`), `musik` (kartu rilis + link), `film` (iframe YouTube, URL diubah ke embed di Blade), `merch` (carousel + badge Sold Out + Shopee), `collab` (daftar banner), `detail` (detail collab), `show` (daftar jadwal).

## View lain

- `livewire/admin/**`: pasangan `x-list`, `x-form`, `x-edit` per modul; `dashboard`; `auth/index`.
- `livewire/partial/{navbar,footer}`, `livewire/auth/{login,logout}`.
- `vendor/pagination/*`: admin memakai `vendor/pagination/admin.blade.php`, publik `vendor/pagination/public.blade.php`.
- Tidak terpakai: `welcome.blade.php`, `views/baru` (draft).

## CSS dan JS

- Gambar di daftar memakai `loading="lazy"`; tiga foto pertama beranda `eager`. CSS/JS lokal diberi `?v=filemtime()` di layout karena `public/.htaccess` menyimpannya di cache.

- `public/css/style.css` (~1440 baris), dibagi komentar: navbar, home, layout 3 kolom (info), footer, show, merch, musik, film, collab; responsive di 768/992/1024 px. Kelas diberi sufiks per halaman (`-merch`, `-film`, `-colab`).
- Di akhir `style.css`: gaya `.public-pagination` dan aturan desktop yang memendekkan area 85-87vh agar footer tidak terpotong. Tinggi footer 41px; sesuaikan angka `calc()` bila footer berubah.
- Pemilik ingin tampilan publik dipertahankan: perbaiki tanpa mendesain ulang.
- Pesan validasi: `lang/id/validation.php`; `config/app.php` mengunci `locale` ke `id`. Field baru → tambahkan nama di `attributes`.
- `public/js/script.js`: `toggleMenu()` dan scroll-spy halaman info. Toast admin ada di `livewire-alert.js`.
- Semua `<script>` di layout memakai `data-navigate-once`; karena `wire:navigate`, jangan bergantung pada `DOMContentLoaded` saja (pakai `livewire:navigated` atau event delegation). Grafik dashboard dibuat di `initDashboard` pada `layout/auth`.
- Font: Jake Bitch Dude, Conthrax, The Dark Jackal, Orbitron (CDN); Conthrax juga di `public/fonts`.
- `resources/css`, `resources/js`, `vite.config.js`, `tailwind.config.js`, `postcss.config.js`: sisa scaffold, tidak dimuat layout. Edit CSS langsung di `public/`.

## Merch publik (dirombak 2026-12-11)
`/merch` = grid `.mg-*` (3 kolom, QUICK SHOP saat hover); `/merch/{id}` = `merch-detail.blade.php` `.pd-*`: info kiri dan size chart kanan sticky, foto tengah yang scroll. Sticky butuh `overflow-x: clip` pada html/body (sudah di style.css). Kelas lama `.product-item-merch` masih dipakai halaman Musik, jangan dihapus.

## Souvenir, header menempel, ganti foto (2026-12-11)
- Di tampilan namanya "Souvenir" (URL `/souvenir`, `/admin/souvenir`; `/merch` dialihkan). Nama internal tetap `merch`: tabel, model, kelas, nama route.
- Navbar `.site-header` dan judul `.page-head` sticky; tingginya di `--header-h` (diisi `script.js`). Halaman publik baru: beri judulnya `page-head`. Jangan kembalikan `overflow-x: hidden` pada html/body.
- Daftar souvenir: hover foto mengganti gambar (`data-photos`, `script.js`).
- Gaya publik: font teks monospace dikunci di blok akhir `style.css` (header dikecualikan). Bingkai hover ada di blok "BINGKAI TITIK-TITIK"; kartu baru tambahkan ke daftar itu.

- Header publik dibuat tipis (navbar 44px, logo dipotong 150x40 karena file logo kotak 600x600 berisi ruang kosong). Isi halaman penuh memakai `--header-h` dan `--footer-h`. Beranda tanpa bingkai hover (sengaja).
