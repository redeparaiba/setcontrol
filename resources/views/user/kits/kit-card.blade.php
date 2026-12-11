@php
    $rawColor = $kit->color ?? '';
    $kitColor = preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', (string) $rawColor)
        ? $rawColor
        : '#1A56DB';
    if (strlen($kitColor) === 4) {
        $h = substr($kitColor, 1);
        $kitColor = '#'.$h[0].$h[0].$h[1].$h[1].$h[2].$h[2];
    }
    $kitHeaderBg = strlen($kitColor) === 7 ? $kitColor.'15' : '#1A56DB15';
@endphp
<div class="card h-100 sc-kit-list-card" style="border-left: 5px solid {{ $kitColor }};">
    <div class="card-header" style="background-color: {{ $kitHeaderBg }};">
        <h5 class="card-title mb-0">
            <i class="fas fa-box mr-1" style="color: {{ $kitColor }};"></i>
            {{ $kit->name }}
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-2">
            {{ Str::limit($kit->description ?? '', 100) ?: 'Sem descrição' }}
        </p>
        <p class="mb-2">
            <strong>Itens:</strong> {{ $kit->equipments->count() }} equipamentos
        </p>
        <p class="mb-2">
            <strong>Status:</strong>
            <span class="badge badge-{{ $kit->status_color }}">
                {{ $kit->status_label }}
            </span>
        </p>
        @if($kit->return_same_day)
            <small class="text-warning d-block">
                <i class="fas fa-clock"></i> Devolução no mesmo dia
            </small>
        @endif
    </div>
    <div class="card-footer">
        <a href="{{ route('user.kits.show', $kit) }}" class="btn btn-info btn-sm">
            <i class="fas fa-eye"></i> Ver Detalhes
        </a>
        @if($kit->isAvailable())
            <a href="{{ route('user.reservations.create', ['type' => 'kit', 'item' => $kit->id]) }}"
               class="btn btn-success btn-sm">
                <i class="fas fa-calendar-plus"></i> Reservar
            </a>
        @endif
    </div>
</div>
