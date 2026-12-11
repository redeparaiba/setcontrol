@extends('adminlte::page')

@section('title', 'Usuários')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Usuários</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Novo Usuário
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form action="" method="GET" class="row align-items-md-center sc-card-header-filters">
            <div class="col-12 col-md-4 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control"
                       placeholder="Buscar por nome ou e-mail..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="role" class="form-control">
                    <option value="">Todas as roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->slug->value }}" {{ request('role') == $role->slug->value ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="active" class="form-control">
                    <option value="">Todos</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Ativos</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inativos</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <button type="submit" class="btn btn-info w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
            <div class="col-12 col-md-2 text-md-right mb-0 d-flex align-items-center justify-content-md-end">
                <span class="text-muted mb-0">{{ $users->total() }} usuário(s)</span>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped table-hover table-rows-navigate mb-0 sc-user-index-table">
            <thead>
                <tr>
                    <th class="align-middle">Nome</th>
                    <th class="align-middle d-none d-md-table-cell">E-mail</th>
                    <th class="align-middle d-none d-lg-table-cell">Nível</th>
                    <th class="align-middle">Status</th>
                    <th class="align-middle d-none d-lg-table-cell">Último Acesso</th>
                    <th class="align-middle text-right sc-user-index-actions-heading" style="min-width: 7.5rem;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="{{ !$user->active ? 'table-secondary' : '' }} align-middle"
                    data-url="{{ route('admin.users.show', $user) }}">
                    <td class="align-middle">
                        <strong>{{ $user->name }}</strong>
                    </td>
                    <td class="align-middle d-none d-md-table-cell text-break">{{ $user->email }}</td>
                    <td class="align-middle d-none d-lg-table-cell">
                        @if($user->isRoot())
                            <span class="badge badge-dark">{{ $user->role->name }}</span>
                        @elseif($user->isAdmin())
                            <span class="badge badge-primary">{{ $user->role->name }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $user->role->name }}</span>
                        @endif
                    </td>
                    <td class="align-middle">
                        @if($user->active)
                            <span class="badge badge-success">Ativo</span>
                        @else
                            <span class="badge badge-danger">Inativo</span>
                        @endif
                        @if($user->isLocked())
                            <span class="badge badge-warning">Bloqueado</span>
                        @endif
                    </td>
                    <td class="align-middle d-none d-lg-table-cell text-nowrap">
                        {{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}
                    </td>
                    <td class="align-middle sc-user-index-actions text-right">
                        <div class="d-inline-flex flex-nowrap align-items-center justify-content-end">                         
                            @if($user->active && auth()->user()->can('deactivate', $user))
                            <button type="button" class="btn btn-sm btn-secondary mr-1" title="Desativar"
                                    data-toggle="modal" data-target="#deactivateUserModal"
                                    data-action="{{ route('admin.users.deactivate', $user) }}"
                                    data-name="{{ $user->name }}">
                                <i class="fas fa-user-slash"></i>
                            </button>
                            @elseif(!$user->active && auth()->user()->can('activate', $user))
                            <button type="button" class="btn btn-sm btn-success mr-1" title="Ativar"
                                    data-toggle="modal" data-target="#activateUserModal"
                                    data-action="{{ route('admin.users.activate', $user) }}"
                                    data-name="{{ $user->name }}">
                                <i class="fas fa-user-check"></i>
                            </button>
                            @endif
                            @can('update', $user)
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary mr-1" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Nenhum usuário encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer">
        {{ $users->links() }}
    </div>
    @endif
</div>

<div class="modal fade" id="deactivateUserModal" tabindex="-1" aria-labelledby="deactivateUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="deactivateUserModalLabel">
                    <i class="fas fa-user-slash mr-1"></i> Desativar usuário
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Deseja <strong>desativar</strong> o usuário abaixo? Ele não poderá acessar o sistema até ser reativado.</p>
                <p class="mb-0"><strong id="deactivateUserName"></strong></p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deactivateUserForm" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-user-slash"></i> Sim, desativar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="activateUserModal" tabindex="-1" aria-labelledby="activateUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="activateUserModalLabel">
                    <i class="fas fa-user-check mr-1"></i> Ativar usuário
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Deseja <strong>reativar</strong> o usuário abaixo?</p>
                <p class="mb-0"><strong id="activateUserName"></strong></p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="activateUserForm" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-user-check"></i> Sim, ativar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$('#deactivateUserModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deactivateUserForm').attr('action', btn.data('action'));
    $('#deactivateUserName').text(btn.data('name'));
});
$('#activateUserModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#activateUserForm').attr('action', btn.data('action'));
    $('#activateUserName').text(btn.data('name'));
});

// Filtro: remove params vazios da URL ao submeter e auto-submete ao mudar select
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
