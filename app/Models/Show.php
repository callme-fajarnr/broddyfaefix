<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Show extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Show';

    public const ACTIVITY_LABEL = 'name_acara';

    protected $fillable = [
        'tanggal',
        'name_acara',
        'tempat',
        'deskripsi',
        'tiket',
        'link_tiket',
    ];
}
