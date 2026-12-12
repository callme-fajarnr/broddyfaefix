// alamat dasar website, supaya redirect tetap benar bila dipasang di subfolder
const appBase = document.currentScript.src.split('/js/livewire-alert.js')[0];

document.addEventListener('livewire:init', () => {
    // ✅ UTAMA — create & update
    Livewire.on('utama-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data utama berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/utama'; // redirect ke list utama
        });
    });

    Livewire.on('utama-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data utama berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/utama';
        });
    });

    Livewire.on('failed-create-utama', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data utama!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-utama', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data utama!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    // ✅ INFO — create & update
    Livewire.on('info-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data info berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/info';
        });
    });

    Livewire.on('info-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data info berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/info';
        });
    });

    Livewire.on('failed-create-info', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data info!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-info', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data info!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    // ✅ LOGO — create & update
    Livewire.on('logo-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data logo berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/logo';
        });
    });

    Livewire.on('logo-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data logo berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/logo';
        });
    });

    Livewire.on('failed-create-logo', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data logo!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-logo', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data logo!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    // ✅ FILM — create & update
    Livewire.on('film-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data film berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/film';
        });
    });

    Livewire.on('film-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data film berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/film';
        });
    });

    Livewire.on('failed-create-film', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data film!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-film', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data film!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

     // ✅ MUSIK — create & update
    Livewire.on('musik-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data musik berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/musik';
        });
    });

    Livewire.on('musik-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data musik berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/musik';
        });
    });

    Livewire.on('failed-create-musik', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data musik!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-musik', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data musik!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    // ✅ MERCH — create & update
    Livewire.on('merch-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data souvenir berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/souvenir';
        });
    });

    Livewire.on('merch-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data souvenir berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/souvenir';
        });
    });

    Livewire.on('failed-create-merch', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data souvenir!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-merch', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data souvenir!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    // ✅ COLLAB — create & update
    Livewire.on('collab-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data collab berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/collab';
        });
    });

    Livewire.on('collab-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data collab berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/collab';
        });
    });

    Livewire.on('failed-create-collab', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data collab!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-collab', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data collab!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

     // ✅ CSHOW — create & update
    Livewire.on('show-created', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data show berhasil ditambahkan.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/show';
        });
    });

    Livewire.on('show-updated', () => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data show berhasil diperbarui.',
            timer: 1800,
            showConfirmButton: false,
        }).then(() => {
            window.location.href = appBase + '/admin/show';
        });
    });

    Livewire.on('failed-create-show', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal menambah data show!',
            text: message || 'Terjadi kesalahan saat menyimpan data.',
        });
    });

    Livewire.on('failed-update-show', ({ message }) => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memperbarui data show!',
            text: message || 'Terjadi kesalahan saat memperbarui data.',
        });
    });

    /**
     * ========= TOGGLE STATUS =========
     */
    const toast = (title) =>
        Swal.fire({
            toast: true,
            icon: "success",
            title,
            position: "top-end",
            showConfirmButton: false,
            timer: 2000,
        });

    Livewire.on("sold-updated", ({ sold }) =>
        toast(`Status souvenir diubah menjadi ${sold ? "Sold out" : "Tersedia"}`),
    );
    Livewire.on("tiket-updated", ({ tiket }) =>
        toast(`Status tiket diubah menjadi ${tiket ? "Tersedia" : "Habis"}`),
    );
    Livewire.on("failed-update", ({ message }) =>
        Swal.fire({ icon: "error", title: "Gagal!", text: message }),
    );
});
