<?php

namespace App\Livewire\Concerns;

use App\Support\Media;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

/**
 * Daftar foto yang bisa ditambah, dihapus, dan diurutkan (minimal 2, maksimal 8).
 * Foto pertama adalah foto utama. Dipakai oleh form Souvenir dan Collab.
 */
trait HasPhotoSlots
{
    /** @var list<array{key: string, path: ?string}> kotak foto, berurutan */
    #[Locked]
    public array $slots = [];

    /** @var list<string> foto yang sudah tersimpan saat form dibuka */
    #[Locked]
    public array $original = [];

    /** @var array<string, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile> */
    public array $uploads = [];

    /** @param list<?string> $paths */
    protected function loadSlots(array $paths): void
    {
        $paths = array_values(array_filter($paths));
        $this->original = $paths;

        foreach ($paths as $path) {
            $this->slots[] = ['key' => Str::lower(Str::random(8)), 'path' => $path];
        }

        while (count($this->slots) < Media::MIN_PHOTOS) {
            $this->addSlot();
        }
    }

    public function addSlot(): void
    {
        if (count($this->slots) < Media::MAX_PHOTOS) {
            $this->slots[] = ['key' => Str::lower(Str::random(8)), 'path' => null];
        }
    }

    public function removeSlot(string $key): void
    {
        $this->slots = array_values(array_filter($this->slots, fn ($slot) => $slot['key'] !== $key));
        unset($this->uploads[$key]);
        $this->resetErrorBag('photos');
    }

    public function moveSlot(string $key, int $direction): void
    {
        $index = array_search($key, array_column($this->slots, 'key'), true);
        $target = $index === false ? -1 : $index + $direction;

        if ($target < 0 || $target >= count($this->slots)) {
            return;
        }

        [$this->slots[$index], $this->slots[$target]] = [$this->slots[$target], $this->slots[$index]];
    }

    protected function photoRules(): array
    {
        return ['uploads.*' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120'];
    }

    /** Jumlah foto yang akan tersimpan (yang sudah ada + yang baru dipilih). */
    protected function photoCount(): int
    {
        return count(array_filter($this->slots, fn ($slot) => $slot['path'] || isset($this->uploads[$slot['key']])));
    }

    protected function photosAreValid(): bool
    {
        if ($this->photoCount() < Media::MIN_PHOTOS) {
            $this->addError('photos', 'Isi minimal ' . Media::MIN_PHOTOS . ' foto.');

            return false;
        }

        return true;
    }

    /**
     * Simpan upload baru dan susun daftar akhir.
     *
     * @return array{paths: list<string>, stored: list<string>, obsolete: list<string>}
     */
    protected function storePhotos(string $folder): array
    {
        $paths = $stored = $kept = [];

        foreach ($this->slots as $slot) {
            if (isset($this->uploads[$slot['key']])) {
                $paths[] = $stored[] = Media::store($this->uploads[$slot['key']], $folder);
            } elseif ($slot['path']) {
                $paths[] = $kept[] = $slot['path'];
            }
        }

        return ['paths' => $paths, 'stored' => $stored, 'obsolete' => array_values(array_diff($this->original, $kept))];
    }

    /** Isi kolom image1..imageN; sisanya dikosongkan. */
    protected function photoColumns(array $columns, array $paths): array
    {
        $data = [];

        foreach ($columns as $i => $column) {
            $data[$column] = $paths[$i] ?? null;
        }

        return $data;
    }
}
