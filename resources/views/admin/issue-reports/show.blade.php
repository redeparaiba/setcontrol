@extends('adminlte::page')

@section('title', $issueReport->title)

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">Problema #{{ $issueReport->id }}</h1>
        <div class="d-flex justify-content-between align-items-center sc-content-header-actions">
            <a href="{{ route('admin.issue-reports.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            @can('update', $issueReport)
            <a href="{{ route('admin.issue-reports.edit', $issueReport) }}" class="btn btn-primary flex-shrink-0">
                <i class="fas fa-edit"></i> Editar
            </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card sc-issue-report-main-card card-{{ $issueReport->isResolved() ? 'success' : 'danger' }} card-outline">
            <div class="card-header">
                <h3 class="card-title text-break mb-0">{{ $issueReport->title }}</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-4 sc-table-detail-2col sc-issue-report-detail-table">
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
                        <th>Item:</th>
                        <td class="text-break">
                            @if($issueReport->reportable)
                                {{ $issueReport->reportable->name }}
                            @else
                                <span class="text-muted">Item removido</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Reportado por:</th>
                        <td class="text-break">
                            {{ $issueReport->user->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Data:</th>
                        <td>
                            <span class="text-muted">{{ $issueReport->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                    </tr>
                </table>

                <div class="sc-issue-report-description border-top pt-3">
                    <h6 class="text-muted font-weight-bold text-uppercase small mb-2">Descrição do problema</h6>
                    <p class="mb-0 text-break">{{ $issueReport->description }}</p>
                </div>

                @if($issueReport->resolution)
                <div class="border-top pt-3 mt-3">
                    <h6 class="text-success font-weight-bold small mb-2">
                        <i class="fas fa-check-circle"></i> Resolução
                    </h6>
                    <p class="text-break mb-2">{{ $issueReport->resolution }}</p>
                    <p class="text-muted small mb-0">
                        Resolvido por {{ $issueReport->resolvedByUser->name ?? 'N/A' }}
                        em {{ $issueReport->resolved_at?->format('d/m/Y H:i') }}
                    </p>
                </div>
                @endif
            </div>
            <div class="card-footer sc-issue-report-main-footer text-right">
                @if($issueReport->isAwaitingTriage())
                    <button type="button" class="btn btn-success w-100 sc-issue-report-footer-btn" data-toggle="modal" data-target="#acceptIssueModal">
                        <i class="fas fa-check"></i> Aceitar
                    </button>
                    <button type="button" class="btn btn-danger w-100 sc-issue-report-footer-btn" data-toggle="modal" data-target="#rejectIssueModal">
                        <i class="fas fa-times"></i> Recusar
                    </button>
                @endif

                @if(!$issueReport->isResolved() && !$issueReport->isAwaitingTriage())
                <button type="button" class="btn btn-success w-100 sc-issue-report-footer-btn" data-toggle="modal" data-target="#resolveIssueModal">
                    <i class="fas fa-check-circle"></i> Resolver
                </button>
                @endif

                @if($issueReport->isResolved())
                <form action="{{ route('admin.issue-reports.reopen', $issueReport) }}" method="POST" class="sc-issue-report-footer-form">
                    @csrf
                    <button type="submit" class="btn btn-warning w-100 sc-issue-report-footer-btn">
                        <i class="fas fa-redo"></i> Reabrir
                    </button>
                </form>
                @endif

                @if(!$issueReport->isStatusClosed())
                <button type="button" class="btn btn-secondary w-100 sc-issue-report-footer-btn" data-toggle="modal" data-target="#closeIssueModal">
                    <i class="fas fa-times-circle"></i> Fechar
                </button>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 mt-3 mt-lg-0">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">Informações do Item</h3>
            </div>
            <div class="card-body">
                @if($issueReport->reportable)
                    <p><strong>Nome:</strong> {{ $issueReport->reportable->name }}</p>
                    <p><strong>Tipo:</strong> {{ class_basename($issueReport->reportable_type) }}</p>
                    <p>
                        <strong>Status Atual:</strong>
                        <span class="badge badge-{{ $issueReport->reportable->status_color }}">
                            {{ $issueReport->reportable->status_label }}
                        </span>
                    </p>
                    
                    @if(class_basename($issueReport->reportable_type) === 'Kit')
                    <a href="{{ route('admin.kits.show', $issueReport->reportable) }}" class="btn btn-info w-100">
                        <i class="fas fa-eye"></i> Ver Kit
                    </a>
                    @else
                    <a href="{{ route('admin.equipments.show', $issueReport->reportable) }}" class="btn btn-info w-100">
                        <i class="fas fa-eye"></i> Ver Equipamento
                    </a>
                    @endif
                @else
                    <p class="text-muted">Item não disponível</p>
                @endif
            </div>
        </div>

        @if($issueReport->set_maintenance)
        <div class="alert alert-warning">
            <i class="fas fa-tools"></i>
            Este problema colocou o item em manutenção.
        </div>
        @endif
    </div>
</div>

@if($issueReport->isAwaitingTriage())
<div class="modal fade" id="acceptIssueModal" tabindex="-1" aria-labelledby="acceptIssueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title" id="acceptIssueModalLabel">
                    <i class="fas fa-check-circle mr-1"></i> Aceitar problema
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>aceitar</strong> este problema para análise da equipe?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Título:</strong> {{ Str::limit($issueReport->title, 100) }}</li>
                    <li><strong>Item:</strong> {{ $issueReport->reportable?->name ?? 'N/A' }}</li>
                    <li><strong>Reportado por:</strong> {{ $issueReport->user->name ?? 'N/A' }}</li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.issue-reports.accept', $issueReport) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Sim, aceitar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectIssueModal" tabindex="-1" aria-labelledby="rejectIssueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title" id="rejectIssueModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Recusar problema
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>recusar</strong> este problema reportado?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Título:</strong> {{ Str::limit($issueReport->title, 100) }}</li>
                    <li><strong>Item:</strong> {{ $issueReport->reportable?->name ?? 'N/A' }}</li>
                    <li><strong>Reportado por:</strong> {{ $issueReport->user->name ?? 'N/A' }}</li>
                </ul>
                <p class="text-muted mb-0 mt-2">O status será alterado para fechado.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.issue-reports.reject', $issueReport) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Sim, recusar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if(!$issueReport->isResolved() && !$issueReport->isAwaitingTriage())
<div class="modal fade" id="resolveIssueModal" tabindex="-1" aria-labelledby="resolveIssueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.issue-reports.resolve', $issueReport) }}" method="POST">
                @csrf
                <div class="modal-header bg-success">
                    <h5 class="modal-title" id="resolveIssueModalLabel">
                        <i class="fas fa-check-circle mr-1"></i> Resolver problema
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja <strong>marcar este problema como resolvido</strong>?</p>
                    <ul class="list-unstyled mb-3">
                        <li><strong>Título:</strong> {{ Str::limit($issueReport->title, 100) }}</li>
                        <li><strong>Item:</strong> {{ $issueReport->reportable?->name ?? 'N/A' }}</li>
                        <li><strong>Reportado por:</strong> {{ $issueReport->user->name ?? 'N/A' }}</li>
                    </ul>
                    <div class="form-group">
                        <label for="resolution_text">Descrição da resolução <span class="text-danger">*</span></label>
                        <textarea name="resolution" id="resolution_text" class="form-control" rows="4" required
                                  placeholder="Descreva como o problema foi resolvido..."></textarea>
                    </div>
                    @if($issueReport->reportable && $issueReport->reportable->isInMaintenance())
                    <div class="form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="remove_maintenance" id="remove_maintenance"
                                   class="custom-control-input" value="1">
                            <label class="custom-control-label" for="remove_maintenance">
                                Remover item da manutenção (tornar disponível)
                            </label>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer sc-modal-footer-split">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle"></i> Sim, resolver
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if(!$issueReport->isStatusClosed())
<div class="modal fade" id="closeIssueModal" tabindex="-1" aria-labelledby="closeIssueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-secondary">
                <h5 class="modal-title text-white" id="closeIssueModalLabel">
                    <i class="fas fa-times-circle mr-1"></i> Fechar problema
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja <strong>fechar</strong> este problema?</p>
                <ul class="list-unstyled mb-0">
                    <li><strong>Título:</strong> {{ Str::limit($issueReport->title, 100) }}</li>
                    <li><strong>Item:</strong> {{ $issueReport->reportable?->name ?? 'N/A' }}</li>
                    <li><strong>Reportado por:</strong> {{ $issueReport->user->name ?? 'N/A' }}</li>
                    <li><strong>Status atual:</strong> {{ $issueReport->status_label }}</li>
                </ul>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form action="{{ route('admin.issue-reports.close', $issueReport) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Sim, fechar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@stop
