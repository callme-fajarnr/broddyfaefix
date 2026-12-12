<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Musik extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Musik';

    public const ACTIVITY_LABEL = 'judul';

    protected $fillable = [
        'link_direct',
        'judul',
        'ciptaan',
        'cover',
        'link_spotify',
        'link_itunes',
    ];
}
