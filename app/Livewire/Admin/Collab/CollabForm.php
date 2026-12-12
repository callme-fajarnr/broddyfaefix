<?php

namespace App\Livewire\Admin\Collab;

use App\Livewire\Concerns\HasPhotoSlots;
use App\Models\Collab;
use App\Support\Media;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class CollabForm extends Component
{
    use WithFileUploads, HasPhotoSlots;

    public ?Collab $collab = null;

    public $banner;

    #[Locked]
    public ?string $existingBanner = null;

    public $judul = '';
    public $tahun = '';
    public $deskripsi = '';

    #[Locked]
    public $mode = 'create';

    public function mount($collab = null)
    {
        if ($collab) {
            $this->collab         = $collab;
            $this->existingBanner = $collab->banner;
            $this->judul          = $collab->judul;
            $this->tahun          = $collab->tahun;
            $this->deskripsi      = $collab->deskripsi;
            $this->mode           = 'edit';
        }

        $this->loadSlots($collab?->photos() ?? []);
    }

    public function save()
    {
        $this->validate([
            'judul'     => 'required|string|max:255',
            'tahun'     => 'required|string|max:255',
            'deskripsi' => 'required|string|max:1000',
            'banner'    => ($this->mode === 'create' ? 'required' : 'nullable') . '|image|mimes:png,jpg,jpeg,webp|max:5120',
        ] + $this->photoRules());

        if (! $this->photosAreValid()) {
            return;
        }

        $result = ['stored' => []];

        try {
            $result = $this->storePhotos('collab');

            $data = [
                'judul'     => $this->judul,
                'tahun'     => $this->tahun,
                'deskripsi' => $this->deskripsi,
            ] + $this->photoColumns(Collab::PHOTOS, $result['paths']);

            $obsolete = $result['obsolete'];

            if ($this->banner) {
                $data['banner'] = $result['stored'][] = Media::store($this->banner, 'collab');
                $obsolete[] = $this->existingBanner;
            }

            if ($this->mode === 'create') {
                Collab::create($data);
            } else {
                $this->collab->update($data);
                array_map(Media::delete(...), $obsolete);
            }

            $this->dispatch($this->mode === 'create' ? 'collab-created' : 'collab-updated');
        } catch (\Exception $e) {
            report($e);
            array_map(Media::delete(...), $result['stored']);
            $this->dispatch($this->mode === 'create' ? 'failed-create-collab' : 'failed-update-collab', message: $e->getMessage());
        }
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.collab.collab-form');
    }
}
