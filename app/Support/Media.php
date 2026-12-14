<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class Media
{
    /**
     * Folder di dalam storage/app/public/img beserta lebar maksimal gambarnya (px).
     */
    public const FOLDERS = [
        'utama' => 1400,
        'logo' => 600,
        'info' => 900,
        'musik' => 900,
        'merch' => 1400,
        'collab' => 1600,
    ];

    /** Jumlah foto per souvenir / collab. */
    public const MIN_PHOTOS = 2;

    public const MAX_PHOTOS = 8;

    private const MAX_HEIGHT = 2400;

    private const MAX_PIXELS = 50_000_000;

    private const QUALITY = 80;

    /**
     * URL gambar untuk nilai kolom database: path relatif terhadap storage/img,
     * URL penuh (data seeder), atau placeholder bila filenya tidak ada.
     */
    public static function url(?string $path): string
    {
        if ($path && preg_match('#^https?://#i', $path)) {
            return $path;
        }

        if ($path && Storage::disk('public')->exists('img/' . $path)) {
            // symlink public/storage ada -> pakai langsung; kalau tidak, lewat route /media
            return is_dir(public_path('storage'))
                ? asset('storage/img/' . $path)
                : route('media', ['path' => $path]);
        }

        return asset('images/placeholder.svg');
    }

    /**
     * Simpan upload sebagai gambar yang sudah dikecilkan.
     * Mengembalikan nilai untuk disimpan di database, mis. "merch/abc.webp".
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        return self::put($file->getRealPath(), $file->getClientOriginalExtension(), $folder);
    }

    public static function put(string $source, string $extension, string $folder): string
    {
        $maxWidth = self::FOLDERS[$folder];
        $name = $folder . '/' . Str::lower(Str::random(20));
        $info = @getimagesize($source);

        if (! $info) {
            throw new RuntimeException('File bukan gambar yang valid.');
        }

        [$width, $height] = $info;

        if ($width * $height > self::MAX_PIXELS) {
            throw new RuntimeException('Resolusi gambar terlalu besar (maksimal 50 megapiksel).');
        }

        $webp = function_exists('imagewebp') ? self::toWebp($source, $info[2], $maxWidth) : null;

        // Pakai file asli bila konversi tidak bisa, atau hasilnya malah lebih berat.
        $keepOriginal = $webp === null
            || ($width <= $maxWidth && $height <= self::MAX_HEIGHT && strlen($webp) >= filesize($source));

        $path = $name . '.' . ($keepOriginal ? Str::lower($extension) : 'webp');
        $saved = Storage::disk('public')->put('img/' . $path, $keepOriginal ? file_get_contents($source) : $webp);

        if (! $saved) {
            throw new RuntimeException('Gambar gagal disimpan ke storage.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path && ! preg_match('#^https?://#i', $path)) {
            Storage::disk('public')->delete('img/' . $path);
        }
    }

    private static function toWebp(string $source, int $type, int $maxWidth): ?string
    {
        // gambar besar butuh banyak memori saat diproses
        if (ini_parse_quantity(ini_get('memory_limit')) > 0 && ini_parse_quantity(ini_get('memory_limit')) < 512 << 20) {
            ini_set('memory_limit', '512M');
        }

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default => false,
        };

        if (! $image) {
            return null;
        }

        imagepalettetotruecolor($image);
        $image = self::fixOrientation($image, $source, $type);

        $scale = min(1, $maxWidth / imagesx($image), self::MAX_HEIGHT / imagesy($image));
        $width = max(1, (int) round(imagesx($image) * $scale));
        $height = max(1, (int) round(imagesy($image) * $scale));

        $result = imagecreatetruecolor($width, $height);
        imagealphablending($result, false);
        imagesavealpha($result, true);
        imagecopyresampled($result, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        ob_start();
        $ok = imagewebp($result, null, self::QUALITY);
        $data = ob_get_clean();

        return $ok && $data !== '' ? $data : null;
    }

    /** Foto dari HP sering disimpan miring dan hanya ditandai lewat EXIF. */
    private static function fixOrientation(GdImage $image, string $source, int $type): GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $angle = match (@exif_read_data($source)['Orientation'] ?? null) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }
}
