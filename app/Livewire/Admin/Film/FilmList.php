<?php

namespace App\Livewire\Admin\Film;

use Livewire\WithPagination;

use App\Models\Film;
use Livewire\Component;
use Livewire\Attributes\Layout;


class FilmList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['deleteFilm'];

    public function deleteFilm($id): void
    {
        $film = Film::find($id);

        if (!$film) {
            $this->dispatch('failed-delete-film', message: 'Film tidak ditemukan.');
            return;
        }

        try {
            $film->delete();

            // kirim event sukses ke JS
            $this->dispatch('film-deleted', id: $id);
        } catch (\Throwable $e) {
            $this->dispatch('failed-delete-film', message: $e->getMessage());
        }
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.film.film-list', ['films' => Film::latest()->latest('id')->paginate(10),]);
    }
}
