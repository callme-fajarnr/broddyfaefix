<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Merch extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    public const ACTIVITY_SUBJECT = 'Souvenir';

    public const ACTIVITY_LABEL = 'nama';

    /** Kolom foto produk, berurutan. */
    public const PHOTOS = ['image1', 'image2', 'image3', 'image4', 'image5', 'image6', 'image7', 'image8'];

    protected $fillable = [
        'nama',
        'rilisan',
        'harga',
        'deskripsi',
        'ukuran',
        'size_chart',
        'image1',
        'image2',
        'image3',
        'image4',
        'image5',
        'image6',
        'image7',
        'image8',
        'sold',
        'link_shopee',
    ];

    /** @return list<string> nilai kolom foto yang terisi */
    public function photos(): array
    {
        return array_values(array_filter($this->only(self::PHOTOS)));
    }

    /** @return list<string> mis. "S, M, L" menjadi ['S', 'M', 'L'] */
    public function sizes(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->ukuran)), 'strlen'));
    }

    public function priceLabel(): ?string
    {
        return $this->harga === null ? null : 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
