<?php

namespace App\Livewire\Admin\Utama;

use App\Support\Media;
use Livewire\Attributes\Locked;

use App\Models\Utama;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

#[Layout('layout.auth')]
class UtamaForm extends Component
{
    use WithFileUploads;

    public ?Utama $utama = null;

    public $foto1, $foto2, $foto3, $foto4, $foto5, $foto6;
    #[Locked]
    public $existingFoto1 = null;
    #[Locked]
    public $existingFoto2 = null;
    #[Locked]
    public $existingFoto3 = null;
    #[Locked]
    public $existingFoto4 = null;
    #[Locked]
    public $existingFoto5 = null;
    #[Locked]
    public $existingFoto6 = null;

    #[Locked]
    public $mode = 'create';

    public function mount($utama = null)
    {
        if ($utama) {
            $this->utama = $utama;

            $this->existingFoto1 = $utama->foto1;
            $this->existingFoto2 = $utama->foto2;
            $this->existingFoto3 = $utama->foto3;
            $this->existingFoto4 = $utama->foto4;
            $this->existingFoto5 = $utama->foto5;
            $this->existingFoto6 = $utama->foto6;
            $this->mode = 'edit';
        }
    }

    public function save()
    {
        $rules = [];

        foreach (range(1, 6) as $i) {
            $rules['foto' . $i] = $this->mode === 'create'
                ? 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
                : 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $this->validate($rules);

        // $this->mode === 'create'
        //     ? $this->createUtama()
        //     : $this->updateUtama();

        // return redirect()->route('admin.utama.index');
        if ($this->mode === 'create') {
            $this->createUtama();

            // panggil event JS
            $this->dispatch('utama-created');
        } else {
            $this->updateUtama();

            // panggil event JS
            $this->dispatch('utama-updated');
        }
    }

    private function createUtama()
    {
        $data = ['id' => Str::uuid()];

        foreach (range(1, 6) as $i) {
            $data['foto' . $i] = Media::store($this->{'foto' . $i}, 'utama');
        }

        Utama::create($data);
    }

    private function updateUtama()
    {
        $data = [];
        $replaced = [];

        foreach (range(1, 6) as $i) {
            $field = 'foto' . $i;

            if ($this->$field) {
                $data[$field] = Media::store($this->$field, 'utama');
                $replaced[] = $this->{'existingFoto' . $i};
            }
        }

        $this->utama->update($data);
        array_map(Media::delete(...), $replaced);
    }

    public function render()
    {
        return view('livewire.admin.utama.utama-form');
    }
}
