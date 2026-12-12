<?php

namespace App\Livewire\Admin\Collab;

use Livewire\WithPagination;

use App\Models\Collab;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Support\Media;

class CollabList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['deleteCollab'];

    public function deleteCollab($id)
    {
        $collab = Collab::find($id);

        if (!$collab) {
            $this->dispatch('failed-delete-collab', message: 'Collab tidak ditemukan.');
            return;
        }

        // Hapus banner dan semua foto galeri
        array_map(Media::delete(...), [$collab->banner, ...$collab->photos()]);

        // Hapus data collab dari database
        $collab->delete();

        // Dispatch event untuk trigger SweetAlert
        $this->dispatch('collab-deleted', id: $id);
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.collab.collab-list', ['collabs' => Collab::latest()->latest('id')->paginate(10),]);
    }
}
