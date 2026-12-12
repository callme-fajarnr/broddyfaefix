<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Show as ShowModel;

class Show extends Component
{
    public function render()
    {
        $shows = ShowModel::latest()->latest('id')->paginate(10);

        // halaman di luar jangkauan (mis. ?page=999)
        abort_if($shows->currentPage() > $shows->lastPage(), 404);

        return view('show', ['shows' => $shows]) // pakai Blade biasa
            ->layout('layout.app', [
                'title' => 'Show',
                'active' => 'show', // <-- set active di sini
            ]); // layout dengan navbar
    }
}
