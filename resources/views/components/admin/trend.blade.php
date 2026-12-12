@props(['t', 'label' => 'dari periode sebelumnya'])

{{-- naik/turun ditandai panah dan teks, tidak hanya warna --}}
@if ($t['dir'] === 'new')
    <small class="trend up"><i class="bi bi-arrow-up-short" aria-hidden="true"></i> Baru ada data</small>
@elseif ($t['dir'] === 'flat')
    <small class="trend">Sama {{ $label }}</small>
@else
    <small class="trend {{ $t['dir'] }}">
        <i class="bi bi-arrow-{{ $t['dir'] }}-short" aria-hidden="true"></i>
        {{ $t['dir'] === 'up' ? 'Naik' : 'Turun' }} {{ $t['pct'] }}% {{ $label }}
    </small>
@endif
