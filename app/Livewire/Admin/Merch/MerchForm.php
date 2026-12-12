<?php

namespace App\Livewire\Admin\Merch;

use App\Livewire\Concerns\HasPhotoSlots;
use App\Models\Merch;
use App\Support\Media;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class MerchForm extends Component
{
    use WithFileUploads, HasPhotoSlots;

    public ?Merch $merch = null;

    public $size_chart;

    #[Locked]
    public ?string $existingSizeChart = null;

    public bool $removeSizeChart = false;

    public $nama = '';
    public $rilisan = '';
    public $harga = '';
    public $deskripsi = '';
    public $ukuran = '';
    public $link_shopee = '';
    public $sold = false;

    #[Locked]
    public $mode = 'create';

    public function mount($merch = null)
    {
        if ($merch) {
            $this->merch             = $merch;
            $this->existingSizeChart = $merch->size_chart;
            $this->fill($merch->only(['nama', 'rilisan', 'sold']));
            $this->harga       = (string) $merch->harga;
            $this->deskripsi   = (string) $merch->deskripsi;
            $this->ukuran      = (string) $merch->ukuran;
            $this->link_shopee = $merch->link_shopee;
            $this->mode        = 'edit';
        }

        $this->loadSlots($merch?->photos() ?? []);
    }

    public function dropSizeChart()
    {
        $this->size_chart = null;
        $this->removeSizeChart = true;
    }

    public function save()
    {
        $this->validate([
            'nama'        => 'required|string|max:255',
            'rilisan'     => 'required|string|max:255',
            'harga'       => 'nullable|integer|min:0|max:1000000000',
            'deskripsi'   => 'nullable|string|max:3000',
            'ukuran'      => 'nullable|string|max:100',
            'sold'        => 'boolean',
            'link_shopee' => 'nullable|url',
            'size_chart'  => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ] + $this->photoRules());

        if (! $this->photosAreValid()) {
            return;
        }

        $result = ['stored' => []];

        try {
            $result = $this->storePhotos('merch');

            $data = [
                'nama'        => $this->nama,
                'rilisan'     => $this->rilisan,
                'harga'       => $this->harga === '' || $this->harga === null ? null : (int) $this->harga,
                'deskripsi'   => trim((string) $this->deskripsi) ?: null,
                'ukuran'      => trim((string) $this->ukuran) ?: null,
                'sold'        => $this->sold,
                'link_shopee' => (string) $this->link_shopee,
            ] + $this->photoColumns(Merch::PHOTOS, $result['paths']);

            $obsolete = $result['obsolete'];

            if ($this->size_chart) {
                $data['size_chart'] = $result['stored'][] = Media::store($this->size_chart, 'merch');
                $obsolete[] = $this->existingSizeChart;
            } elseif ($this->removeSizeChart) {
                $data['size_chart'] = null;
                $obsolete[] = $this->existingSizeChart;
            }

            if ($this->mode === 'create') {
                Merch::create($data);
            } else {
                $this->merch->update($data);
                array_map(Media::delete(...), $obsolete);
            }

            $created = $this->mode === 'create';
            $this->dispatch($created ? 'merch-created' : 'merch-updated');
        } catch (\Exception $e) {
            report($e);
            array_map(Media::delete(...), $result['stored']);
            $this->dispatch($this->mode === 'create' ? 'failed-create-merch' : 'failed-update-merch', message: $e->getMessage());
        }
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.merch.merch-form');
    }
}
