@extends('adminlte::page')

@section('title', $kit->name)

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">{{ $kit->name }}</h1>
        <div class="d-flex justify-content-between align-items-center sc-content-header-actions">
            <a href="{{ route('admin.kits.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('admin.kits.edit', $kit) }}" class="btn btn-primary flex-shrink-0">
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
                <h3 class="card-title">Informações do Kit</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                    <tr>
                        <th>Nome:</th>
                        <td class="text-break">{{ $kit->name }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge badge-{{ $kit->status_color }} badge-lg">
                                {{ $kit->status_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Descrição:</th>
                        <td class="text-break">{{ $kit->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Criado em:</th>
                        <td>{{ $kit->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Atualizado em:</th>
                        <td>{{ $kit->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card card-info card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">Equipamentos do Kit</h3>
            </div>
            <div class="card-body p-0">
                @if($kit->equipments->count() > 0)
                    <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Equipamento</th>
                                <th class="d-none d-lg-table-cell">Categoria</th>
                                <th class="d-none d-lg-table-cell">Status</th>
                                <th class="text-right">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kit->equipments as $equipment)
                                <tr>
                                    <td class="text-break">
                                        <a href="{{ route('admin.equipments.show', $equipment) }}">
                                            {{ $equipment->name }}
                                        </a>
                                    </td>
                                    <td class="d-none d-lg-table-cell">{{ $equipment->category?->name ?? '-' }}</td>
                                    <td class="d-none d-lg-table-cell">
                                        <span class="badge badge-{{ $equipment->status_color }}">
                                            {{ $equipment->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-right text-nowrap">{{ $equipment->pivot->quantity ?? 1 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="p-3">
                        <p class="text-muted mb-0">Este kit não possui equipamentos.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-4 mt-3 mt-lg-0">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">Alterar Status</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kits.update-status', $kit) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="available" {{ old('status', $kit->status->value) === 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="reserved" {{ old('status', $kit->status->value) === 'reserved' ? 'selected' : '' }}>Reservado</option>
                            <option value="in_use" {{ old('status', $kit->status->value) === 'in_use' ? 'selected' : '' }}>Em Uso</option>
                            <option value="maintenance" {{ old('status', $kit->status->value) === 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                            <option value="unavailable" {{ old('status', $kit->status->value) === 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sync"></i> Atualizar Status
                    </button>
                </form>
            </div>
        </div>

        <div class="card card-danger card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">Ações</h3>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-danger w-100"
                        data-toggle="modal" data-target="#deleteKitModal"
                        data-action="{{ route('admin.kits.destroy', $kit) }}"
                        data-name="{{ $kit->name }}">
                    <i class="fas fa-trash"></i> Excluir Kit
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteKitModal" tabindex="-1" aria-labelledby="deleteKitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="deleteKitModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Excluir kit
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Tem certeza que deseja <strong>excluir</strong> o kit abaixo?</p>
                <p class="mb-0"><strong id="deleteKitName"></strong></p>
                <p class="text-muted small mb-0 mt-2">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deleteKitForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Sim, excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$('#deleteKitModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deleteKitForm').attr('action', btn.data('action'));
    $('#deleteKitName').text(btn.data('name'));
});
</script>
@stop
