@extends('adminlte::page')

@section('title', 'Reserva #' . $reservation->id)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Reserva #{{ $reservation->id }}</h1>
        <a href="{{ route('user.reservations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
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
                    @if(auth()->user()->isGestor())
                    <tr>
                        <th>Solicitante:</th>
                        <td>{{ $reservation->user->name ?? 'N/A' }}</td>
                    </tr>
                    @endif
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
                                        <a href="{{ route('user.equipments.show', $kitEquipment) }}" target="_blank">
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
                                        <a href="{{ route('user.equipments.show', $item->equipment) }}" target="_blank">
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
        @can('cancel', $reservation)
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">Ações</h3>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-danger w-100" data-toggle="modal" data-target="#modalCancelar">
                        <i class="fas fa-times"></i> Cancelar Reserva
                    </button>
                </div>
            </div>
        @endcan

        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">Importante</h3>
            </div>
            <div class="card-body">
                @if($reservation->isPending())
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-clock"></i> Reserva está aguardando aprovação.
                    </div>
                @elseif($reservation->isConfirmed())
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check"></i> Reserva confirmada! Retire o equipamento na data agendada.
                    </div>
                @elseif($reservation->isInUse())
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-box"></i> Equipamento em uso. Devolva no prazo combinado.
                    </div>
                @elseif($reservation->isCompleted())
                    <div class="alert alert-primary mb-0">
                        <i class="fas fa-check-circle"></i> Reserva concluída com sucesso!
                    </div>
                @elseif($reservation->isCancelled())
                    <div class="alert alert-secondary mb-0">
                        <i class="fas fa-ban"></i> Esta reserva foi cancelada.
                    </div>
                @endif
            </div>
        </div>

        @include('partials.reservation-timeline-card', ['reservation' => $reservation])
    </div>
</div>

@can('cancel', $reservation)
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
                    <i class="fas fa-arrow-left"></i> Voltar
                </button>
                <form action="{{ route('user.reservations.cancel', $reservation) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Sim<span class="d-none d-md-inline">, cancelar reserva</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endcan
@stop
