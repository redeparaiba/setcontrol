@extends('adminlte::page')

@section('title', 'Editar Problema')

@section('content_header')
    <h1>Editar Problema #{{ $issueReport->id }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.issue-reports.update', $issueReport) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Item</label>
                        <input type="text" class="form-control" value="{{ $issueReport->reportable?->name ?? 'N/A' }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="title">Título do Problema *</label>
                        <input type="text" name="title" id="title" 
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $issueReport->title) }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição Detalhada *</label>
                        <textarea name="description" id="description" rows="5" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  required>{{ old('description', $issueReport->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="severity">Severidade *</label>
                                <select name="severity" id="severity" class="form-control" required>
                                    <option value="low" {{ old('severity', $issueReport->severity->value) === 'low' ? 'selected' : '' }}>Baixa</option>
                                    <option value="medium" {{ old('severity', $issueReport->severity->value) === 'medium' ? 'selected' : '' }}>Média</option>
                                    <option value="high" {{ old('severity', $issueReport->severity->value) === 'high' ? 'selected' : '' }}>Alta</option>
                                    <option value="critical" {{ old('severity', $issueReport->severity->value) === 'critical' ? 'selected' : '' }}>Crítica</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="open" {{ old('status', $issueReport->status->value) === 'open' ? 'selected' : '' }}>Aberto</option>
                                    <option value="in_analysis" {{ old('status', $issueReport->status->value) === 'in_analysis' ? 'selected' : '' }}>Em Análise</option>
                                    <option value="in_progress" {{ old('status', $issueReport->status->value) === 'in_progress' ? 'selected' : '' }}>Em Progresso</option>
                                    <option value="resolved" {{ old('status', $issueReport->status->value) === 'resolved' ? 'selected' : '' }}>Resolvido</option>
                                    <option value="closed" {{ old('status', $issueReport->status->value) === 'closed' ? 'selected' : '' }}>Fechado</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="set_maintenance" id="set_maintenance" 
                                   class="custom-control-input" value="1"
                                   {{ ($issueReport->reportable && $issueReport->reportable->isInMaintenance()) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="set_maintenance">
                                <strong>Colocar item em manutenção</strong>
                                <small class="text-muted d-block">
                                    Marca o item como em manutenção até resolução do problema.
                                </small>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>
                    <a href="{{ route('admin.issue-reports.show', $issueReport) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
