/**
 * Konfirmasi hapus untuk semua modul admin.
 * Memakai event delegation supaya tombol tetap aktif setelah Livewire
 * merender ulang atau berpindah halaman.
 */
(() => {
    const modules = {
        info: { event: "deleteInfo", label: "info" },
        film: { event: "deleteFilm", label: "film" },
        musik: { event: "deleteMusik", label: "musik" },
        merch: { event: "deleteMerch", label: "souvenir" },
        collab: { event: "deleteCollab", label: "collab" },
        show: { event: "deleteShow", label: "show" },
        logo: { event: "deleteLogo", label: "logo" },
        utama: { event: "deleteUtama", label: "halaman utama" },
    };

    document.addEventListener("click", (event) => {
        for (const [key, { event: name, label }] of Object.entries(modules)) {
            const button = event.target.closest(`.delete-${key}-btn`);
            if (!button) continue;

            event.preventDefault();
            const id = button.dataset.id;

            Swal.fire({
                title: `Yakin hapus ${label} ini?`,
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#b42318",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal",
            }).then((result) => {
                if (result.isConfirmed) Livewire.dispatch(name, { id });
            });
            return;
        }
    });

    Object.entries(modules).forEach(([key, { label }]) => {
        window.addEventListener(`${key}-deleted`, () => {
            Swal.fire({
                icon: "success",
                title: "Terhapus!",
                text: `Data ${label} berhasil dihapus.`,
                timer: 2000,
                showConfirmButton: false,
            });
        });

        window.addEventListener(`failed-delete-${key}`, (e) => {
            Swal.fire({ icon: "error", title: "Gagal!", text: e.detail.message });
        });
    });
})();
