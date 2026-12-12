<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Merch as MerchModel;

class Merch extends Component
{    public function render()
    {
        $merchs = MerchModel::latest()->latest('id')->paginate(12);

        // halaman di luar jangkauan (mis. ?page=999)
        abort_if($merchs->currentPage() > $merchs->lastPage(), 404);

        return view('merch', ['merchs' => $merchs]) // pakai Blade biasa
            ->layout('layout.app', [
                'title' => 'Souvenir',
                'active' => 'merch', // <-- set active di sini
            ]); // layout dengan navbar
    }
}
