@extends('adminlte::page')

@section('title', 'Problema #' . $issueReport->id)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Problema #{{ $issueReport->id }}</h1>
        <a href="{{ route('user.issue-reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">{{ $issueReport->title }}</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                    @if(auth()->user()->isGestor())
                    <tr>
                        <th>Reportado por:</th>
                        <td>{{ $issueReport->user->name ?? 'N/A' }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Item:</th>
                        <td>
                            {{ $issueReport->reportable?->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Tipo:</th>
                        <td>
                            @if($issueReport->reportable_type === 'App\\Models\\Kit')
                                <span class="badge badge-info">Kit</span>
                            @else
                                <span class="badge badge-secondary">Equipamento</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Severidade:</th>
                        <td>
                            <span class="badge badge-{{ $issueReport->severity_color }} badge-lg">
                                {{ $issueReport->severity_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge badge-{{ $issueReport->status_color }} badge-lg">
                                {{ $issueReport->status_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Reportado em:</th>
                        <td>{{ $issueReport->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                
                <hr>
                
                <h5>Descrição</h5>
                <p>{{ $issueReport->description }}</p>
                
                @if($issueReport->resolution)
                    <hr>
                    <h5>Resolução</h5>
                    <div class="alert alert-success">
                        <p class="mb-1">{{ $issueReport->resolution }}</p>
                        @if($issueReport->resolvedByUser)
                            <small class="text-muted">
                                Resolvido por {{ $issueReport->resolvedByUser->name }} 
                                em {{ $issueReport->resolved_at?->format('d/m/Y H:i') }}
                            </small>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">Status do Problema</h3>
            </div>
            <div class="card-body">
                @switch($issueReport->status->value)
                    @case('open')
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-clock"></i> Aguardando análise da equipe técnica.
                        </div>
                        @break
                    @case('in_analysis')
                    @case('in_progress')
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-wrench"></i> Problema em análise/correção.
                        </div>
                        @break
                    @case('resolved')
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check"></i> Problema resolvido!
                        </div>
                        @break
                    @case('closed')
                        <div class="alert alert-secondary mb-0">
                            <i class="fas fa-check-circle"></i> Problema fechado.
                        </div>
                        @break
                @endswitch
            </div>
        </div>
    </div>
</div>
@stop
