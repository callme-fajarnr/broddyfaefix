<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

/**
 * Mencatat siapa menambah, mengubah, atau menghapus data.
 * Hanya dicatat bila ada admin yang sedang login (seeder, perintah artisan, dan tes tidak dihitung).
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn ($model) => $model->recordActivity('created'));
        static::deleted(fn ($model) => $model->recordActivity('deleted'));
        static::updated(function ($model) {
            // perubahan teknis (waktu login, token) bukan aktivitas admin
            $changed = array_diff(array_keys($model->getChanges()), ['updated_at', 'last_login_at', 'remember_token']);

            if ($changed) {
                $model->recordActivity('updated');
            }
        });
    }

    protected function recordActivity(string $action): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        try {
            ActivityLog::create([
                'user_id' => $user->getKey(),
                'user_name' => $user->name,
                'action' => $action,
                'subject' => static::ACTIVITY_SUBJECT,
                'label' => mb_substr((string) ($this->{static::ACTIVITY_LABEL} ?? ''), 0, 255) ?: null,
            ]);
        } catch (\Throwable $e) {
            report($e); // log aktivitas tidak boleh menggagalkan penyimpanan data
        }
    }
}
