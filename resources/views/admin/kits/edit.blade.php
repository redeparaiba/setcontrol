@extends('adminlte::page')

@section('title', 'Editar Kit')

@section('content_header')
    <h1 class="text-break">Editar Kit: {{ $kit->name }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.kits.update', $kit) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name">Nome do Kit *</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $kit->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Cor</label>
                                <input type="color" name="color" id="color"
                                       class="form-control @error('color') is-invalid @enderror"
                                       value="{{ old('color', $kit->color ?: '#007bff') }}"
                                       style="height: 38px;">
                                @error('color')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $kit->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="available" {{ old('status', $kit->status->value) === 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="reserved" {{ old('status', $kit->status->value) === 'reserved' ? 'selected' : '' }}>Reservado</option>
                            <option value="in_use" {{ old('status', $kit->status->value) === 'in_use' ? 'selected' : '' }}>Em Uso</option>
                            <option value="maintenance" {{ old('status', $kit->status->value) === 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                            <option value="unavailable" {{ old('status', $kit->status->value) === 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                        </select>
                    </div>

                    <hr>
                    <h5 class="h6 font-weight-bold mb-3">Equipamentos do Kit</h5>

                    <div id="equipment-list">
                        @foreach($kit->equipments as $index => $equipment)
                            @if($index > 0)
                                <hr class="my-3 sc-kit-items-divider">
                            @endif
                            <div class="row align-items-end mb-3 equipment-row sc-kit-edit-equipment-row">
                                <div class="col-12 col-md-7 mb-2 mb-md-0">
                                    <label class="d-md-none small font-weight-bold text-muted mb-1">Equipamento</label>
                                    <select name="items[{{ $index }}][equipment_id]" class="form-control">
                                        <option value="">Selecione...</option>
                                        @foreach($equipments as $eq)
                                            <option value="{{ $eq->id }}" {{ $equipment->id == $eq->id ? 'selected' : '' }}>
                                                {{ $eq->name }} - {{ $eq->category?->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-3 mb-0">
                                    <label class="d-md-none small font-weight-bold text-muted mb-1">Quantidade</label>
                                    <input type="number" name="items[{{ $index }}][quantity]"
                                           class="form-control sc-kit-edit-qty-input" placeholder="Qtd." min="1" inputmode="numeric"
                                           value="{{ $equipment->pivot->quantity ?? 1 }}">
                                </div>
                                <div class="col-6 col-md-2 mb-0">
                                    <button type="button" class="btn btn-danger btn-remove-equipment sc-kit-edit-remove-btn" title="Remover equipamento da lista">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-success d-md-inline-block" id="add-equipment">
                        <i class="fas fa-plus"></i> Adicionar Item
                    </button>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>
                    <a href="{{ route('admin.kits.show', $kit) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    let equipmentIndex = {{ $kit->equipments->count() }};
    
    document.getElementById('add-equipment').addEventListener('click', function() {
        const list = document.getElementById('equipment-list');
        const divider = list.querySelectorAll('.equipment-row').length > 0
            ? '<hr class="my-3 sc-kit-items-divider">'
            : '';
        const template = `
            <div class="row align-items-end mb-3 equipment-row sc-kit-edit-equipment-row">
                <div class="col-12 col-md-7 mb-2 mb-md-0">
                    <label class="d-md-none small font-weight-bold text-muted mb-1">Equipamento</label>
                    <select name="items[${equipmentIndex}][equipment_id]" class="form-control">
                        <option value="">Selecione...</option>
                        @foreach($equipments as $eq)
                            <option value="{{ $eq->id }}">{{ $eq->name }} - {{ $eq->category?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 mb-0">
                    <label class="d-md-none small font-weight-bold text-muted mb-1">Quantidade</label>
                    <input type="number" name="items[${equipmentIndex}][quantity]"
                           class="form-control sc-kit-edit-qty-input" placeholder="Qtd." min="1" inputmode="numeric" value="1">
                </div>
                <div class="col-6 col-md-2 mb-0">
                    <button type="button" class="btn btn-danger btn-remove-equipment sc-kit-edit-remove-btn" title="Remover equipamento da lista">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        list.insertAdjacentHTML('beforeend', divider + template);
        equipmentIndex++;
    });

    document.getElementById('equipment-list').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove-equipment') || e.target.closest('.btn-remove-equipment')) {
            const row = e.target.closest('.equipment-row');
            if (!row) {
                return;
            }
            const prev = row.previousElementSibling;
            const next = row.nextElementSibling;
            if (prev && prev.tagName === 'HR') {
                prev.remove();
            } else if (next && next.tagName === 'HR') {
                next.remove();
            }
            row.remove();
        }
    });
</script>
@stop
