@extends('adminlte::page')

@section('title', 'Problemas Reportados')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Problemas Reportados</h1>
        <a href="{{ route('admin.issue-reports.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Relato
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form action="" method="GET" class="row align-items-md-center sc-card-header-filters">
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control"
                       placeholder="Buscar..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="status" class="form-control">
                    <option value="">Todos os status</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Aberto</option>
                    <option value="in_analysis" {{ request('status') == 'in_analysis' ? 'selected' : '' }}>Em Análise</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Em Progresso</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolvido</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Fechado</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="severity" class="form-control">
                    <option value="">Severidade</option>
                    <option value="low" {{ request('severity') == 'low' ? 'selected' : '' }}>Baixa</option>
                    <option value="medium" {{ request('severity') == 'medium' ? 'selected' : '' }}>Média</option>
                    <option value="high" {{ request('severity') == 'high' ? 'selected' : '' }}>Alta</option>
                    <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Crítica</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <button type="submit" class="btn btn-info w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
            <div class="col-12 col-md-3 text-md-right mb-0 d-flex align-items-center justify-content-md-end">
                <span class="text-muted mb-0">{{ $reports->total() }} problema(s)</span>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped table-hover table-rows-navigate mb-0 sc-issue-report-index-table">
            <thead>
                <tr>
                    <th class="align-middle d-none d-md-table-cell">Título</th>
                    <th class="align-middle">Item</th>
                    <th class="align-middle d-none d-lg-table-cell">Reportado por</th>
                    <th class="align-middle d-none d-lg-table-cell">Severidade</th>
                    <th class="align-middle">Status</th>
                    <th class="align-middle d-none d-md-table-cell">Data</th>
                    <th class="align-middle text-right sc-issue-report-index-actions-heading" style="min-width: 5rem;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr class="align-middle"
                    data-url="{{ route('admin.issue-reports.show', $report) }}">
                    <td class="align-middle d-none d-lg-table-cell text-break">
                        <strong>{{ Str::limit($report->title, 40) }}</strong>
                    </td>
                    <td class="align-middle text-break">
                        @if($report->reportable)
                            {{ $report->reportable->name }}
                        @else
                            <span class="text-muted">Removido</span>
                        @endif
                    </td>
                    <td class="align-middle d-none d-lg-table-cell">{{ $report->user->first_name ?? 'N/A' }}</td>
                    <td class="align-middle d-none d-lg-table-cell">
                        <span class="badge badge-{{ $report->severity_color }}">
                            {{ $report->severity_label }}
                        </span>
                    </td>
                    <td class="align-middle">
                        <span class="badge badge-{{ $report->status_color }}">
                            {{ $report->status_label }}
                        </span>
                    </td>
                    <td class="align-middle d-none d-md-table-cell text-nowrap">{{ $report->created_at->format('d/m/Y') }}</td>
                    <td class="align-middle sc-issue-report-index-actions text-right">
                        <div class="d-inline-flex flex-nowrap align-items-center justify-content-end">
                            @if(!$report->isResolved() && !$report->isAwaitingTriage())
                            <button type="button" class="btn btn-sm btn-success mr-1" title="Resolver"
                                    data-toggle="modal" data-target="#resolveIssueModal{{ $report->id }}">
                                <i class="fas fa-check"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Nenhum problema encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @foreach($reports as $report)
            @if(!$report->isResolved() && !$report->isAwaitingTriage())
            <div class="modal fade" id="resolveIssueModal{{ $report->id }}" tabindex="-1" aria-labelledby="resolveIssueModalLabel{{ $report->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('admin.issue-reports.resolve', $report) }}" method="POST">
                            @csrf
                            <div class="modal-header bg-success">
                                <h5 class="modal-title" id="resolveIssueModalLabel{{ $report->id }}">
                                    <i class="fas fa-check-circle mr-1"></i> Resolver problema
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p>Tem certeza que deseja <strong>marcar este problema como resolvido</strong>?</p>
                                <ul class="list-unstyled mb-3">
                                    <li><strong>Título:</strong> {{ Str::limit($report->title, 100) }}</li>
                                    <li><strong>Item:</strong> {{ $report->reportable?->name ?? 'N/A' }}</li>
                                    <li><strong>Reportado por:</strong> {{ $report->user->name ?? 'N/A' }}</li>
                                </ul>
                                <div class="form-group">
                                    <label for="resolution_text{{ $report->id }}">Descrição da resolução <span class="text-danger">*</span></label>
                                    <textarea name="resolution" id="resolution_text{{ $report->id }}" class="form-control" rows="4" required
                                              placeholder="Descreva como o problema foi resolvido..."></textarea>
                                </div>
                                @if($report->reportable && $report->reportable->isInMaintenance())
                                <div class="form-group mb-0">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="remove_maintenance" id="remove_maintenance{{ $report->id }}"
                                               class="custom-control-input" value="1">
                                        <label class="custom-control-label" for="remove_maintenance{{ $report->id }}">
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
        @endforeach
    </div>
    @if($reports->hasPages())
    <div class="card-footer">
        {{ $reports->links() }}
    </div>
    @endif
</div>
@stop

@section('js')
<script>
(function () {
    var $form = $('form.sc-card-header-filters');

    $form.on('submit', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        $form.find('input[name], select[name]').each(function () {
            var val = $.trim($(this).val());
            if (val !== '') {
                params.append(this.name, val);
            }
        });
        var qs = params.toString();
        window.location.href = window.location.pathname + (qs ? '?' + qs : '');
    });

    $form.find('select').on('change', function () {
        $form.submit();
    });
}());
</script>
@stop
