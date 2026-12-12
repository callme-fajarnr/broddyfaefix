<?php

namespace App\Livewire\Admin\Info;

use App\Support\Media;

use Livewire\Attributes\Locked;

use App\Models\Info;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class InfoForm extends Component
{
    use WithFileUploads;

    public ?Info $info = null;

    public $infoId;
    public $image;
    #[Locked]
    public $existingImage = null;
    public $deskripsi = '';
    public $email_bisnis = '';
    public $email_label = '';
    public $email_booking = '';
    public $nomor_booking = '';
    public $spotify = '';
    public $youtube = '';
    public $itunes = '';
    public $instagram = '';

    #[Locked]
    public $mode = 'create';

    public function mount($info = null)
    {
        if ($info) {
            $this->info          = $info;
            $this->existingImage = $info->image;
            $this->deskripsi     = $info->deskripsi;
            $this->email_bisnis  = $info->email_bisnis;
            $this->email_label   = $info->email_label;
            $this->email_booking = $info->email_booking;
            $this->nomor_booking = $info->nomor_booking;
            $this->spotify = $info->spotify;
            $this->youtube = $info->youtube;
            $this->itunes = $info->itunes;
            $this->instagram = $info->instagram;
            $this->mode          = 'edit';
        }
    }

    public function save()
    {
        $rules = [
            'deskripsi'     => 'required|string',
            'email_bisnis'  => 'nullable|email',
            'email_label'   => 'nullable|email',
            'email_booking' => 'nullable|email',
            'nomor_booking' => 'nullable|string|max:20',
            'spotify' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'itunes' => 'nullable|url',
        ];

        if ($this->mode === 'create') {
            $rules['image'] = 'required|image|mimes:png,jpg,jpeg,webp|max:5120';
        } else {
            $rules['image'] = 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120';
        }

        $this->validate($rules);

        if ($this->mode === 'create') {
            $this->createInfo();
        } else {
            $this->updateInfo();
        }
    }

    private function createInfo()
    {
        try {
            $filename = Media::store($this->image, 'info');

            Info::create([
                'image'         => $filename,
                'deskripsi'     => $this->deskripsi,
                'email_bisnis'  => $this->email_bisnis,
                'email_label'   => $this->email_label,
                'email_booking' => $this->email_booking,
                'nomor_booking' => $this->nomor_booking,
                'youtube' => $this->youtube,
                'itunes' => $this->itunes,
                'spotify' => $this->spotify,
                'instagram' => $this->instagram,
            ]);

            $this->resetForm();

            $this->dispatch('info-created');
        } catch (\Exception $e) {
            report($e);
            $this->dispatch('failed-create-info', message: 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    private function updateInfo()
    {
        try {
            $data = [
                'deskripsi'     => $this->deskripsi,
                'email_bisnis'  => $this->email_bisnis,
                'email_label'   => $this->email_label,
                'email_booking' => $this->email_booking,
                'nomor_booking' => $this->nomor_booking,
                'youtube' => $this->youtube,
                'itunes' => $this->itunes,
                'spotify' => $this->spotify,
                'instagram' => $this->instagram,
            ];

            $replaced = null;

            if ($this->image) {
                $data['image'] = Media::store($this->image, 'info');
                $replaced = $this->existingImage;
            }

            $this->info->update($data);
            Media::delete($replaced);

            $this->resetForm();

            $this->dispatch('info-updated');
        } catch (\Exception $e) {
            report($e);
            $this->dispatch('failed-update-info', message: 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    private function resetForm()
    {
        $this->image         = null;
        $this->deskripsi     = '';
        $this->email_bisnis  = '';
        $this->email_label   = '';
        $this->email_booking = '';
        $this->nomor_booking = '';
        $this->instagram = '';
        $this->itunes = '';
        $this->youtube = '';
        $this->spotify = '';
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.info.info-form');
    }
}
