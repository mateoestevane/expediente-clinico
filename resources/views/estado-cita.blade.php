@php
    [$etiqueta, $color] = match ($estado) {
        'programada' => ['Programada', 'bg-primary-subtle text-primary-emphasis'],
        'en_atencion' => ['En atención', 'bg-warning-subtle text-warning-emphasis'],
        'finalizada' => ['Finalizada', 'bg-success-subtle text-success-emphasis'],
        'cancelada' => ['Cancelada', 'bg-danger-subtle text-danger-emphasis'],
        'no_asistio' => ['No asistió', 'bg-secondary-subtle text-secondary-emphasis'],
        default => [ucfirst(str_replace('_', ' ', $estado)), 'bg-secondary-subtle text-secondary-emphasis'],
    };
@endphp
<span class="badge rounded-pill {{ $color }}">{{ $etiqueta }}</span>
