@extends('adminlte::page')

@section('title', 'Reservas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Reservas</h1>
        <a href="{{ route('user.reservations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Reserva
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ !request('status') ? 'active' : '' }}" 
                   href="{{ route('user.reservations.index') }}">
                    Todas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}" 
                   href="{{ route('user.reservations.index', ['status' => 'pending']) }}">
                    Pendentes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'confirmed' ? 'active' : '' }}" 
                   href="{{ route('user.reservations.index', ['status' => 'confirmed']) }}">
                    Confirmadas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'in_use' ? 'active' : '' }}" 
                   href="{{ route('user.reservations.index', ['status' => 'in_use']) }}">
                    Em Uso
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'completed' ? 'active' : '' }}" 
                   href="{{ route('user.reservations.index', ['status' => 'completed']) }}">
                    Concluídas
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-0">
        @if($reservations->count() > 0)
        <div class="table-responsive">
        <table class="table table-striped table-rows-navigate">
            <thead>
                <tr>
                    <th class="d-none d-lg-table-cell">ID</th>
                    @if(auth()->user()->isGestor())
                    <th>Solicitante</th>
                    @endif
                    <th>Item</th>
                    <th class="d-none d-lg-table-cell">Período</th>
                    <th class="d-none d-lg-table-cell">Setor</th>
                    <th>Status</th>
                    <th class="d-none d-lg-table-cell text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $reservation)
                <tr data-url="{{ route('user.reservations.show', $reservation) }}">
                    <td class="d-none d-lg-table-cell">{{ $reservation->id }}</td>
                    @if(auth()->user()->isGestor())
                    <td>{{ $reservation->user->name ?? 'N/A' }}</td>
                    @endif
                    <td>
                        @if($reservation->reservable)
                            <strong>{{ $reservation->reservable->name }}</strong>
                            <br>
                            <small class="text-muted">
                                @php
                                    $count = $reservation->isKitReservation() 
                                        ? $reservation->reservable->equipments?->count() ?? 0
                                        : $reservation->items()->count() ?? 0;
                                @endphp
                                {{ $reservation->reservableTypeLabel() }} - {{ $count }} {{ $count > 1 ? 'itens' : 'item' }}
                            </small>
                        @else
                            <span class="text-muted">Item removido</span>
                        @endif
                    </td>
                    <td class="d-none d-lg-table-cell">
                        {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $reservation->department }}</td>
                    <td>
                        <span class="badge badge-{{ $reservation->status_color }}">
                            {{ $reservation->status_label }}
                        </span>
                    </td>
                    <td class="d-none d-lg-table-cell text-right">
                        @can('cancel', $reservation)
                        <button type="button" class="btn btn-sm btn-danger btn-cancel-reservation"
                                data-toggle="modal" data-target="#modalCancelar"
                                data-cancel-url="{{ route('user.reservations.cancel', $reservation) }}">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        @endcan
                        <a href="{{ route('user.reservations.show', $reservation) }}" 
                           class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        
        <div class="p-3">
            {{ $reservations->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-calendar-times fa-4x mb-3"></i>
            <p>{{ auth()->user()->isGestor() ? 'Nenhuma reserva encontrada' : 'Você não possui reservas' }}{{ request('status') ? ' com este status' : '' }}.</p>
            <a href="{{ route('user.reservations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Fazer uma Reserva
            </a>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="modalCancelar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">
                    <i class="fas fa-exclamation-triangle"></i> Confirmar Cancelamento
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>cancelar</strong> esta reserva?</p>
                <p class="text-muted">Esta ação não poderá ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-arrow-left"></i> Não
                </button>
                <form id="formCancelar" method="POST" action="#" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Sim, cancelar reserva
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$('#modalCancelar').on('show.bs.modal', function (e) {
    var trigger = e.relatedTarget;
    if (!trigger || !trigger.classList.contains('btn-cancel-reservation')) {
        return;
    }
    var url = trigger.getAttribute('data-cancel-url');
    if (url) {
        document.getElementById('formCancelar').action = url;
    }
});
</script>
@stop
