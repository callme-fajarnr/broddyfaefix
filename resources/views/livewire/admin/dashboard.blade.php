<div class="page">
    <x-admin.header title="Dashboard" :subtitle="now()->locale('id')->translatedFormat('l, j F Y')" />

    <div class="panel stats">
        <div class="stat">
            <span>Kunjungan hari ini</span>
            <b class="num">{{ number_format($visitToday, 0, ',', '.') }}</b>
            <small>Kemarin {{ number_format($visitYesterday, 0, ',', '.') }}</small>
        </div>
        <div class="stat">
            <span>Kunjungan bulan ini</span>
            <b class="num">{{ number_format($visitMonth, 0, ',', '.') }}</b>
            <small>{{ now()->locale('id')->translatedFormat('F Y') }}</small>
        </div>
        <div class="stat">
            <span>Show mendatang</span>
            <b class="num">{{ $upcomingCount }}</b>
            <small>Mulai hari ini</small>
        </div>
        <div class="stat">
            <span>Total konten</span>
            <b class="num">{{ collect($contents)->sum(3) }}</b>
            <small>Dari {{ count($contents) }} bagian</small>
        </div>
    </div>

    <div class="dash">
        <section class="panel">
            <div class="panel-head">
                <h2>Kunjungan {{ $days->count() }} hari terakhir</h2>
                <span class="muted num">{{ number_format($days->sum('total'), 0, ',', '.') }} total</span>
            </div>
            <div class="chart">
                <div class="plot">
                    @foreach ([100, 50] as $line)
                        <div class="gridline" style="bottom: {{ $line }}%"><span class="num">{{ $ceiling * $line / 100 }}</span></div>
                    @endforeach

                    @foreach ($days as $day)
                        @php($height = round($day['total'] / $ceiling * 100, 2))
                        <div class="bar" tabindex="0" style="--h: {{ $height }}%"
                            aria-label="{{ $day['date']->locale('id')->translatedFormat('j F') }}: {{ $day['total'] }} kunjungan">
                            <i style="height: {{ $height }}%"></i>
                            <span class="tip">{{ $day['date']->locale('id')->translatedFormat('j M') }} · {{ $day['total'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="axis" aria-hidden="true">
                    @foreach ($days as $day)
                        <span>{{ $day['date']->format('j') }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Konten</h2></div>
            <ul class="rows">
                @foreach ($contents as [$key, $label, $icon, $total])
                    <li>
                        <a class="grow" href="{{ route("admin.$key.index") }}" wire:navigate>
                            <i class="bi {{ $icon }} muted" aria-hidden="true"></i> {{ $label }}
                        </a>
                        <strong class="num">{{ $total }}</strong>
                        <a class="icon-btn" href="{{ route("admin.$key.create") }}" wire:navigate title="Tambah {{ $label }}" aria-label="Tambah {{ $label }}">
                            <i class="bi bi-plus-lg"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="dash">
        <section class="panel">
            <div class="panel-head">
                <h2>Show terdekat</h2>
                <a href="{{ route('admin.show.index') }}" wire:navigate>Semua show</a>
            </div>
            <ul class="rows">
                @forelse ($upcoming as $show)
                    @php($date = \Carbon\Carbon::parse($show->tanggal))
                    <li>
                        <div class="date"><b>{{ $date->format('d') }}</b><small>{{ $date->locale('id')->translatedFormat('M') }}</small></div>
                        <div class="grow item">
                            <div><strong>{{ $show->name_acara }}</strong><span>{{ $show->tempat }}</span></div>
                        </div>
                        <span class="tag">{{ $show->tiket ? 'Tiket tersedia' : 'Habis' }}</span>
                    </li>
                @empty
                    <li class="muted">Belum ada jadwal show mendatang.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Halaman terpopuler</h2><span class="muted">30 hari</span></div>
            <ul class="rows">
                @forelse ($topPages as $page)
                    <li>
                        <span class="grow">/{{ ltrim($page->url, '/') }}</span>
                        <strong class="num">{{ number_format($page->total, 0, ',', '.') }}</strong>
                    </li>
                @empty
                    <li class="muted">Belum ada data kunjungan.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
