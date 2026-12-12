@php
    $nf = fn ($n) => number_format($n, 0, ',', '.');
    $sourceName = ['direct' => 'Langsung', 'google' => 'Google', 'pencarian' => 'Mesin pencari lain', 'instagram' => 'Instagram', 'facebook' => 'Facebook',
        'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'spotify' => 'Spotify', 'x' => 'X / Twitter', 'whatsapp' => 'WhatsApp', 'linktree' => 'Linktree', 'lainnya' => 'Situs lain'];
    $deviceName = ['desktop' => 'Laptop / PC', 'mobile' => 'HP', 'tablet' => 'Tablet'];
    $verb = \App\Models\ActivityLog::ACTIONS;
@endphp

<div class="page">
    <x-admin.header title="Dashboard" :subtitle="now()->locale('id')->translatedFormat('l, j F Y')">
        <div class="range" role="group" aria-label="Rentang waktu">
            @foreach (\App\Livewire\Admin\Dashboard::RANGES as $days_)
                <button type="button" wire:click="setRange({{ $days_ }})" aria-pressed="{{ $range === $days_ ? 'true' : 'false' }}">{{ $days_ }} hari</button>
            @endforeach
        </div>
        <div class="menu" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
            <button type="button" class="btn btn-primary" @click="open = !open" :aria-expanded="open">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah
            </button>
            <div class="menu-list" x-show="open" x-cloak>
                @foreach ([['musik', 'Musik'], ['film', 'Film'], ['merch', 'Souvenir'], ['collab', 'Collab'], ['show', 'Show']] as [$key, $label])
                    <a href="{{ route("admin.$key.create") }}" wire:navigate>{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </x-admin.header>

    @if (! $trackedSince)
        <div class="notice" role="status">Pencatatan statistik baru dimulai. Angka akan muncul begitu ada pengunjung yang membuka website.</div>
    @endif

    <div class="panel stats">
        <div class="stat">
            <span>Pengunjung hari ini</span>
            <b class="num">{{ $nf($uniqueToday) }}</b>
            <small>Kemarin {{ $nf($uniqueYesterday) }}</small>
        </div>
        <div class="stat">
            <span>Pengunjung {{ $range }} hari</span>
            <b class="num">{{ $nf($uniqueNow) }}</b>
            <x-admin.trend :t="$uniqueTrend" />
        </div>
        <div class="stat">
            <span>Halaman dibuka {{ $range }} hari</span>
            <b class="num">{{ $nf($viewsNow) }}</b>
            <x-admin.trend :t="$viewsTrend" />
        </div>
        <div class="stat">
            <span>Klik ke luar {{ $range }} hari</span>
            <b class="num">{{ $nf($clicksNow) }}</b>
            <x-admin.trend :t="$clicksTrend" />
        </div>
    </div>

    <div class="dash">
        <section class="panel">
            <div class="panel-head">
                <h2>Pengunjung per hari</h2>
                <span class="muted">Orang berbeda yang membuka website</span>
            </div>
            <div class="chart">
                <div class="plot">
                    @foreach ([100, 50] as $line)
                        <div class="gridline" style="bottom: {{ $line }}%"><span class="num">{{ $ceiling * $line / 100 }}</span></div>
                    @endforeach

                    @foreach ($days as $day)
                        @php($height = round($day['uniques'] / $ceiling * 100, 2))
                        <div class="bar" tabindex="0" style="--h: {{ $height }}%"
                            aria-label="{{ $day['date']->locale('id')->translatedFormat('j F') }}: {{ $day['uniques'] }} pengunjung, {{ $day['views'] }} halaman dibuka">
                            <i style="height: {{ $height }}%"></i>
                            <span class="tip">{{ $day['date']->locale('id')->translatedFormat('j M') }} · {{ $day['uniques'] }} pengunjung · {{ $day['views'] }} halaman</span>
                        </div>
                    @endforeach
                </div>
                <div class="axis" aria-hidden="true">
                    @foreach ($days as $i => $day)
                        <span>{{ $i % $labelEvery === 0 || $i === $days->count() - 1 ? $day['date']->locale('id')->translatedFormat($day['date']->day === 1 || $i === 0 ? 'j M' : 'j') : '' }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="stack">
            <section class="panel">
                <div class="panel-head"><h2>Dari mana pengunjung datang</h2></div>
                <ul class="rows share-rows">
                    @forelse ($sources as $source)
                        <li>
                            <span class="grow">{{ $sourceName[$source->source] ?? ucfirst($source->source) }}</span>
                            <span class="share" aria-hidden="true"><i style="width: {{ round($source->n / $sourceTotal * 100) }}%"></i></span>
                            <strong class="num">{{ round($source->n / $sourceTotal * 100) }}%</strong>
                        </li>
                    @empty
                        <li class="muted">Belum ada data.</li>
                    @endforelse
                </ul>
                <div class="panel-note">Tips: pasang <code>?utm_source=instagram</code> di akhir link bio agar tercatat dengan jelas.</div>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>Perangkat</h2></div>
                <ul class="rows share-rows">
                    @forelse ($devices as $device)
                        <li>
                            <span class="grow">{{ $deviceName[$device->device] ?? $device->device }}</span>
                            <span class="share" aria-hidden="true"><i style="width: {{ round($device->n / $deviceTotal * 100) }}%"></i></span>
                            <strong class="num">{{ round($device->n / $deviceTotal * 100) }}%</strong>
                        </li>
                    @empty
                        <li class="muted">Belum ada data.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    <div class="dash even">
        <section class="panel">
            <div class="panel-head"><h2>Halaman paling sering dibuka</h2><span class="muted">{{ $range }} hari</span></div>
            <ul class="rows share-rows">
                @foreach ($pages as $page)
                    <li>
                        <span class="grow">{{ $page['label'] }}</span>
                        <span class="share" aria-hidden="true"><i style="width: {{ round($page['views'] / $pageMax * 100) }}%"></i></span>
                        <strong class="num">{{ $nf($page['views']) }}</strong>
                    </li>
                @endforeach
            </ul>
            @if ($topItems->isNotEmpty())
                <div class="panel-head sub"><h2>Produk dan kolaborasi terpopuler</h2></div>
                <ul class="rows">
                    @foreach ($topItems as $item)
                        <li><span class="tag">{{ $item['type'] }}</span><span class="grow">{{ $item['name'] }}</span><strong class="num">{{ $nf($item['views']) }}</strong></li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Klik ke luar website</h2><span class="muted">{{ $range }} hari</span></div>
            @if ($clickKinds->isNotEmpty())
                <div class="chips">
                    @foreach ($clickKinds as $kind)
                        <span class="chip"><b class="num">{{ $nf($kind->n) }}</b> {{ \App\Support\Outbound::label($kind->kind) }}</span>
                    @endforeach
                </div>
            @endif
            <ul class="rows">
                @forelse ($topClicks as $click)
                    <li>
                        <span class="tag">{{ \App\Support\Outbound::label($click->kind) }}</span>
                        <span class="grow">{{ $click->label ?: 'Halaman Info' }}</span>
                        <strong class="num">{{ $nf($click->n) }}</strong>
                    </li>
                @empty
                    <li class="muted">Belum ada klik. Tombol Beli di Shopee, Spotify, iTunes, Direct, dan Buy Ticket dicatat otomatis.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="dash even">
        <section class="panel">
            <div class="panel-head">
                <h2>Perlu perhatian</h2>
                <span class="muted">{{ count($attention) ?: 'Semua rapi' }}</span>
            </div>
            <ul class="rows attention">
                @forelse ($attention as $issue)
                    <li class="{{ $issue['level'] }}">
                        <i class="bi {{ $issue['level'] === 'warn' ? 'bi-exclamation-triangle' : 'bi-info-circle' }}" aria-hidden="true"></i>
                        <div class="grow">
                            <strong>{{ $nf($issue['count']) }}</strong> {{ $issue['label'] }}
                            @if ($issue['items'])
                                <div class="fixes">
                                    @foreach ($issue['items'] as $item)
                                        <a href="{{ $item['url'] }}" wire:navigate>{{ \Illuminate\Support\Str::limit($item['name'], 28) }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="muted"><i class="bi bi-check-circle" aria-hidden="true"></i> Tidak ada konten yang perlu dilengkapi.</li>
                @endforelse
            </ul>
        </section>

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
                        <div class="grow item"><div><strong>{{ $show->name_acara }}</strong><span>{{ $show->tempat }}</span></div></div>
                        <span class="tag">{{ $show->tiket ? 'Tiket tersedia' : 'Tiket habis' }}</span>
                    </li>
                @empty
                    <li class="muted">Belum ada jadwal show mendatang.</li>
                @endforelse
            </ul>
            @if ($upcomingCount > $upcoming->count())
                <div class="panel-note">+ {{ $upcomingCount - $upcoming->count() }} show lain setelah ini</div>
            @endif
        </section>
    </div>

    @if ($isSuper)
        <div class="dash even">
            <section class="panel">
                <div class="panel-head">
                    <h2>Aktivitas admin</h2>
                    <a href="{{ route('admin.aktivitas') }}" wire:navigate>Lihat semua</a>
                </div>
                @if ($failedLogins)
                    <div class="panel-note warn"><i class="bi bi-shield-exclamation" aria-hidden="true"></i> {{ $failedLogins }} percobaan masuk yang gagal dalam 7 hari terakhir.</div>
                @endif
                <ul class="rows">
                    @forelse ($activity as $log)
                        <li>
                            <span class="grow">
                                @if ($log->action === 'login_failed')
                                    Percobaan masuk gagal untuk <strong>{{ $log->label }}</strong>
                                @else
                                    <strong>{{ $log->user_name ?? 'Seseorang' }}</strong> {{ $verb[$log->action] ?? $log->action }} {{ $log->subject }}
                                    @if ($log->label) <em>{{ \Illuminate\Support\Str::limit($log->label, 30) }}</em> @endif
                                @endif
                            </span>
                            <small class="muted nowrap">{{ $log->created_at->locale('id')->diffForHumans() }}</small>
                        </li>
                    @empty
                        <li class="muted">Belum ada aktivitas tercatat.</li>
                    @endforelse
                </ul>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>Status sistem</h2></div>
                <ul class="rows">
                    @foreach ($system as $check)
                        <li>
                            <i class="bi {{ $check['ok'] ? 'bi-check-circle' : 'bi-exclamation-triangle' }} {{ $check['ok'] ? 'ok' : 'bad' }}" aria-hidden="true"></i>
                            <span class="grow">{{ $check['label'] }}</span>
                            <span class="{{ $check['ok'] ? 'muted' : 'bad' }}">{{ $check['value'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    @endif
</div>
