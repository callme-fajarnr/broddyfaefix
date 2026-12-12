<?php

namespace App\Livewire\Admin\Musik;

use App\Support\Media;

use Livewire\Attributes\Locked;

use App\Models\Musik;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class MusikForm extends Component
{
    use WithFileUploads;

    public ?Musik $musik = null;

    public $cover;
    #[Locked]
    public $existingCover = null;
    public $judul = '';
    public $ciptaan = '';
    public $link_direct = '';
    public $link_spotify = '';
    public $link_itunes = '';

    #[Locked]
    public $mode = 'create';

    public function mount($musik = null)
    {
        if ($musik) {
            $this->musik        = $musik;
            $this->existingCover = $musik->cover;
            $this->judul        = $musik->judul;
            $this->ciptaan      = $musik->ciptaan;
            $this->link_direct  = $musik->link_direct;
            $this->link_spotify  = $musik->link_spotify;
            $this->link_itunes  = $musik->link_itunes;
            $this->mode         = 'edit';
        }
    }

    public function save()
    {
        $rules = [
            'judul'        => 'required|string|max:255',
            'ciptaan'      => 'required|string|max:255',
            'link_direct'  => 'nullable|url',
            'link_spotify' => 'nullable|url',
            'link_itunes'  => 'nullable|url',
            'cover' => $this->mode === 'create'
                ? 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
                : 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];

        $this->validate($rules);

        if ($this->mode === 'create') {
            $this->createMusik();
        } else {
            $this->updateMusik();
        }
    }

    private function createMusik()
    {
        try {

            $filename = Media::store($this->cover, 'musik');

            Musik::create([
                'cover'        => $filename,
                'judul'        => $this->judul,
                'ciptaan'      => $this->ciptaan,
                'link_direct'  => $this->link_direct,
                'link_spotify' => $this->link_spotify,
                'link_itunes'  => $this->link_itunes,
            ]);

            $this->resetForm();

            $this->dispatch('musik-created');
        } catch (\Throwable $e) {

            logger()->error($e);

            $this->dispatch(
                'failed-create-musik',
                message: $e->getMessage()
            );
        }
    }

    private function updateMusik()
    {
        try {

            $data = [
                'judul'        => $this->judul,
                'ciptaan'      => $this->ciptaan,
                'link_direct'  => $this->link_direct,
                'link_spotify' => $this->link_spotify,
                'link_itunes'  => $this->link_itunes,
            ];

            $replaced = null;

            if ($this->cover) {
                $data['cover'] = Media::store($this->cover, 'musik');
                $replaced = $this->existingCover;
            }

            $this->musik->update($data);
            Media::delete($replaced);

            $this->resetForm();

            $this->dispatch('musik-updated');
        } catch (\Throwable $e) {

            logger()->error($e);

            $this->dispatch(
                'failed-update-musik',
                message: $e->getMessage()
            );
        }
    }

    private function resetForm()
    {
        $this->reset([
            'cover',
            'existingCover',
            'judul',
            'ciptaan',
            'link_direct',
            'link_spotify',
            'link_itunes',
        ]);
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.musik.musik-form');
    }
}
