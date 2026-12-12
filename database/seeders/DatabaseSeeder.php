<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun dan data dummy hanya untuk pengembangan lokal.
        // Di server asli gunakan: php artisan admin:create
        if (! app()->environment('local', 'testing')) {
            return;
        }


        $user = User::firstOrCreate(
            ['email' => 'jarne@gmail.com'],
            [
                'name' => 'Test User',
                'password' => 'jarne123',
            ]
        );
        $user->forceFill(['role' => User::SUPERADMIN])->save();

        // Jangan menambah duplikat bila konten sudah ada.
        if (DB::table('collabs')->exists() || DB::table('films')->exists()) {
            return;
        }

        // ==========================================
        // COLLABS - 20 DATA
        // ==========================================

        $collabs = [
            ['judul' => 'Kolaborasi Musik Indonesia', 'tahun' => '2024'],
            ['judul' => 'Urban Culture Project', 'tahun' => '2023'],
            ['judul' => 'Creative Youth Movement', 'tahun' => '2024'],
            ['judul' => 'Local Brand Collaboration', 'tahun' => '2022'],
            ['judul' => 'Music Festival Partnership', 'tahun' => '2025'],
            ['judul' => 'Independent Artist Project', 'tahun' => '2023'],
            ['judul' => 'Streetwear Collaboration', 'tahun' => '2024'],
            ['judul' => 'Art and Music Exhibition', 'tahun' => '2022'],
            ['judul' => 'Creative Community Project', 'tahun' => '2025'],
            ['judul' => 'Sound of The City', 'tahun' => '2024'],
            ['judul' => 'Indie Music Collective', 'tahun' => '2023'],
            ['judul' => 'Modern Culture Campaign', 'tahun' => '2025'],
            ['judul' => 'Visual Art Collaboration', 'tahun' => '2024'],
            ['judul' => 'Local Movement Project', 'tahun' => '2023'],
            ['judul' => 'Creative Space Festival', 'tahun' => '2022'],
            ['judul' => 'Music and Lifestyle', 'tahun' => '2025'],
            ['judul' => 'Generation Project', 'tahun' => '2024'],
            ['judul' => 'Alternative Sound Project', 'tahun' => '2023'],
            ['judul' => 'Independent Culture', 'tahun' => '2025'],
            ['judul' => 'Future Creative Movement', 'tahun' => '2024'],
        ];

        foreach ($collabs as $item) {
            DB::table('collabs')->insert([
                'id' => (string) Str::uuid(),
                'judul' => $item['judul'],
                'tahun' => $item['tahun'],
                'banner' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1200',
                'image1' => 'https://images.unsplash.com/photo-1506157786151-b8491531f063?w=800',
                'image2' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800',
                'image3' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800',
                'deskripsi' => 'Dokumentasi kegiatan ' . $item['judul'] . '. Proyek kolaborasi kreatif yang menghadirkan pengalaman baru dalam dunia musik dan seni.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // FILMS - 30 DATA
        // ==========================================

        for ($i = 1; $i <= 30; $i++) {
            DB::table('films')->insert([
                'id' => (string) Str::uuid(),
                'judul' => 'Film Dokumentasi Project ' . $i,
                'tahun' => (string) rand(2020, 2026),
                'link_youtube' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // MERCHES - 30 DATA
        // ==========================================

        $products = [
            'Kaos Original',
            'Hoodie Limited Edition',
            'Totebag Collection',
            'T-Shirt Oversize',
            'Jaket Exclusive',
            'Topi Casual',
            'Sticker Pack',
            'Crewneck Edition',
            'Merchandise Special',
            'Canvas Bag',
        ];

        for ($i = 1; $i <= 30; $i++) {
            DB::table('merches')->insert([
                'id' => (string) Str::uuid(),
                'nama' => $products[($i - 1) % count($products)] . ' #' . $i,
                'rilisan' => (string) rand(2022, 2026),
                'image1' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800',
                'image2' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800',
                'sold' => rand(0, 1),
                'link_shopee' => 'https://shopee.co.id/',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // MUSIKS - 30 DATA
        // ==========================================

        for ($i = 1; $i <= 30; $i++) {
            DB::table('musiks')->insert([
                'id' => (string) Str::uuid(),
                'judul' => 'Single Music Release ' . $i,
                'cover' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=800',
                'link_direct' => 'https://example.com/music/' . $i,
                'ciptaan' => 'Jarne Music',
                'link_spotify' => 'https://open.spotify.com/',
                'link_itunes' => 'https://music.apple.com/',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // SHOWS - 20 DATA
        // ==========================================

        $events = [
            'Live Music Performance',
            'Indie Music Festival',
            'Creative Community Gathering',
            'Acoustic Night',
            'Urban Culture Festival',
            'Music Showcase',
            'Special Anniversary Event',
            'Independent Music Night',
            'Youth Creative Festival',
            'Alternative Music Session',
        ];

        for ($i = 1; $i <= 20; $i++) {
            DB::table('shows')->insert([
                'id' => (string) Str::uuid(),
                'tanggal' => Carbon::today()->addDays($i)->toDateString(),
                'name_acara' => $events[($i - 1) % count($events)] . ' #' . $i,
                'tempat' => [
                    'Yogyakarta',
                    'Jakarta',
                    'Bandung',
                    'Surabaya',
                    'Semarang',
                ][$i % 5],
                'deskripsi' => 'Acara musik dan kreativitas yang menghadirkan pengalaman menarik bagi komunitas dan pengunjung.',
                'tiket' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================================
        // VISITORS - 500 DATA
        // ==========================================

        $urls = [
            '/',
            '/about',
            '/collabs',
            '/films',
            '/merches',
            '/musiks',
            '/shows',
        ];

        for ($i = 1; $i <= 500; $i++) {
            DB::table('visitors')->insert([
                'ip' => '192.168.' . rand(1, 254) . '.' . rand(1, 254),
                'url' => $urls[array_rand($urls)],
                'created_at' => Carbon::now()->subDays(rand(0, 90))
                    ->subHours(rand(0, 23)),
                'updated_at' => now(),
            ]);
        }
    }
}
