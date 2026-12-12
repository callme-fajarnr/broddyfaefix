<?php

namespace App\Support;

use App\Models\Info;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Show;
use Illuminate\Database\Eloquent\Model;

/**
 * Tautan keluar yang dicatat kliknya. Alamat tujuan SELALU diambil dari database,
 * bukan dari URL, jadi tidak bisa dipakai sebagai pengalihan ke situs sembarang.
 */
class Outbound
{
    /** kind => [model, kolom tautan, kolom nama, label] */
    public const KINDS = [
        'shopee' => [Merch::class, 'link_shopee', 'nama', 'Shopee'],
        'direct' => [Musik::class, 'link_direct', 'judul', 'Direct'],
        'spotify' => [Musik::class, 'link_spotify', 'judul', 'Spotify'],
        'itunes' => [Musik::class, 'link_itunes', 'judul', 'iTunes'],
        'tiket' => [Show::class, 'link_tiket', 'name_acara', 'Tiket'],
        'info-instagram' => [Info::class, 'instagram', null, 'Instagram'],
        'info-spotify' => [Info::class, 'spotify', null, 'Spotify (Info)'],
        'info-itunes' => [Info::class, 'itunes', null, 'iTunes (Info)'],
        'info-youtube' => [Info::class, 'youtube', null, 'YouTube'],
    ];

    public static function url(string $kind, Model $model): string
    {
        return route('go', ['kind' => $kind, 'id' => $model->getKey()]);
    }

    public static function label(string $kind): string
    {
        return self::KINDS[$kind][3] ?? $kind;
    }
}
