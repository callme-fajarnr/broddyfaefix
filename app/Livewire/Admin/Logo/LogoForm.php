<?php

namespace App\Livewire\Admin\Logo;

use App\Support\Media;

use Livewire\Attributes\Locked;

use App\Models\Logo;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class LogoForm extends Component
{
    use WithFileUploads;

    public $uploadedLogo; // File upload (TemporaryUploadedFile)
    #[Locked]
    public $existingLogo = null; // Nama file lama dari DB
    #[Locked]
    public $logoId = null; // ID untuk edit
    #[Locked]
    public $mode = 'create';

    public function mount($logo = null)
    {
        if ($logo) {
            $this->logoId = $logo->id;
            $this->existingLogo = $logo->logo;
            $this->mode = 'edit';
        }
    }

    public function save()
    {
        $rules = [
            'uploadedLogo' => ($this->mode === 'create' || !$this->existingLogo)
                ? 'required|image|mimes:png,jpg,jpeg,webp|max:5120'
                : 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ];

        $this->validate($rules);

        if ($this->mode === 'create') {
            $this->createLogo();
        } else {
            $this->updateLogo();
        }
    }

    private function createLogo()
    {
        try {
            $filename = Media::store($this->uploadedLogo, 'logo');

            Logo::create([
                'logo' => $filename,
            ]);

            $this->resetForm();
            $this->dispatch('logo-created');
        } catch (\Exception $e) {
            report($e);
            $this->dispatch('failed-create-logo', message: 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    private function updateLogo()
    {
        try {
            $logo = Logo::findOrFail($this->logoId);

            if ($this->uploadedLogo) {
                $logo->update(['logo' => Media::store($this->uploadedLogo, 'logo')]);
                Media::delete($this->existingLogo);
            }

            $this->resetForm();
            $this->dispatch('logo-updated');
        } catch (\Exception $e) {
            report($e);
            $this->dispatch('failed-update-logo', message: 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    private function resetForm()
    {
        $this->uploadedLogo = null;
        $this->existingLogo = null;
        $this->logoId = null;
        $this->mode = 'create';
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.logo.logo-form');
    }
}
