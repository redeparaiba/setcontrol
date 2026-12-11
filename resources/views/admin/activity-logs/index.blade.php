@extends('adminlte::page')

@section('title', 'Logs de Atividade')

@section('content_header')
    <h1>Logs de Atividade</h1>
@stop

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="row align-items-md-center sc-card-header-filters">
            <div class="col-12 col-lg-3 mb-2 mb-lg-0">
                <input type="text" name="search" class="form-control" placeholder="Buscar…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-12 col-lg-3 mb-2 mb-lg-0">
                <select name="action" class="form-control">
                    <option value="">Todas as ações</option>
                    <optgroup label="Geral">
                        <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                        <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Logout</option>
                    </optgroup>
                    <optgroup label="Reservas">
                        <option value="reservation.confirm" {{ request('action') === 'reservation.confirm' ? 'selected' : '' }}>Confirmação</option>
                        <option value="reservation.checkout" {{ request('action') === 'reservation.checkout' ? 'selected' : '' }}>Retirada</option>
                        <option value="reservation.checkin" {{ request('action') === 'reservation.checkin' ? 'selected' : '' }}>Devolução</option>
                        <option value="reservation.cancel" {{ request('action') === 'reservation.cancel' ? 'selected' : '' }}>Cancelamento</option>
                    </optgroup>
                    <optgroup label="CRUD">
                        <option value="create" {{ Str::endsWith(request('action'), '.create') || request('action') === 'create' ? 'selected' : '' }}>Criação</option>
                        <option value="update" {{ Str::endsWith(request('action'), '.update') || request('action') === 'update' ? 'selected' : '' }}>Atualização</option>
                        <option value="delete" {{ Str::endsWith(request('action'), '.delete') || request('action') === 'delete' ? 'selected' : '' }}>Exclusão</option>
                    </optgroup>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-2 mb-2 mb-lg-0">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"
                       aria-label="Data início">
            </div>
            <div class="col-12 col-md-6 col-lg-2 mb-2 mb-lg-0">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"
                       aria-label="Data fim">
            </div>
            <div class="col-12 col-lg-2 mb-2 mb-lg-0">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped table-rows-navigate mb-0 sc-activity-log-index-table">
                    <thead>
                        <tr>
                            <th class="align-middle text-nowrap">Data/Hora</th>
                            <th class="align-middle">Usuário</th>
                            <th class="align-middle">Ação</th>
                            <th class="align-middle d-none d-md-table-cell">Descrição</th>
                            <th class="align-middle d-none d-lg-table-cell">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr class="align-middle" data-url="{{ route('admin.activity-logs.show', $log) }}">
                                <td class="align-middle text-nowrap text-muted small">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="align-middle text-break">
                                    @if($log->user)
                                        <a href="{{ route('admin.users.show', $log->user) }}">{{ $log->user->first_name }}</a>
                                    @else
                                        <span class="text-muted">Sistema</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-{{ $log->action_color }}">
                                        {{ $log->action_label }}
                                    </span>
                                </td>
                                <td class="align-middle d-none d-md-table-cell text-break">{{ Str::limit($log->description, 80) }}</td>
                                <td class="align-middle d-none d-lg-table-cell"><small class="text-muted text-break">{{ $log->ip_address }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4">
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle"></i> Nenhum log de atividade encontrado.
                </div>
            </div>
        @endif
    </div>
    @if($logs->total() > 0)
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted mb-0">
                Mostrando {{ $logs->firstItem() }}–{{ $logs->lastItem() }} de {{ $logs->total() }} (até 50 por página)
            </small>
            @if($logs->hasPages())
                <div class="pagination-wrapper mb-0">
                    {{ $logs->withQueryString()->links() }}
                </div>
            @endif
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
