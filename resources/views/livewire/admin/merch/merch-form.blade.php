<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah souvenir' : 'Ubah souvenir'" :back="route('admin.merch.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.photos class="full" :slots="$slots" :uploads="$uploads" :max="\App\Support\Media::MAX_PHOTOS" :min="\App\Support\Media::MIN_PHOTOS" />

                <x-admin.field label="Nama produk" for="nama">
                    <input wire:model="nama" type="text" id="nama" class="input" required aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Rilisan" for="rilisan">
                    <input wire:model="rilisan" type="text" id="rilisan" class="input" required aria-invalid="{{ $errors->has('rilisan') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Harga (Rp)" for="harga" hint="Opsional. Angka saja, mis. 150000.">
                    <input wire:model="harga" type="number" id="harga" class="input" min="0" step="1" aria-invalid="{{ $errors->has('harga') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Ukuran tersedia" for="ukuran" hint="Opsional. Pisahkan dengan koma, mis. S, M, L, XL.">
                    <input wire:model="ukuran" type="text" id="ukuran" class="input" aria-invalid="{{ $errors->has('ukuran') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Deskripsi" for="deskripsi" class="full" hint="Tampil di sisi kiri halaman detail.">
                    <textarea wire:model="deskripsi" id="deskripsi" class="input" rows="6" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"></textarea>
                </x-admin.field>

                <div class="full" style="max-width: 260px">
                    <x-admin.image name="size_chart" label="Gambar size chart" hint="Opsional. Tampil di sisi kanan halaman detail."
                        :file="$size_chart" :existing="$removeSizeChart ? null : $existingSizeChart" />
                    @if ($size_chart || (! $removeSizeChart && $existingSizeChart))
                        <button type="button" class="link-danger" wire:click="dropSizeChart">Hapus size chart</button>
                    @endif
                </div>

                <x-admin.field label="Link Shopee" for="link_shopee" class="full">
                    <input wire:model="link_shopee" type="url" id="link_shopee" class="input" placeholder="https://shopee.co.id/..." aria-invalid="{{ $errors->has('link_shopee') ? 'true' : 'false' }}">
                </x-admin.field>
                <div class="field full">
                    <label class="switch">
                        <input type="checkbox" role="switch" wire:model.live="sold">
                        <span>{{ $sold ? 'Sold out' : 'Masih tersedia' }}</span>
                    </label>
                </div>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.merch.index')" uploads="uploads,size_chart" />
    </form>
</div>
