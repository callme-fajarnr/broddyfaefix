<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Collab extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Collab';

    public const ACTIVITY_LABEL = 'judul';

    /** Kolom foto galeri, berurutan (banner terpisah). */
    public const PHOTOS = ['image1', 'image2', 'image3', 'image4', 'image5', 'image6', 'image7', 'image8'];

    protected $fillable = [
        'banner',
        'judul',
        'tahun',
        ...self::PHOTOS,
        'deskripsi',
    ];

    /** @return list<string> nilai kolom foto galeri yang terisi */
    public function photos(): array
    {
        return array_values(array_filter($this->only(self::PHOTOS)));
    }
}
