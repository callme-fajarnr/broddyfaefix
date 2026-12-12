<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Catat hanya kunjungan halaman publik yang berhasil dibuka.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $response->isSuccessful()
            && ! $request->is('admin*', 'livewire*', 'storage*', 'login', 'lupa-password', 'reset-password*', 'up')
        ) {
            try {
                Visitor::create([
                    'ip' => $request->ip(),
                    'url' => $request->path(),
                ]);
            } catch (\Throwable $e) {
                report($e); // statistik tidak boleh membuat halaman gagal
            }
        }

        return $response;
    }
}
