<?php

namespace App\Livewire;

use App\Models\Merch;
use Livewire\Component;

class MerchDetail extends Component
{
    public Merch $merch;

    public function mount(string $id)
    {
        $this->merch = Merch::findOrFail($id);
    }

    public function render()
    {
        return view('merch-detail')
            ->layout('layout.app', [
                'title' => $this->merch->nama,
                'active' => 'merch',
            ]);
    }
}
