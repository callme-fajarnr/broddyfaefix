<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Collab as CollabModel;

class Collab extends Component
{
    public function render()
    {
        $collabs = CollabModel::latest()->latest('id')->paginate(8);

        // halaman di luar jangkauan (mis. ?page=999)
        abort_if($collabs->currentPage() > $collabs->lastPage(), 404);

        return view('collab',  ['collabs' => $collabs]) // pakai Blade biasa
            ->layout('layout.app', [
                'title' => 'Collab',
                'active' => 'Colllab', // <-- set active di sini
            ]); // layout dengan navbar
    }
   
}
