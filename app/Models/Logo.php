<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logo extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Logo';

    public const ACTIVITY_LABEL = 'created_at';

    protected $fillable = [
        'logo',
    ];
}
