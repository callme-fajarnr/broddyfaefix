<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckImages extends Command
{
    protected $signature = 'images:check';

    protected $description = 'Cocokkan nama gambar di database dengan file di storage/app/public/img (peka huruf besar/kecil)';

    public function handle(): int
    {
        $root = storage_path('app/public/img');

        if (! is_dir($root)) {
            $this->error("Folder $root tidak ada. Buat folder dan unggah gambarnya.");

            return self::FAILURE;
        }

        $real = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $real[substr($file->getPathname(), strlen($root) + 1)] = true;
        }
        $lower = [];
        foreach (array_keys($real) as $name) {
            $lower[strtolower($name)] = $name;
        }

        $rows = [];
        foreach (['utamas', 'logos', 'infos', 'musiks', 'merches', 'collabs'] as $table) {
            foreach (Schema::getColumns($table) as $col) {
                if (! preg_match('/(foto|image|gambar|logo|cover|banner|size_chart|photo)/i', $col['name'])
                    || ! preg_match('/char|text/', $col['type_name'])) {
                    continue;
                }

                foreach (DB::table($table)->whereNotNull($col['name'])->pluck($col['name']) as $value) {
                    $list = json_decode((string) $value, true);
                    foreach (is_array($list) ? $list : [$value] as $path) {
                        if (! is_string($path) || $path === '' || preg_match('#^https?://#i', $path) || isset($real[$path])) {
                            continue;
                        }
                        $rows[] = ["$table.{$col['name']}", $path, isset($lower[strtolower($path)]) ? 'beda huruf: ' . $lower[strtolower($path)] : 'file tidak ada'];
                    }
                }
            }
        }

        if (! $rows) {
            $this->info('Semua gambar di database cocok dengan file di disk.');

            return self::SUCCESS;
        }

        $this->table(['Kolom', 'Nilai di database', 'Masalah'], $rows);
        $this->warn(count($rows) . ' gambar bermasalah (tampil sebagai placeholder).');

        return self::FAILURE;
    }
}
