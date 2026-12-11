@extends('adminlte::page')

@section('title', $user->name)

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">{{ $user->name }}</h1>
        <div class="d-flex justify-content-between align-items-center sc-content-header-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            @can('update', $user)
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary flex-shrink-0">
                <i class="fas fa-edit"></i> Editar
            </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-lg-4">
        {{-- Card do Usuário --}}
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <div class="img-circle img-fluid mb-3" 
                         style="width: 100px; height: 100px; line-height: 100px; background: #007bff; color: white; font-size: 40px; margin: 0 auto; border-radius: 50%;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>

                <h3 class="profile-username text-center">{{ $user->name }}</h3>
                <p class="text-muted text-center">{{ $user->email }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Nível de Acesso</b>
                        <span class="float-right">
                            @if($user->isRoot())
                                <span class="badge badge-dark">{{ $user->role->name }}</span>
                            @elseif($user->isAdmin())
                                <span class="badge badge-primary">{{ $user->role->name }}</span>
                            @else
                                <span class="badge badge-secondary">{{ $user->role->name }}</span>
                            @endif
                        </span>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b>
                        <span class="float-right">
                            @if($user->active)
                                <span class="badge badge-success">Ativo</span>
                            @else
                                <span class="badge badge-danger">Inativo</span>
                            @endif
                        </span>
                    </li>
                    <li class="list-group-item">
                        <b>Cadastro</b>
                        <span class="float-right">{{ $user->created_at->format('d/m/Y') }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Último Acesso</b>
                        <span class="float-right">
                            {{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}
                        </span>
                    </li>
                    @if($user->last_login_ip)
                    <li class="list-group-item">
                        <b>Último IP</b>
                        <span class="float-right">{{ $user->last_login_ip }}</span>
                    </li>
                    @endif
                </ul>

                @if($user->isLocked())
                <div class="alert alert-warning">
                    <i class="fas fa-lock"></i> Usuário bloqueado até {{ $user->locked_until->format('d/m/Y H:i') }}
                    @can('update', $user)
                    <button type="button" class="btn btn-sm btn-warning mt-2" data-toggle="modal" data-target="#unlockUserModal">
                        <i class="fas fa-unlock"></i> Desbloquear
                    </button>
                    @endcan
                </div>
                @endif

                @can('changeRole', $user)
                <div class="mt-3">
                    <form action="{{ route('admin.users.change-role', $user) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <select name="role_id" class="form-control">
                                @foreach(\App\Models\Role::where('slug', '!=', 'root')->get() as $role)
                                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">Alterar</button>
                            </div>
                        </div>
                    </form>
                </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Reservas Recentes --}}
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">Reservas Recentes</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Data</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->reservations as $reservation)
                        <tr>
                            <td>
                                @if($reservation->reservable)
                                    {{ $reservation->reservable->name }}
                                @else
                                    <span class="text-muted">Removido</span>
                                @endif
                            </td>
                            <td>{{ $reservation->start_date->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $reservation->status_color }}">
                                    {{ $reservation->status_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Nenhuma reserva</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        {{-- Problemas Reportados --}}
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">Problemas Reportados</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Item</th>
                            <th>Data</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->issueReports as $issue)
                        <tr>
                            <td>
                                <a href="{{ route('admin.issue-reports.show', $issue) }}">
                                    {{ Str::limit($issue->title, 30) }}
                                </a>
                            </td>
                            <td>
                                @if($issue->reportable)
                                    {{ $issue->reportable->name }}
                                @else
                                    <span class="text-muted">Removido</span>
                                @endif
                            </td>
                            <td>{{ $issue->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $issue->status_color }}">
                                    {{ $issue->status_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Nenhum problema reportado</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($user->isLocked())
    @can('update', $user)
    <div class="modal fade" id="unlockUserModal" tabindex="-1" aria-labelledby="unlockUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="unlockUserModalLabel">
                        <i class="fas fa-unlock mr-1"></i> Desbloquear usuário
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Confirma o <strong>desbloqueio</strong> de <strong>{{ $user->name }}</strong>? O bloqueio por tentativas de login iria até {{ $user->locked_until->format('d/m/Y H:i') }}.</p>
                    <p class="text-muted small mb-0">O usuário poderá tentar entrar novamente de imediato.</p>
                </div>
                <div class="modal-footer sc-modal-footer-split">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                    <form action="{{ route('admin.users.unlock', $user) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-info text-white">
                            <i class="fas fa-unlock"></i> Sim, desbloquear
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endcan
@endif
@stop
