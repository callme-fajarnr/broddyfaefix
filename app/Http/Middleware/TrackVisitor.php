<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use App\Support\Traffic;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /** Nama route halaman publik => nama halaman pada statistik. */
    public const PAGES = [
        'home' => 'home',
        'info' => 'info',
        'musik' => 'musik',
        'film' => 'film',
        'merch' => 'souvenir',
        'merch.detail' => 'souvenir-detail',
        'collab' => 'collab',
        'collab.detail' => 'collab-detail',
        'show' => 'show',
    ];

    /**
     * Catat hanya kunjungan halaman publik yang berhasil dibuka oleh manusia:
     * bot, admin yang sedang login, IP yang dikecualikan, dan prefetch tidak dihitung.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $page = self::PAGES[$request->route()?->getName()] ?? null;

        if (
            $page
            && $request->isMethod('GET')
            && $response->isSuccessful()
            && ! Traffic::isBot($request)
            && ! $request->user()
            && ! in_array($request->ip(), config('visitors.ignore_ips'), true)
        ) {
            try {
                Visitor::create([
                    'url' => '/' . ltrim($request->path(), '/'),
                    'page' => $page,
                    'item_id' => $request->route('id'),
                    'source' => Traffic::source($request),
                    'device' => Traffic::device($request),
                    'visitor_hash' => Traffic::hash($request),
                ]);
            } catch (\Throwable $e) {
                report($e); // statistik tidak boleh membuat halaman gagal
            }
        }

        return $response;
    }
}
