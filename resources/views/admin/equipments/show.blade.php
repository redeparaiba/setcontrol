@extends('adminlte::page')

@section('title', $equipment->name)

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">{{ $equipment->name }}</h1>
        <div class="d-flex justify-content-between align-items-center sc-content-header-actions">
            <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('admin.equipments.edit', $equipment) }}" class="btn btn-primary flex-shrink-0">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Informações do Equipamento</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-lg-4 mb-3 mb-lg-0">
                        <div class="card card-outline card-secondary h-100 mb-0">
                            <div class="card-header py-2">
                                <h3 class="card-title text-sm mb-0"><i class="fas fa-image mr-1"></i> Foto</h3>
                            </div>
                            <div class="card-body p-2 text-center d-flex align-items-center justify-content-center">
                                @if($equipment->photo)
                                    <img src="{{ Storage::url($equipment->photo) }}"
                                         alt="{{ $equipment->name }}"
                                         class="img-fluid rounded w-100"
                                         style="max-height: 280px; object-fit: contain;">
                                @else
                                    <div class="bg-light d-flex flex-column align-items-center justify-content-center rounded w-100 py-5">
                                        <i class="fas fa-camera fa-3x text-muted mb-2"></i>
                                        <span class="text-muted small px-2">Sem imagem cadastrada</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8">
                        <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                            <tr>
                                <th>Nome:</th>
                                <td class="text-break">{{ $equipment->name }}</td>
                            </tr>
                            <tr>
                                <th>Categoria:</th>
                                <td>
                                    @if($equipment->category)
                                        <span class="badge" style="background-color: {{ $equipment->category->color ?? '#6c757d' }}; color: white;">
                                            {{ $equipment->category->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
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
                                <td class="text-break">{{ $equipment->brand ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Modelo:</th>
                                <td class="text-break">{{ $equipment->model ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nº Série:</th>
                                <td class="text-break">{{ $equipment->serial_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Quantidade:</th>
                                <td>{{ $equipment->quantity }}</td>
                            </tr>
                            <tr>
                                <th>Data aquisição:</th>
                                <td>{{ $equipment->acquisition_date?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Garantia até:</th>
                                <td>{{ $equipment->warranty_until?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($equipment->description)
                <div class="border-top pt-3 mt-3">
                    <h6 class="text-muted font-weight-bold text-uppercase small mb-2">Descrição</h6>
                    <p class="mb-0 text-break">{{ $equipment->description }}</p>
                </div>
                @endif

                @if($equipment->notes)
                <div class="border-top pt-3 mt-3">
                    <h6 class="text-muted font-weight-bold text-uppercase small mb-2">Observações</h6>
                    <p class="mb-0 text-break">{{ $equipment->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Histórico de Uso --}}
        <div class="card card-info card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">Histórico de Uso Recente</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th class="d-none d-lg-table-cell">Retirada</th>
                            <th class="d-none d-lg-table-cell">Devolução</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipment->reservations as $reservation)
                        <tr>
                            <td class="text-break">{{ $reservation->user->first_name ?? 'N/A' }}</td>
                            <td class="d-none d-lg-table-cell text-nowrap">{{ $reservation->checkout_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="d-none d-lg-table-cell text-nowrap">{{ $reservation->returned_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $reservation->status_color }}">
                                    {{ $reservation->status_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Nenhum histórico</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 mt-3 mt-lg-0">
        {{-- Ações Rápidas --}}
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">Alterar Status</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.equipments.update-status', $equipment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="available" {{ old('status', $equipment->status->value) === 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="reserved" {{ old('status', $equipment->status->value) === 'reserved' ? 'selected' : '' }}>Reservado</option>
                            <option value="in_use" {{ old('status', $equipment->status->value) === 'in_use' ? 'selected' : '' }}>Em Uso</option>
                            <option value="maintenance" {{ old('status', $equipment->status->value) === 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                            <option value="unavailable" {{ old('status', $equipment->status->value) === 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check"></i> Atualizar Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Kits que contém este equipamento --}}
        @if($equipment->kits->count() > 0)
        <div class="card card-secondary card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">Presente nos Kits</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($equipment->kits as $kit)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.kits.show', $kit) }}">{{ $kit->name }}</a>
                        <span class="badge badge-primary">{{ $kit->pivot->quantity }}x</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        {{-- Problemas --}}
        @if($equipment->issueReports->count() > 0)
        <div class="card card-danger card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">Problemas Reportados</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($equipment->issueReports as $issue)
                    <li class="list-group-item">
                        <a href="{{ route('admin.issue-reports.show', $issue) }}">
                            <span class="badge badge-{{ $issue->severity_color }}">{{ $issue->severity_label }}</span>
                            {{ Str::limit($issue->title, 30) }}
                        </a>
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
