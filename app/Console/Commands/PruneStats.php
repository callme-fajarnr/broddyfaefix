<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Click;
use App\Models\Visitor;
use Illuminate\Console\Command;

class PruneStats extends Command
{
    protected $signature = 'stats:prune {--days= : Simpan data sekian hari terakhir (bawaan: STATS_KEEP_DAYS, 400)}';

    protected $description = 'Hapus data kunjungan, klik, dan aktivitas yang sudah lama supaya tabel tidak terus membesar';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('visitors.keep_days'));
        $before = now()->subDays(max(30, $days));

        foreach ([Visitor::class, Click::class, ActivityLog::class] as $model) {
            $this->line(class_basename($model) . ': ' . $model::where('created_at', '<', $before)->delete() . ' baris dihapus');
        }

        return self::SUCCESS;
    }
}
