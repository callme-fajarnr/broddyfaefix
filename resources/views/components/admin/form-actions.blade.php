@props(['cancel', 'uploads' => ''])

<div class="panel-foot">
    <a class="btn" href="{{ $cancel }}" wire:navigate>Batal</a>
    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save{{ $uploads ? ',' . $uploads : '' }}">
        <span wire:loading.remove wire:target="save">Simpan</span>
        <span wire:loading wire:target="save">Menyimpan…</span>
    </button>
</div>
