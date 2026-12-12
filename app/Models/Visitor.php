<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    /** Hanya kunjungan dengan format baru (halaman sudah dikenali). */
    public function scopeTracked($query)
    {
        return $query->whereNotNull('page');
    }

    protected $fillable = [
        'ip',
        'url',
        'page',
        'item_id',
        'source',
        'device',
        'visitor_hash',
    ];
}
