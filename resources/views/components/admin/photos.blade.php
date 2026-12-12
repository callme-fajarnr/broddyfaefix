@props(['slots', 'uploads', 'max', 'min'])

{{-- Daftar foto yang bisa ditambah, dihapus, dan digeser. Foto pertama = foto utama. --}}
<div {{ $attributes->class('field') }}>
    <span class="label">Foto <span class="muted">({{ count($slots) }} dari {{ $max }} kotak, minimal {{ $min }} terisi)</span></span>
    <small class="hint">Foto pertama menjadi foto utama. Geser dengan tombol panah untuk mengatur urutan.</small>

    <div class="photo-grid">
        @foreach ($slots as $i => $slot)
            @php($key = $slot['key'])
            <div class="photo-slot" wire:key="slot-{{ $key }}">
                <x-admin.image name="uploads.{{ $key }}" label="Foto {{ $i + 1 }}" hint=""
                    :file="$uploads[$key] ?? null" :existing="$slot['path']" />

                <div class="photo-tools">
                    <button type="button" class="icon-btn" wire:click="moveSlot('{{ $key }}', -1)" @disabled($i === 0) aria-label="Geser foto {{ $i + 1 }} ke depan" title="Geser ke depan">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button type="button" class="icon-btn" wire:click="moveSlot('{{ $key }}', 1)" @disabled($i === count($slots) - 1) aria-label="Geser foto {{ $i + 1 }} ke belakang" title="Geser ke belakang">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="icon-btn danger" wire:click="removeSlot('{{ $key }}')" aria-label="Hapus foto {{ $i + 1 }}" title="Hapus foto">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </div>
        @endforeach

        @if (count($slots) < $max)
            <button type="button" class="photo-add" wire:click="addSlot">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah foto
            </button>
        @endif
    </div>

    @error('photos')
        <small class="error" role="alert">{{ $message }}</small>
    @enderror
</div>
