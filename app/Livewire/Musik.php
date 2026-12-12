<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Musik as MusikModel;

class Musik extends Component
{
    public function render()
    {
        $musiks = MusikModel::latest()->latest('id')->paginate(12);

        // halaman di luar jangkauan (mis. ?page=999)
        abort_if($musiks->currentPage() > $musiks->lastPage(), 404);

        return view('musik', ['musiks' => $musiks]) // pakai Blade biasa
            ->layout('layout.app', [
                'title' => 'Musik',
                'active' => 'musik', // <-- set active di sini
            ]); // layout dengan navbar
    }
}
