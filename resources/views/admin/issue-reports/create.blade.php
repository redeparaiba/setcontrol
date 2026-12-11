@extends('adminlte::page')

@section('title', 'Novo Relatório de Problema')

@section('content_header')
    <h1>Novo Relatório de Problema</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.issue-reports.store') }}" method="POST" id="issue-report-form">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Tipo de Item *</label>
                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                            <label class="btn btn-outline-primary {{ old('reportable_type', 'equipment') === 'equipment' ? 'active' : '' }}">
                                <input type="radio" name="reportable_type" value="equipment"
                                       {{ old('reportable_type', 'equipment') === 'equipment' ? 'checked' : '' }}> 
                                <i class="fas fa-camera mr-1"></i>Equipamento
                            </label>
                            <label class="btn btn-outline-primary {{ old('reportable_type') === 'kit' ? 'active' : '' }}">
                                <input type="radio" name="reportable_type" value="kit" 
                                       {{ old('reportable_type') === 'kit' ? 'checked' : '' }}> 
                                <i class="fas fa-box mr-1"></i>Kit
                            </label>
                        </div>
                    </div>

                    <div class="form-group" id="equipment-select" style="{{ old('reportable_type') === 'kit' ? 'display:none' : '' }}">
                        <label for="equipment_id">Equipamento *</label>
                        <select name="equipment_id" id="equipment_id" class="form-control">
                            <option value="">Selecione o equipamento...</option>
                            @foreach($equipments as $equipment)
                                <option value="{{ $equipment->id }}" {{ old('equipment_id') == $equipment->id ? 'selected' : '' }}>
                                    {{ $equipment->name }} - {{ $equipment->category?->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" id="kit-select" style="{{ old('reportable_type', 'equipment') === 'kit' ? '' : 'display:none' }}">
                        <label for="kit_id">Kit *</label>
                        <select name="kit_id" id="kit_id" class="form-control">
                            <option value="">Selecione o kit...</option>
                            @foreach($kits as $kit)
                                <option value="{{ $kit->id }}" {{ old('kit_id') == $kit->id ? 'selected' : '' }}>
                                    {{ $kit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="title">Título do Problema *</label>
                        <input type="text" name="title" id="title" 
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição Detalhada *</label>
                        <textarea name="description" id="description" rows="5" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="severity">Severidade *</label>
                                <select name="severity" id="severity" class="form-control @error('severity') is-invalid @enderror" required>
                                    <option value="">Selecione...</option>
                                    <option value="low" {{ old('severity') === 'low' ? 'selected' : '' }}>Baixa</option>
                                    <option value="medium" {{ old('severity') === 'medium' ? 'selected' : '' }}>Média</option>
                                    <option value="high" {{ old('severity') === 'high' ? 'selected' : '' }}>Alta</option>
                                    <option value="critical" {{ old('severity') === 'critical' ? 'selected' : '' }}>Crítica</option>
                                </select>
                                @error('severity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="open" {{ old('status', 'open') === 'open' ? 'selected' : '' }}>Aberto</option>
                                    <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>Em Progresso</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="requires_maintenance" 
                                   name="requires_maintenance" value="1" {{ old('requires_maintenance') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="requires_maintenance">
                                Requer Manutenção (bloqueia o item para uso)
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Registrar Problema
                    </button>
                    <a href="{{ route('admin.issue-reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    document.querySelectorAll('input[name="reportable_type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            if (this.value === 'kit') {
                document.getElementById('kit-select').style.display = 'block';
                document.getElementById('equipment-select').style.display = 'none';
                document.getElementById('equipment_id').value = '';
            } else {
                document.getElementById('kit-select').style.display = 'none';
                document.getElementById('equipment-select').style.display = 'block';
                document.getElementById('kit_id').value = '';
            }
        });
    });
</script>
@stop
