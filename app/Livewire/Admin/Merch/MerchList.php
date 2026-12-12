<?php

namespace App\Livewire\Admin\Merch;

use Livewire\WithPagination;

use App\Models\Merch;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Support\Media;

class MerchList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['deleteMerch'];

    public function deleteMerch($id)
    {
        $merch = Merch::find($id);

        if (!$merch) {
            $this->dispatch('failed-delete-merch', message: 'Souvenir tidak ditemukan.');
            return;
        }

        // Hapus semua foto dan size chart
        array_map(Media::delete(...), [...$merch->photos(), $merch->size_chart]);

        // Hapus data merch dari database
        $merch->delete();

        // Dispatch event untuk trigger SweetAlert
        $this->dispatch('merch-deleted', id: $id);
    }

    public function toggleSold($id)
    {
        $merch = Merch::find($id);

        if (!$merch) {
            $this->dispatch('failed-update', message: 'Data souvenir tidak ditemukan.');
            return;
        }

        $merch->sold = !$merch->sold;
        $merch->save();

        // Emit event ke frontend (SweetAlert)
        $this->dispatch('sold-updated', merchId: $merch->id, sold: $merch->sold);
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.merch.merch-list', ['merchs' => Merch::latest()->latest('id')->paginate(10),]);
    }
}
