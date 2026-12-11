@extends('adminlte::page')

@section('title', 'Reservas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Reservas</h1>
        <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Reserva
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form action="" method="GET" class="row sc-card-header-filters">
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control" 
                       placeholder="Buscar por código, usuário ou setor..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="status" class="form-control">
                    <option value="">Todos os status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                    <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>Em Uso</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Concluída</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <button type="submit" class="btn btn-info w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
            <div class="col-12 col-md-3 text-md-right">
                <span class="text-muted">{{ $reservations->total() }} reserva(s)</span>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped table-hover table-rows-navigate">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="d-none d-lg-table-cell">Usuário</th>
                    <th class="d-none d-lg-table-cell">Setor</th>
                    <th class="d-none d-lg-table-cell">Período</th>
                    <th class="text-center">Status</th>
                    <th class="text-right d-none d-lg-table-cell">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                <tr data-url="{{ route('admin.reservations.show', $reservation) }}">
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
                    <td class="d-none d-lg-table-cell">{{ $reservation->user->first_name ?? 'N/A' }}</td>
                    <td class="d-none d-lg-table-cell">{{ $reservation->department }}</td>
                    <td class="d-none d-lg-table-cell">
                        {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}
                    </td>
                    <td class="text-center">
                        <span class="badge badge-{{ $reservation->status_color }}">
                            {{ $reservation->status_label }}
                        </span>
                    </td>
                    <td class="text-right align-middle d-none d-lg-table-cell">
                        <div class="d-flex flex-wrap justify-content-end align-items-center">
                            @if($reservation->isPending())
                            <button type="button" class="btn btn-sm btn-success mr-1 mb-1" title="Confirmar"
                                    data-toggle="modal" data-target="#confirmModal"
                                    data-action="{{ route('admin.reservations.confirm', $reservation) }}"
                                    data-user="{{ $reservation->user->name ?? 'N/A' }}"
                                    data-purpose="{{ $reservation->purpose ?? 'N/A' }}">
                                <i class="fas fa-check"></i>
                            </button>
                            @endif

                            @if($reservation->isConfirmed())
                            <button type="button" class="btn btn-sm btn-primary mr-1 mb-1" title="Registrar Retirada"
                                    data-toggle="modal" data-target="#checkoutModal"
                                    data-action="{{ route('admin.reservations.checkout', $reservation) }}"
                                    data-user="{{ $reservation->user->name ?? 'N/A' }}"
                                    data-purpose="{{ $reservation->purpose ?? 'N/A' }}"
                                    data-period="{{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                            @endif

                            @if($reservation->isInUse())
                            <button type="button" class="btn btn-sm btn-info mr-1 mb-1" title="Registrar Devolução"
                                    data-toggle="modal" data-target="#checkinModal"
                                    data-action="{{ route('admin.reservations.checkin', $reservation) }}"
                                    data-user="{{ $reservation->user->name ?? 'N/A' }}"
                                    data-purpose="{{ $reservation->purpose ?? 'N/A' }}"
                                    data-period="{{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}">
                                <i class="fas fa-sign-in-alt"></i>
                            </button>
                            @endif

                            @if($reservation->canBeCancelled())
                            <button type="button" class="btn btn-sm btn-danger mr-1 mb-1" title="Cancelar"
                                    data-toggle="modal" data-target="#cancelModal"
                                    data-action="{{ route('admin.reservations.cancel', $reservation) }}"
                                    data-user="{{ $reservation->user->name ?? 'N/A' }}"
                                    data-purpose="{{ $reservation->purpose ?? 'N/A' }}">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif

                        </div>          
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Nenhuma reserva encontrada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    @if($reservations->hasPages())
    <div class="card-footer">
        {{ $reservations->links() }}
    </div>
    @endif
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title" id="confirmModalLabel">
                    <i class="fas fa-check-circle mr-1"></i> Confirmar Reserva
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>confirmar</strong> esta reserva?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> <span id="confirmUser"></span></li>
                    <li><strong>Finalidade:</strong> <span id="confirmPurpose"></span></li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="confirmForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Sim, Confirmar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title" id="cancelModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Cancelar Reserva
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>cancelar</strong> esta reserva?<br>Esta ação não pode ser desfeita.</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> <span id="cancelUser"></span></li>
                    <li><strong>Finalidade:</strong> <span id="cancelPurpose"></span></li>
                </ul>
                <br>
                <p class="text-danger"><strong>*</strong> Um email será enviado para o usuário informando o cancelamento.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="cancelForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Sim, Cancelar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="checkoutModalLabel">
                    <i class="fas fa-sign-out-alt mr-1"></i> Registrar Retirada
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>registrar a retirada</strong> de todos os itens desta reserva?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> <span id="checkoutUser"></span></li>
                    <li><strong>Finalidade:</strong> <span id="checkoutPurpose"></span></li>
                    <li><strong>Período:</strong> <span id="checkoutPeriod"></span></li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="checkoutForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i> Sim, Registrar Retirada
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="checkinModal" tabindex="-1" aria-labelledby="checkinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="checkinModalLabel">
                    <i class="fas fa-sign-in-alt mr-1"></i> Registrar Devolução
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>registrar a devolução</strong> de todos os itens desta reserva?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> <span id="checkinUser"></span></li>
                    <li><strong>Finalidade:</strong> <span id="checkinPurpose"></span></li>
                    <li><strong>Período:</strong> <span id="checkinPeriod"></span></li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="checkinForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-sign-in-alt"></i> Sim, Registrar Devolução
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$('#confirmModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#confirmForm').attr('action', btn.data('action'));
    $('#confirmUser').text(btn.data('user'));
    $('#confirmPurpose').text(btn.data('purpose'));
});

$('#cancelModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#cancelForm').attr('action', btn.data('action'));
    $('#cancelUser').text(btn.data('user'));
    $('#cancelPurpose').text(btn.data('purpose'));
});

$('#checkoutModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#checkoutForm').attr('action', btn.data('action'));
    $('#checkoutUser').text(btn.data('user'));
    $('#checkoutPurpose').text(btn.data('purpose'));
    $('#checkoutPeriod').text(btn.data('period'));
});

$('#checkinModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#checkinForm').attr('action', btn.data('action'));
    $('#checkinUser').text(btn.data('user'));
    $('#checkinPurpose').text(btn.data('purpose'));
    $('#checkinPeriod').text(btn.data('period'));
});

(function () {
    var $form = $('form.sc-card-header-filters');

    $form.on('submit', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        $form.find('input[name], select[name]').each(function () {
            var val = $.trim($(this).val());
            if (val !== '') {
                params.append(this.name, val);
            }
        });
        var qs = params.toString();
        window.location.href = window.location.pathname + (qs ? '?' + qs : '');
    });

    $form.find('select').on('change', function () {
        $form.submit();
    });
}());
</script>
@stop
