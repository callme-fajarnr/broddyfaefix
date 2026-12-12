<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['kind', 'item_id', 'label', 'source', 'device', 'visitor_hash'];
}
