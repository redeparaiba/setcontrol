@extends('adminlte::page')

@section('title', 'Relatar Problema')

@section('content_header')
    <h1>Relatar Problema</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Dados do Problema
                </h3>
            </div>
            <form action="{{ route('user.issue-reports.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    {{-- Tipo de Item --}}
                    <div class="form-group">
                        <label for="item_type">Tipo de Item *</label>
                        <select name="item_type" id="item_type" class="form-control @error('reportable_type') is-invalid @enderror" required>
                            <option value="">Selecione...</option>
                            <option value="kit" {{ old('item_type', $type) == 'kit' ? 'selected' : '' }}>Kit</option>
                            <option value="equipment" {{ old('item_type', $type) == 'equipment' ? 'selected' : '' }}>Equipamento</option>
                        </select>
                        @error('reportable_type')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Seleção de Kit --}}
                    <div class="form-group" id="kit_select_group" style="display: none;">
                        <label for="kit_id">Selecione o Kit *</label>
                        <select name="kit_id" id="kit_id" class="form-control">
                            <option value="">Selecione...</option>
                            @foreach($kits as $kit)
                                <option value="{{ $kit->id }}" 
                                        {{ old('kit_id', $selectedItem?->id) == $kit->id && $type == 'kit' ? 'selected' : '' }}>
                                    {{ $kit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Seleção de Equipamento --}}
                    <div class="form-group" id="equipment_select_group" style="display: none;">
                        <label for="equipment_id">Selecione o Equipamento *</label>
                        <select name="equipment_id" id="equipment_id" class="form-control">
                            <option value="">Selecione...</option>
                            @foreach($equipments as $equipment)
                                <option value="{{ $equipment->id }}"
                                        {{ old('equipment_id', $selectedItem?->id) == $equipment->id && $type == 'equipment' ? 'selected' : '' }}>
                                    {{ $equipment->name }} 
                                    @if($equipment->category) ({{ $equipment->category->name }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="reportable_type" id="reportable_type" value="">
                    <input type="hidden" name="reportable_id" id="reportable_id" value="">

                    <hr>

                    {{-- Título --}}
                    <div class="form-group">
                        <label for="title">Título do Problema *</label>
                        <input type="text" name="title" id="title" 
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" 
                               placeholder="Ex: Câmera não liga, Tripé com defeito..."
                               required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Severidade --}}
                    <div class="form-group">
                        <label for="severity">Severidade</label>
                        <select name="severity" id="severity" class="form-control @error('severity') is-invalid @enderror">
                            <option value="low" {{ old('severity') == 'low' ? 'selected' : '' }}>Baixa</option>
                            <option value="medium" {{ old('severity', 'medium') == 'medium' ? 'selected' : '' }}>Média</option>
                            <option value="high" {{ old('severity') == 'high' ? 'selected' : '' }}>Alta</option>
                            <option value="critical" {{ old('severity') == 'critical' ? 'selected' : '' }}>Crítica</option>
                        </select>
                        @error('severity')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Descrição --}}
                    <div class="form-group">
                        <label for="description">Descrição do Problema *</label>
                        <textarea name="description" id="description" rows="5" 
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Descreva detalhadamente o problema encontrado..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    @error('reportable_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-exclamation-triangle"></i> Relatar Problema
                    </button>
                    <a href="{{ route('user.issue-reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Níveis de Severidade
                </h3>
            </div>
            <div class="card-body">
                <p>
                    <span class="badge badge-info">Baixa</span>
                    Não impede o uso.
                </p>
                <p>
                    <span class="badge badge-warning">Média</span>
                    Afeta parcialmente o uso.
                </p>
                <p>
                    <span class="badge badge-danger">Alta</span>
                    Uso comprometido.
                </p>
                <p>
                    <span class="badge badge-dark">Crítica</span>
                    Totalmente inutilizável.
                </p>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemType = document.getElementById('item_type');
    const kitGroup = document.getElementById('kit_select_group');
    const equipmentGroup = document.getElementById('equipment_select_group');
    const kitSelect = document.getElementById('kit_id');
    const equipmentSelect = document.getElementById('equipment_id');
    const reportableType = document.getElementById('reportable_type');
    const reportableId = document.getElementById('reportable_id');

    function updateVisibility() {
        const type = itemType.value;
        
        kitGroup.style.display = type === 'kit' ? 'block' : 'none';
        equipmentGroup.style.display = type === 'equipment' ? 'block' : 'none';
        
        if (type === 'kit') {
            reportableType.value = 'App\\Models\\Kit';
            reportableId.value = kitSelect.value;
        } else if (type === 'equipment') {
            reportableType.value = 'App\\Models\\Equipment';
            reportableId.value = equipmentSelect.value;
        }
    }

    itemType.addEventListener('change', updateVisibility);
    kitSelect.addEventListener('change', function() {
        reportableId.value = this.value;
    });
    equipmentSelect.addEventListener('change', function() {
        reportableId.value = this.value;
    });

    updateVisibility();
});
</script>
@stop
