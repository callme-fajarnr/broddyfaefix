<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Membaca siapa pengunjungnya: bot atau bukan, perangkat, dari mana datang, dan hash anonim. */
class Traffic
{
    private const BOT = '/bot|crawl|spider|slurp|preview|fetch|scan|monitor|uptime|lighthouse|headless|curl|wget|python|java\/|go-http|httpclient|axios|node-fetch|okhttp|facebookexternalhit|whatsapp|telegram|discord|pingdom|gtmetrix/i';

    private const SOURCES = [
        'google' => ['google.'],
        'pencarian' => ['bing.', 'duckduckgo.', 'yahoo.', 'ecosia.', 'baidu.', 'yandex.'],
        'instagram' => ['instagram.', 'l.instagram.'],
        'facebook' => ['facebook.', 'fb.', 'm.facebook.'],
        'tiktok' => ['tiktok.'],
        'youtube' => ['youtube.', 'youtu.be'],
        'spotify' => ['spotify.'],
        'x' => ['twitter.', 't.co', 'x.com'],
        'whatsapp' => ['wa.me', 'whatsapp.'],
        'linktree' => ['linktr.ee', 'lin.ee', 'bio.link', 'beacons.ai'],
    ];

    public static function isBot(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return $agent === ''
            || preg_match(self::BOT, $agent) === 1
            || in_array(strtolower((string) ($request->header('Sec-Purpose') ?? $request->header('Purpose'))), ['prefetch', 'prefetch;prerender'], true);
    }

    public static function device(Request $request): string
    {
        $agent = (string) $request->userAgent();

        return match (true) {
            (bool) preg_match('/ipad|tablet|kindle|silk/i', $agent) => 'tablet',
            (bool) preg_match('/mobi|android|iphone|ipod/i', $agent) => 'mobile',
            default => 'desktop',
        };
    }

    /** Dari mana pengunjung datang: ?utm_source=... lebih dulu, lalu header Referer. */
    public static function source(Request $request): string
    {
        $utm = strtolower(preg_replace('/[^a-z0-9._-]/i', '', (string) $request->query('utm_source', '')));

        if ($utm !== '') {
            return substr($utm, 0, 30);
        }

        $referer = (string) $request->headers->get('referer', '');
        $host = strtolower((string) parse_url($referer, PHP_URL_HOST));

        if ($host === '') {
            return 'direct';
        }

        if ($host === strtolower($request->getHost())) {
            return 'internal';
        }

        foreach (self::SOURCES as $name => $needles) {
            foreach ($needles as $needle) {
                if (str_contains($host, $needle)) {
                    return $name;
                }
            }
        }

        return 'lainnya';
    }

    /** Pengenal anonim: IP + browser dicampur dengan kunci aplikasi, IP aslinya tidak disimpan. */
    public static function hash(Request $request): string
    {
        return substr(hash_hmac('sha256', $request->ip() . '|' . $request->userAgent(), (string) config('app.key')), 0, 32);
    }
}
