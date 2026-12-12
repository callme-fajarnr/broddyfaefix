<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Info extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Info';

    public const ACTIVITY_LABEL = 'email_bisnis';

    protected $fillable = [
        'image',
        'deskripsi',
        'email_bisnis',
        'email_label',
        'email_booking',
        'nomor_booking',
        'youtube',
        'spotify',
        'itunes',
        'instagram',
    ];
}
