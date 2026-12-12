<?php

namespace App\Livewire\Admin;

use App\Models\Collab;
use App\Models\Film;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Show;
use App\Models\Visitor;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    private const DAYS = 14;

    public $visitToday;

    public $visitYesterday;

    public $visitMonth;

    public function mount()
    {
        $this->visitToday = Visitor::whereDate('created_at', Carbon::today())->count();
        $this->visitYesterday = Visitor::whereDate('created_at', Carbon::yesterday())->count();
        $this->visitMonth = Visitor::whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->count();
    }

    public function render()
    {
        $start = Carbon::today()->subDays(self::DAYS - 1);

        $perDay = Visitor::where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        // hari tanpa kunjungan tetap ditampilkan sebagai nol
        $days = collect(range(0, self::DAYS - 1))->map(function ($offset) use ($start, $perDay) {
            $date = $start->copy()->addDays($offset);

            return ['date' => $date, 'total' => (int) ($perDay[$date->toDateString()] ?? 0)];
        });

        // batas atas sumbu: angka bulat terdekat di atas nilai tertinggi
        $max = max(4, $days->max('total'));
        // minimal 2 supaya garis tengah sumbu selalu bilangan bulat
        $step = max(2, 10 ** (strlen((string) $max) - 1));
        $ceiling = (int) (ceil($max / $step) * $step);

        $upcoming = Show::whereDate('tanggal', '>=', Carbon::today());

        return view('livewire.admin.dashboard', [
            'days' => $days,
            'ceiling' => $ceiling,
            'upcomingCount' => (clone $upcoming)->count(),
            'upcoming' => $upcoming->orderBy('tanggal')->limit(5)->get(),
            'topPages' => Visitor::where('created_at', '>=', Carbon::today()->subDays(29))
                ->where('url', 'not like', 'livewire%')
                ->selectRaw('url, count(*) as total')
                ->groupBy('url')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'contents' => [
                ['musik', 'Musik', 'bi-music-note-beamed', Musik::count()],
                ['film', 'Film', 'bi-play-btn', Film::count()],
                ['merch', 'Souvenir', 'bi-bag', Merch::count()],
                ['collab', 'Collab', 'bi-people', Collab::count()],
                ['show', 'Show', 'bi-calendar-event', Show::count()],
            ],
        ])->layout('layout.auth', ['title' => 'Dashboard']);
    }
}
