<div class="show-section page-fill">

    <div class="show-header page-head">
        <h2 class="section-title-merch text-center mb-5"
            style="font-family: 'Jake Bitch Dude', sans-serif; font-size:20px">Show</h2>

        {{-- <p class="show-subtitle">
            Upcoming performances & live events
        </p> --}}
    </div>

    <div class="show-list">

        @forelse ($shows as $show)

            <div class="show-card">

                {{-- Tanggal --}}
                <div class="show-date">
                    <span class="month">
                        {{ \Carbon\Carbon::parse($show->tanggal)->format('M') }}
                    </span>

                    <span class="day">
                        {{ \Carbon\Carbon::parse($show->tanggal)->format('d') }}
                    </span>

                    <span class="year">
                        {{ \Carbon\Carbon::parse($show->tanggal)->format('Y') }}
                    </span>
                </div>

                {{-- Detail --}}
                <div class="show-content">

                    <h3 class="event-name">
                        {{ $show->name_acara }}
                    </h3>

                    <div class="show-meta">

                        <span>
                            <i class="bi bi-geo-alt"></i>
                            {{ $show->tempat }}
                        </span>

                        @if ($show->deskripsi)
                            <span>
                                <i class="bi bi-info-circle"></i>
                                {{ $show->deskripsi }}
                            </span>
                        @endif

                    </div>

                </div>

                {{-- Status --}}
                <div class="show-action">

                    @if ($show->tiket)
                        <span class="status available">
                            AVAILABLE
                        </span>

                        @if ($show->link_tiket)
                            <a href="{{ \App\Support\Outbound::url('tiket', $show) }}" target="_blank" rel="noopener nofollow" class="ticket-btn">

                                BUY TICKET

                            </a>
                        @endif
                    @else
                        <span class="status sold">
                            SOLD OUT
                        </span>
                    @endif

                </div>

            </div>

        @empty

            <div class="empty-show">

                <i class="bi bi-calendar-x"></i>

                <h4>Belum Ada Jadwal Show</h4>

                <p>
                    Jadwal penampilan akan diumumkan segera.
                </p>

            </div>

        @endforelse

    </div>

    {{ $shows->links('vendor.pagination.public') }}

</div>
