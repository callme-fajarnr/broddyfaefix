<div class="page">
    <x-admin.header title="Aktivitas" subtitle="Siapa menambah, mengubah, atau menghapus data, dan percobaan masuk yang gagal.">
        <select class="input" style="width: auto" wire:model.live="action" aria-label="Jenis aktivitas">
            <option value="">Semua aktivitas</option>
            @foreach (\App\Models\ActivityLog::ACTIONS as $value => $label)
                <option value="{{ $value }}">{{ ucfirst($label) }}</option>
            @endforeach
        </select>
    </x-admin.header>

    <div class="panel">
        @if ($logs->isEmpty())
            <div class="empty"><p>Belum ada aktivitas tercatat.</p></div>
        @else
            <table class="table">
                <thead><tr><th>Waktu</th><th>Siapa</th><th>Aktivitas</th><th>Data</th></tr></thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr wire:key="log-{{ $log->id }}">
                            <td class="nowrap" title="{{ $log->created_at->format('d-m-Y H:i:s') }}">{{ $log->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</td>
                            <td data-label="Siapa">{{ $log->user_name ?? '-' }}</td>
                            <td data-label="Aktivitas">
                                <span class="tag">{{ \App\Models\ActivityLog::ACTIONS[$log->action] ?? $log->action }}</span>
                                {{ $log->subject }}
                            </td>
                            <td data-label="Data">{{ $log->label ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $logs->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
