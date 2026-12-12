<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\Click;
use App\Models\Collab;
use App\Models\Film;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Show;
use App\Models\Visitor;
use App\Support\Outbound;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;
use Livewire\Component;

class Dashboard extends Component
{
    public const RANGES = [7, 30, 90];

    #[Url(as: 'rentang')]
    public int $range = 30;

    public function setRange(int $days): void
    {
        $this->range = in_array($days, self::RANGES, true) ? $days : 30;
    }

    public function render()
    {
        $range = in_array($this->range, self::RANGES, true) ? $this->range : 30;
        $today = Carbon::today();
        $start = $today->copy()->subDays($range - 1);
        $prevStart = $start->copy()->subDays($range);

        $visits = fn () => Visitor::tracked();
        $uniques = fn ($from, $to = null) => (int) $visits()->where('created_at', '>=', $from)
            ->when($to, fn ($q) => $q->where('created_at', '<', $to))->distinct()->count('visitor_hash');
        $views = fn ($from, $to = null) => $visits()->where('created_at', '>=', $from)
            ->when($to, fn ($q) => $q->where('created_at', '<', $to))->count();
        $clicks = fn ($from, $to = null) => Click::where('created_at', '>=', $from)
            ->when($to, fn ($q) => $q->where('created_at', '<', $to))->count();

        $uniqueNow = $uniques($start);
        $viewsNow = $views($start);
        $clicksNow = $clicks($start);

        $perDay = $visits()->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as views, count(distinct visitor_hash) as uniques')
            ->groupBy('day')->get()->keyBy('day');

        // hari tanpa kunjungan tetap ditampilkan sebagai nol
        $days = collect(range(0, $range - 1))->map(function ($offset) use ($start, $perDay) {
            $date = $start->copy()->addDays($offset);
            $row = $perDay->get($date->toDateString());

            return ['date' => $date, 'uniques' => (int) ($row->uniques ?? 0), 'views' => (int) ($row->views ?? 0)];
        });

        $max = max(4, $days->max('uniques'));
        $step = max(2, 10 ** (strlen((string) $max) - 1));
        $ceiling = (int) (ceil($max / $step) * $step);

        $sources = $visits()->where('created_at', '>=', $start)->where('source', '!=', 'internal')
            ->selectRaw('source, count(*) as n')->groupBy('source')->orderByDesc('n')->limit(7)->get();
        $devices = $visits()->where('created_at', '>=', $start)->whereNotNull('device')
            ->selectRaw('device, count(distinct visitor_hash) as n')->groupBy('device')->orderByDesc('n')->get();

        $sections = ['home' => 'Beranda', 'info' => 'Info', 'musik' => 'Musik', 'film' => 'Film', 'souvenir' => 'Souvenir', 'collab' => 'Collab', 'show' => 'Show'];
        $pageViews = $visits()->where('created_at', '>=', $start)->selectRaw('page, count(*) as n')->groupBy('page')->pluck('n', 'page');
        $pages = collect($sections)->map(fn ($label, $key) => [
            'label' => $label,
            'views' => (int) ($pageViews[$key] ?? 0) + (int) ($pageViews[$key . '-detail'] ?? 0),
        ])->sortByDesc('views')->values();

        $topItems = $this->topItems($start);
        $topClicks = Click::where('created_at', '>=', $start)->selectRaw('kind, item_id, max(label) as label, count(*) as n')
            ->groupBy('kind', 'item_id')->orderByDesc('n')->limit(6)->get();
        $clickKinds = Click::where('created_at', '>=', $start)->selectRaw('kind, count(*) as n')->groupBy('kind')->orderByDesc('n')->get();

        $attention = $this->attention();
        $upcoming = Show::whereDate('tanggal', '>=', $today)->orderBy('tanggal');
        $isSuper = Gate::allows('manage-users');

        return view('livewire.admin.dashboard', [
            'range' => $range,
            'days' => $days,
            'ceiling' => $ceiling,
            'labelEvery' => $range <= 14 ? 1 : ($range <= 30 ? 5 : 10),
            'uniqueToday' => $uniques($today),
            'uniqueYesterday' => $uniques($today->copy()->subDay(), $today),
            'uniqueNow' => $uniqueNow,
            'uniqueTrend' => $this->trend($uniqueNow, $uniques($prevStart, $start)),
            'viewsNow' => $viewsNow,
            'viewsTrend' => $this->trend($viewsNow, $views($prevStart, $start)),
            'clicksNow' => $clicksNow,
            'clicksTrend' => $this->trend($clicksNow, $clicks($prevStart, $start)),
            'trackedSince' => $visits()->min('created_at'),
            'sources' => $sources,
            'sourceTotal' => max(1, $sources->sum('n')),
            'devices' => $devices,
            'deviceTotal' => max(1, $devices->sum('n')),
            'pages' => $pages,
            'pageMax' => max(1, $pages->max('views')),
            'topItems' => $topItems,
            'topClicks' => $topClicks,
            'clickKinds' => $clickKinds,
            'attention' => $attention,
            'upcomingCount' => (clone $upcoming)->count(),
            'upcoming' => $upcoming->limit(5)->get(),
            'isSuper' => $isSuper,
            'activity' => $isSuper ? ActivityLog::latest('id')->limit(8)->get() : collect(),
            'failedLogins' => $isSuper ? ActivityLog::where('action', 'login_failed')->where('created_at', '>=', now()->subDays(7))->count() : 0,
            'system' => $isSuper ? $this->system() : [],
        ])->layout('layout.auth', ['title' => 'Dashboard']);
    }

    /** @return array{pct: ?int, dir: string} */
    private function trend(int $now, int $before): array
    {
        if ($before === 0) {
            return ['pct' => null, 'dir' => $now > 0 ? 'new' : 'flat'];
        }

        $pct = (int) round(($now - $before) / $before * 100);

        return ['pct' => abs($pct), 'dir' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat')];
    }

    private function topItems(Carbon $start)
    {
        $rows = Visitor::tracked()->where('created_at', '>=', $start)
            ->whereIn('page', ['souvenir-detail', 'collab-detail'])->whereNotNull('item_id')
            ->selectRaw('page, item_id, count(*) as n')->groupBy('page', 'item_id')->orderByDesc('n')->limit(6)->get();

        $names = [
            'souvenir-detail' => Merch::whereIn('id', $rows->where('page', 'souvenir-detail')->pluck('item_id'))->pluck('nama', 'id'),
            'collab-detail' => Collab::whereIn('id', $rows->where('page', 'collab-detail')->pluck('item_id'))->pluck('judul', 'id'),
        ];

        return $rows->map(fn ($row) => [
            'type' => $row->page === 'souvenir-detail' ? 'Souvenir' : 'Collab',
            'name' => $names[$row->page][$row->item_id] ?? '(sudah dihapus)',
            'views' => $row->n,
        ]);
    }

    /** Konten yang belum lengkap atau perlu dirapikan, lengkap dengan tautan perbaikannya. */
    private function attention(): array
    {
        $real = fn ($query, string $column) => $query->where($column, 'not like', 'http%')->where($column, 'not like', '%dummy%');
        $demo = fn ($query, string $column) => $query->where(fn ($q) => $q->where($column, 'like', 'http%')->orWhere($column, 'like', '%dummy%'));
        $empty = fn ($q, string $column) => $q->where(fn ($w) => $w->whereNull($column)->orWhere($column, ''));
        $today = Carbon::today();
        $list = [];

        $add = function (string $label, $query, string $nameColumn, string $route, string $level = 'warn') use (&$list) {
            $count = (clone $query)->count();

            if ($count) {
                $list[] = [
                    'label' => $label,
                    'count' => $count,
                    'level' => $level,
                    'items' => (clone $query)->latest()->limit(3)->get()->map(fn ($item) => [
                        'name' => (string) $item->{$nameColumn},
                        'url' => route($route, $item),
                    ])->all(),
                ];
            }
        };

        $add('Show bertiket tersedia tapi tanpa link tiket (tombol Buy Ticket tidak muncul)',
            Show::whereDate('tanggal', '>=', $today)->where('tiket', true)->where(fn ($q) => $empty($q, 'link_tiket')), 'name_acara', 'admin.show.edit');
        $add('Souvenir belum punya harga atau deskripsi',
            $real(Merch::query(), 'image1')->where(fn ($q) => $q->whereNull('harga')->orWhereNull('deskripsi')), 'nama', 'admin.merch.edit');
        $add('Musik tanpa satu pun link streaming',
            $real(Musik::query(), 'cover')->where(fn ($q) => $empty($q, 'link_direct'))->where(fn ($q) => $empty($q, 'link_spotify'))->where(fn ($q) => $empty($q, 'link_itunes')), 'judul', 'admin.musik.edit');
        $add('Show yang sudah lewat masih tampil di website',
            Show::whereDate('tanggal', '<', $today), 'name_acara', 'admin.show.edit', 'info');

        $demoCount = $demo(Musik::query(), 'cover')->count() + $demo(Merch::query(), 'image1')->count() + $demo(Collab::query(), 'banner')->count();

        if ($demoCount) {
            $list[] = ['label' => 'Data contoh (bawaan seeder) masih tercampur dengan data asli', 'count' => $demoCount, 'level' => 'info', 'items' => []];
        }

        $missing = Cache::remember('dashboard.missing-images', 600, fn () => $this->missingImages());

        if ($missing) {
            $list[] = ['label' => 'Gambar yang tercatat di database tapi filenya tidak ada', 'count' => $missing, 'level' => 'warn', 'items' => []];
        }

        return $list;
    }

    private function missingImages(): int
    {
        $disk = Storage::disk('public');
        $missing = 0;
        $sources = [
            Musik::class => ['cover'], Merch::class => [...Merch::PHOTOS, 'size_chart'], Collab::class => ['banner', ...Collab::PHOTOS],
        ];

        foreach ($sources as $model => $columns) {
            foreach ($model::all($columns) as $row) {
                foreach ($columns as $column) {
                    $value = $row->$column;

                    if ($value && ! str_starts_with($value, 'http') && ! str_contains($value, 'dummy') && ! $disk->exists('img/' . $value)) {
                        $missing++;
                    }
                }
            }
        }

        return $missing;
    }

    /** @return list<array{label: string, value: string, ok: bool}> */
    private function system(): array
    {
        $upload = (int) ini_parse_quantity((string) ini_get('upload_max_filesize'));
        $size = Cache::remember('dashboard.image-size', 600, function () {
            $bytes = 0;

            foreach (Storage::disk('public')->allFiles('img') as $file) {
                $bytes += Storage::disk('public')->size($file);
            }

            return $bytes;
        });

        return [
            ['label' => 'Email (untuk "Lupa password")', 'value' => in_array(config('mail.default'), ['log', 'array'], true) ? 'Belum aktif' : 'Aktif', 'ok' => ! in_array(config('mail.default'), ['log', 'array'], true)],
            ['label' => 'Mode debug', 'value' => config('app.debug') ? 'Aktif' . (app()->isProduction() ? ' (berbahaya di server)' : '') : 'Mati', 'ok' => ! (config('app.debug') && app()->isProduction())],
            ['label' => 'Batas unggah foto', 'value' => ini_get('upload_max_filesize') . ' / ' . ini_get('post_max_size'), 'ok' => $upload >= 6 * 1024 * 1024],
            ['label' => 'Kompres gambar (GD WebP)', 'value' => function_exists('imagewebp') ? 'Tersedia' : 'Tidak ada', 'ok' => function_exists('imagewebp')],
            ['label' => 'Folder gambar', 'value' => number_format($size / 1048576, 1, ',', '.') . ' MB', 'ok' => true],
            ['label' => 'Data statistik', 'value' => number_format(Visitor::count(), 0, ',', '.') . ' kunjungan, ' . number_format(Click::count(), 0, ',', '.') . ' klik', 'ok' => true],
        ];
    }
}
