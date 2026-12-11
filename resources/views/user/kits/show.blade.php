@extends('adminlte::page')

@section('title', $kit->name)

@section('content_header')
    <h1>{{ $kit->name }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        {{-- Informações do Kit --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-box mr-1"></i>
                    Informações do Kit
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nome:</strong> {{ $kit->name }}</p>
                        <p><strong>Cor:</strong> 
                            <span class="badge" style="background-color: {{ $kit->color ?? '#007bff' }}; color: white;">
                                {{ $kit->color ?? 'Não definida' }}
                            </span>
                        </p>
                        <p><strong>Status:</strong>
                            <span class="badge badge-{{ $kit->status_color }}">
                                {{ $kit->status_label }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Devolução mesmo dia:</strong> 
                            {{ $kit->return_same_day ? 'Sim' : 'Não' }}
                        </p>
                        <p><strong>Total de itens:</strong> {{ $kit->equipments->count() }}</p>
                    </div>
                </div>

                @if($kit->description)
                <hr>
                <p><strong>Descrição:</strong></p>
                <p>{{ $kit->description }}</p>
                @endif

                @if($kit->notes)
                <hr>
                <p><strong>Regras de Uso:</strong></p>
                <div class="alert alert-warning">
                    {!! nl2br(e($kit->notes)) !!}
                </div>
                @endif
            </div>
        </div>

        {{-- Itens do Kit --}}
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list mr-1"></i>
                    Itens do Kit
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Equipamento</th>
                            <th class="d-none d-lg-table-cell">Categoria</th>
                            <th>Quantidade</th>
                            <th class="d-none d-lg-table-cell">Opcional</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kit->equipments as $equipment)
                        <tr>
                            <td>
                                <a href="{{ route('user.equipments.show', $equipment) }}">
                                    {{ $equipment->name }}
                                </a>
                            </td>
                            <td class="d-none d-lg-table-cell">{{ $equipment->category->name ?? '-' }}</td>
                            <td>{{ $equipment->pivot->quantity }}</td>
                            <td class="d-none d-lg-table-cell">
                                @if($equipment->pivot->is_optional)
                                    <span class="badge badge-info">Opcional</span>
                                @else
                                    <span class="badge badge-secondary">Obrigatório</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Nenhum item cadastrado.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        {{-- Histórico de Uso --}}
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-1"></i>
                    Histórico de Uso Recente
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th class="d-none d-lg-table-cell">Retirada</th>
                            <th class="d-none d-lg-table-cell">Devolução</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kit->reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->user->first_name ?? 'N/A' }}</td>
                            <td class="d-none d-lg-table-cell">{{ $reservation->checkout_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="d-none d-lg-table-cell">{{ $reservation->returned_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $reservation->status_color }}">
                                    {{ $reservation->status_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Nenhum histórico disponível.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Ações --}}
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bolt mr-1"></i>
                    Ações
                </h3>
            </div>
            <div class="card-body">
                @if($kit->isAvailable())
                    <a href="{{ route('user.reservations.create', ['type' => 'kit', 'item' => $kit->id]) }}" 
                       class="btn btn-success w-100 mb-3">
                        <i class="fas fa-calendar-plus mr-2"></i>
                        Reservar este Kit
                    </a>
                @else
                    <button class="btn btn-secondary w-100 mb-3" disabled>
                        <i class="fas fa-ban mr-2"></i>
                        Indisponível
                    </button>
                @endif

                <a href="{{ route('user.issue-reports.create', ['type' => 'kit', 'item' => $kit->id]) }}" 
                   class="btn btn-warning w-100">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Relatar Problema
                </a>

                <hr>

                <a href="{{ route('user.kits.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>
            </div>
        </div>

        {{-- Problemas Abertos --}}
        @if($kit->issueReports->count() > 0)
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Problemas Reportados
                </h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($kit->issueReports as $issue)
                    <li class="list-group-item">
                        <span class="badge badge-{{ $issue->severity_color }} mr-2">
                            {{ $issue->severity_label }}
                        </span>
                        {{ Str::limit($issue->title, 40) }}
                        <br>
                        <small class="text-muted">{{ $issue->created_at->diffForHumans() }}</small>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    </div>
</div>
@stop
