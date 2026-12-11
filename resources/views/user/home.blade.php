@extends('adminlte::page')

@section('title', 'Home')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Bem-vindo, {{ auth()->user()->first_name ?? auth()->user()->name }}!</h1>
        </div>
        <a href="{{ route('user.reservations.create') }}" class="btn btn-primary d-none d-md-inline-flex">
            <i class="fas fa-plus mr-2 mt-1"></i> Nova Reserva
        </a>
    </div>
@stop

@section('content')
<div class="row">
    {{-- Minhas Reservas Ativas --}}
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-check mr-1"></i>
                    Minhas Reservas Ativas
                </h3>
            </div>
            <div class="card-body p-0">
                @if($myReservations->count() > 0)
                    <div class="table-responsive">
                    <table class="table table-striped table-hover table-rows-navigate">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="d-none d-lg-table-cell">Período</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myReservations as $reservation)
                            <tr data-href="{{ route('user.reservations.show', $reservation) }}">
                                <td>
                                    @if($reservation->reservable)
                                        <strong>{{ $reservation->reservable->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                        @php $count = $reservation->items()->count(); @endphp
                                        {{ $reservation->reservableTypeLabel() }} - {{ $count }} {{ $count > 1 ? 'itens' : 'item' }}
                                        </small>
                                    @else
                                        <span class="text-muted">Item removido</span>
                                    @endif
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    {{ $reservation->start_date->format('d/m/Y H:i') }}
                                    - {{ $reservation->end_date->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <span class="badge badge-{{ $reservation->status_color }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="p-5 text-center">
                        <div style="width:64px; height:64px; border-radius:50%; background:var(--sc-blue-50); display:inline-flex; align-items:center; justify-content:center; margin-bottom:16px;">
                            <i class="fas fa-calendar-times fa-lg" style="color:var(--sc-blue-400);"></i>
                        </div>
                        <p class="text-muted mb-3">Você não possui reservas ativas no momento.</p>
                        <a href="{{ route('user.reservations.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i> Fazer uma Reserva
                        </a>
                    </div>
                @endif
            </div>
            @if($myReservations->count() > 0)
            <div class="card-footer">
                <a href="{{ route('user.reservations.index') }}">Ver todas as reservas</a>
            </div>
            @endif
        </div>
    </div>

    {{-- Ações Rápidas --}}
    <div class="col-lg-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bolt mr-1"></i>
                    Ações Rápidas
                </h3>
            </div>
            <div class="card-body p-3">
                <a href="{{ route('user.kits.index') }}" class="btn btn-block btn-outline-primary mb-2">
                    <i class="fas fa-box mr-2"></i> Ver Kits Disponíveis
                    <i class="fas fa-chevron-right ml-auto" style="font-size:11px; opacity:0.5;"></i>
                </a>
                <a href="{{ route('user.equipments.index') }}" class="btn btn-block btn-outline-info mb-2">
                    <i class="fas fa-video mr-2"></i> Ver Equipamentos
                    <i class="fas fa-chevron-right ml-auto" style="font-size:11px; opacity:0.5;"></i>
                </a>
                <a href="{{ route('user.reservations.create') }}" class="btn btn-block btn-outline-success mb-2">
                    <i class="fas fa-calendar-plus mr-2"></i> Nova Reserva
                    <i class="fas fa-chevron-right ml-auto" style="font-size:11px; opacity:0.5;"></i>
                </a>
                <a href="{{ route('user.issue-reports.create') }}" class="btn btn-block btn-outline-warning mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Relatar Problema
                    <i class="fas fa-chevron-right ml-auto" style="font-size:11px; opacity:0.5;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Kits Disponíveis --}}
    <div class="col-lg-6">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-box mr-1"></i>
                    Kits Disponíveis
                </h3>
            </div>
            <div class="card-body">
                @if($availableKits->count() > 0)
                    <div class="row">
                        @foreach($availableKits as $kit)
                        <div class="col-12 mb-3">
                            @include('user.kits.kit-card', ['kit' => $kit])
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">Nenhum kit disponível no momento.</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('user.kits.index') }}">Ver todos os kits</a>
            </div>
        </div>
    </div>

    {{-- Equipamentos Disponíveis --}}
    <div class="col-lg-6">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-video mr-1"></i>
                    Equipamentos Disponíveis
                </h3>
            </div>
            <div class="card-body">
                @if($availableEquipments->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($availableEquipments as $equipment)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('user.equipments.show', $equipment) }}"
                                   class="text-reset text-decoration-none">
                                    <strong>{{ $equipment->name }}</strong>
                                </a>
                                @if($equipment->category)
                                    <br><small class="text-muted">{{ $equipment->category->name }}</small>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('user.reservations.create', ['type' => 'equipment', 'item' => $equipment->id]) }}" 
                                   class="btn btn-sm btn-success">
                                    <i class="fas fa-calendar-plus"></i> Reservar
                                </a>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted text-center">Nenhum equipamento disponível no momento.</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('user.equipments.index') }}">Ver todos os equipamentos</a>
            </div>
        </div>
    </div>
</div>
@stop
