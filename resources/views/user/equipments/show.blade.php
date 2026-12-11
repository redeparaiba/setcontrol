@extends('adminlte::page')

@section('title', $equipment->name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>{{ $equipment->name }}</h1>
        <a href="{{ route('user.equipments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Informações do Equipamento</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-4 text-center text-md-left">
                        @if($equipment->photo)
                            <img src="{{ Storage::url($equipment->photo) }}" 
                                 alt="{{ $equipment->name }}" 
                                 class="img-fluid rounded mb-3 d-block mx-auto mx-md-0">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center rounded mb-3 w-100" 
                                 style="height: 200px;">
                                <i class="fas fa-camera fa-4x text-white"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-12 col-md-8">
                        <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                            <tr>
                                <th>Código:</th>
                                <td>{{ $equipment->id }}</td>
                            </tr>
                            <tr>
                                <th>Categoria:</th>
                                <td>{{ $equipment->category?->name ?? 'Sem categoria' }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge badge-{{ $equipment->status_color }} badge-lg">
                                        {{ $equipment->status_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Marca:</th>
                                <td>{{ $equipment->brand ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Modelo:</th>
                                <td>{{ $equipment->model ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Quantidade:</th>
                                <td>{{ $equipment->quantity }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($equipment->description)
                    <hr>
                    <h5>Descrição</h5>
                    <p>{{ $equipment->description }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4 mt-3 mt-md-0">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">Ações</h3>
            </div>
            <div class="card-body">
                @if($equipment->isAvailable())
                    <a href="{{ route('user.reservations.create', ['type' => 'equipment', 'item' => $equipment->id]) }}" 
                       class="btn btn-success w-100 mb-2">
                        <i class="fas fa-calendar-plus"></i> Fazer Reserva
                    </a>
                @else
                    <button class="btn btn-secondary w-100 mb-2" disabled>
                        <i class="fas fa-ban"></i> Indisponível para Reserva
                    </button>
                @endif
                
                <a href="{{ route('user.issue-reports.create', ['type' => 'equipment', 'item' => $equipment->id]) }}" 
                   class="btn btn-warning w-100">
                    <i class="fas fa-exclamation-triangle"></i> Reportar Problema
                </a>
            </div>
        </div>
        
        @if($equipment->notes)
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">Observações</h3>
                </div>
                <div class="card-body">
                    {{ $equipment->notes }}
                </div>
            </div>
        @endif
    </div>
</div>
@stop
