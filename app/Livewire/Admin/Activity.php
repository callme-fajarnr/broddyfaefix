<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Activity extends Component
{
    use WithPagination;

    #[Url(as: 'jenis')]
    public string $action = '';

    // dicek juga di setiap request Livewire, bukan hanya di route
    public function boot()
    {
        Gate::authorize('manage-users');
    }

    public function updatingAction(): void
    {
        $this->resetPage();
    }

    #[Layout('layout.auth', ['title' => 'Aktivitas'])]
    public function render()
    {
        $logs = ActivityLog::query()
            ->when(array_key_exists($this->action, ActivityLog::ACTIONS), fn ($q) => $q->where('action', $this->action))
            ->latest('id')
            ->paginate(25);

        return view('livewire.admin.activity', ['logs' => $logs]);
    }
}
