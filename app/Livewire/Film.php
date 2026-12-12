<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Film as FilmModel;

class Film extends Component
{    
    public function render()
    {
        $films = FilmModel::latest()->latest('id')->paginate(6);

        // halaman di luar jangkauan (mis. ?page=999)
        abort_if($films->currentPage() > $films->lastPage(), 404);

        return view('film',['films' => $films]) // pakai Blade biasa
            ->layout('layout.app', [
                'title' => 'Film',
                'active' => 'film', // <-- set active di sini
            ]); // layout dengan navbar
    }
}
