<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'user_name', 'action', 'subject', 'label'];

    public const ACTIONS = [
        'created' => 'menambah',
        'updated' => 'mengubah',
        'deleted' => 'menghapus',
        'login_failed' => 'gagal masuk',
    ];
}
