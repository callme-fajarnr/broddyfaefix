<?php

namespace App\Console\Commands;

use App\Models\Collab;
use App\Models\Info;
use App\Models\Logo;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Utama;
use App\Support\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
        {--dry-run : Hanya tampilkan yang akan dikerjakan}
        {--prune : Pindahkan juga file yang tidak dipakai database ke folder cadangan}';

    protected $description = 'Rapikan gambar ke folder per modul dan kompres ke WebP. File asli dicadangkan.';

    private const COLUMNS = [
        Utama::class => ['utama', ['foto1', 'foto2', 'foto3', 'foto4', 'foto5', 'foto6']],
        Logo::class => ['logo', ['logo']],
        Info::class => ['info', ['image']],
        Musik::class => ['musik', ['cover']],
        Merch::class => ['merch', [...Merch::PHOTOS, 'size_chart']],
        Collab::class => ['collab', ['banner', ...Collab::PHOTOS]],
    ];

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $backup = Storage::disk('local')->path('gambar-asli-' . now()->format('Ymd-His'));
        $dry = $this->option('dry-run');
        $converted = $used = $failed = [];
        $before = $after = 0;

        foreach (self::COLUMNS as $model => [$folder, $columns]) {
            foreach ($model::all() as $record) {
                foreach ($columns as $column) {
                    $old = $record->$column;

                    if (! $old || str_starts_with($old, 'http') || ! $disk->exists("img/$old")) {
                        continue;
                    }

                    if (str_starts_with($old, "$folder/")) {
                        $used[] = $old;
                        continue;
                    }

                    if ($dry) {
                        $this->line("$old  ->  $folder/");
                        $used[] = $old;
                        continue;
                    }

                    try {
                        $new = $converted["$folder|$old"]
                            ??= Media::put($disk->path("img/$old"), pathinfo($old, PATHINFO_EXTENSION), $folder);
                    } catch (\Throwable $e) {
                        $failed[] = "$old: {$e->getMessage()}";
                        $used[] = $old;
                        continue;
                    }

                    $record->timestamps = false;
                    $record->forceFill([$column => $new])->saveQuietly();
                }
            }
        }

        // File asli baru dipindah setelah semua record diperbarui.
        foreach (array_keys($converted) as $key) {
            [$folder, $old] = explode('|', $key);

            if ($disk->exists("img/$old") && ! in_array($old, $used, true)) {
                $before += $disk->size("img/$old");
                $after += $disk->size('img/' . $converted[$key]);
                $this->moveToBackup($disk->path("img/$old"), "$backup/$old");
            }
        }

        if ($this->option('prune')) {
            $used = array_merge($used, $this->referencedPaths());

            foreach ($disk->allFiles('img') as $file) {
                $path = substr($file, 4);

                if (in_array($path, $used, true) || basename($file) === '.gitignore') {
                    continue;
                }

                $this->line("tidak dipakai: $path");

                if (! $dry) {
                    $this->moveToBackup($disk->path($file), "$backup/tidak-dipakai/$path");
                }
            }
        }

        foreach ($failed as $message) {
            $this->warn("gagal: $message");
        }

        if (! $dry) {
            $this->info(sprintf('%d gambar dioptimalkan: %d KB menjadi %d KB.', count($converted), $before / 1024, $after / 1024));

            if (is_dir($backup)) {
                $this->info("File asli ada di $backup");
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function referencedPaths(): array
    {
        $paths = [];

        foreach (self::COLUMNS as $model => [, $columns]) {
            foreach ($model::all() as $record) {
                foreach ($columns as $column) {
                    $paths[] = $record->$column;
                }
            }
        }

        return array_filter($paths);
    }

    private function moveToBackup(string $from, string $to): void
    {
        if (! is_dir(dirname($to))) {
            mkdir(dirname($to), 0755, true);
        }

        rename($from, $to);
    }
}
