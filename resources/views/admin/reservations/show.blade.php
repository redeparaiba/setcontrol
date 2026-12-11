@extends('adminlte::page')

@section('title', 'Reserva #' . $reservation->id)

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">Reserva #{{ $reservation->id }}</h1>
        <div class="d-flex justify-content-between align-items-center sc-content-header-actions">
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn btn-primary flex-shrink-0">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Detalhes da Reserva</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge badge-{{ $reservation->status_color }} badge-lg">
                                {{ $reservation->status_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tipo:</th>
                        <td>
                            @if($reservation->isKitReservation())
                                <span class="badge badge-info">Kit</span>
                            @else
                                <span class="badge badge-secondary">Equipamento</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Usuário:</th>
                        <td>
                            <a href="{{ route('admin.users.show', $reservation->user) }}">
                                {{ $reservation->user->name }}
                            </a>
                        </td>
                    </tr>                    
                    <tr>
                        <th>Período:</th>
                        <td>
                            <i class="fas fa-calendar"></i>
                            {{ $reservation->start_date->format('d/m/Y H:i') }}
                            até
                            {{ $reservation->end_date->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    @if($reservation->department)
                        <tr>
                            <th>Setor:</th>
                            <td>{{ $reservation->department }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>Finalidade:</th>
                        <td>{{ $reservation->purpose ?? '-' }}</td>
                    </tr>
                    @if($reservation->notes)
                        <tr>
                            <th>Observações:</th>
                            <td>{{ $reservation->notes }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Card: Itens Reservados --}}
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list mr-1"></i> Itens Reservados
                </h3>
            </div>
            <div class="card-body p-0">
                @if($reservation->isKitReservation())
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <i class="fas fa-box text-info mr-1"></i>
                                    {{ $reservation->reservable?->name ?? 'Kit' }}
                                </th>
                                <th class="text-center" style="width:100px">Qtd.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservation->reservable?->equipments ?? [] as $kitEquipment)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.equipments.show', $kitEquipment) }}" target="_blank">
                                            <i class="fas fa-camera text-secondary mr-1"></i>
                                            {{ $kitEquipment->name }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $kitEquipment->pivot->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Kit sem itens cadastrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Equipamento</th>
                                <th class="text-center" style="width:100px">Qtd.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservation->items as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.equipments.show', $item->equipment) }}" target="_blank">
                                            <i class="fas fa-camera text-secondary mr-1"></i>
                                            {{ $item->equipment?->name ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Nenhum item registrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">Ações</h3>
            </div>
            <div class="card-body">
                 @if($reservation->isPending())
                    <button type="button" class="btn btn-success w-100 mb-2" data-toggle="modal" data-target="#confirmModal">
                        <i class="fas fa-check"></i> Confirmar Reserva
                    </button>
                    <button type="button" class="btn btn-danger w-100 mb-2" data-toggle="modal" data-target="#cancelModal">
                        <i class="fas fa-times"></i> Cancelar Reserva
                    </button>
                @endif
                
                @if($reservation->isConfirmed())
                    <button type="button" class="btn btn-primary w-100 mb-2" data-toggle="modal" data-target="#checkoutModal">
                        <i class="fas fa-sign-out-alt"></i> Registrar Retirada
                    </button>
                    <button type="button" class="btn btn-danger w-100 mb-2" data-toggle="modal" data-target="#cancelModal">
                        <i class="fas fa-times"></i> Cancelar Reserva
                    </button>
                @endif
                
                @if($reservation->isInUse())
                    <button type="button" class="btn btn-info w-100 mb-2" data-toggle="modal" data-target="#checkinModal">
                        <i class="fas fa-sign-in-alt"></i> Registrar Devolução
                    </button>
                @endif
                
                @if($reservation->isPending() || $reservation->isConfirmed() || $reservation->isInUse())
                <hr>
                @endif
            </div>
        </div>

        @include('partials.reservation-timeline-card', ['reservation' => $reservation])
    </div>
</div>

 @if($reservation->isPending())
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
                    <li><strong>Usuário:</strong> {{ $reservation->user->name }}</li>
                    <li><strong>Finalidade:</strong> {{ $reservation->purpose }}</li>
                    <li><strong>Período:</strong> {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}</li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.reservations.confirm', $reservation) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Sim<span class="d-none d-md-inline">, confirmar reserva</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if($reservation->canBeCancelled())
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
                <p>Tem certeza que deseja <strong>cancelar</strong> esta reserva?<br>Esta ação não poderá ser desfeita.</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> {{ $reservation->user->name }}</li>
                    <li><strong>Finalidade:</strong> {{ $reservation->purpose }}</li>
                    <li><strong>Período:</strong> {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}</li>
                </ul>
                <br>
                <p class="text-danger"><strong>*</strong> Um email será enviado para o usuário informando o cancelamento.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.reservations.cancel', $reservation) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Sim<span class="d-none d-md-inline">, cancelar reserva</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if($reservation->isConfirmed())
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
                    <li><strong>Usuário:</strong> {{ $reservation->user->name }}</li>
                    <li><strong>Finalidade:</strong> {{ $reservation->purpose }}</li>
                    <li><strong>Período:</strong> {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}</li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.reservations.checkout', $reservation) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i> Sim, Registrar Retirada
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if($reservation->isInUse())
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
                <p>Tem certeza que deseja <strong>registrar a devolução</strong> desta reserva?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Usuário:</strong> {{ $reservation->user->name }}</li>
                    <li><strong>Finalidade:</strong> {{ $reservation->purpose }}</li>
                    <li><strong>Período:</strong> {{ $reservation->start_date->format('d/m/Y H:i') }} até {{ $reservation->end_date->format('d/m/Y H:i') }}</li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.reservations.checkin', $reservation) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-sign-in-alt"></i> Sim, Registrar Devolução
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@stop
