<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utama extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Halaman Utama';

    public const ACTIVITY_LABEL = 'created_at';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'foto1',
        'foto2',
        'foto3',
        'foto4',
        'foto5',
        'foto6',
    ];
}
