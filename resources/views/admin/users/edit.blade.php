@extends('adminlte::page')

@section('title', 'Editar Usuário')

@section('content_header')
    <h1>Editar Usuário: {{ $user->name }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nome Completo *</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" name="email" id="email" 
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    @if(!$user->google_id)
                    <div class="form-group">
                        <label for="password">Nova Senha</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Deixe em branco para manter a senha atual">
                            <div class="input-group-append">
                                <div class="input-group-text toggle-password" style="cursor:pointer"
                                     data-target="password" title="Exibir/ocultar senha">
                                    <span class="fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Mínimo de 8 caracteres</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Nova Senha</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" placeholder="Repita a nova senha">
                            <div class="input-group-append">
                                <div class="input-group-text toggle-password" style="cursor:pointer"
                                     data-target="password_confirmation" title="Exibir/ocultar senha">
                                    <span class="fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-google mr-1"></i>
                        Este usuário cadastrou-se via Google OAuth. A senha não pode ser alterada por aqui.
                    </div>
                    @endif

                    @if(Auth::user()->isRoot() && Auth::id() !== $user->id)
                        <div class="form-group">
                            <label for="role_id">Perfil de Acesso</label>
                            <select name="role_id" id="role_id" class="form-control">
                                @foreach($roles as $role)
                                    @if(!$role->isRoot() || Auth::user()->isRoot())
                                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @if($user->isRoot())
                                <small class="form-text text-muted">Só outro usuário root pode alterar o perfil de uma conta root.</small>
                            @endif
                        </div>
                    @endif

                    @if(Auth::id() !== $user->id)
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="active" value="0">
                                <input type="checkbox" class="custom-control-input @error('active') is-invalid @enderror"
                                       id="active" name="active" value="1"
                                       @checked((int) old('active', $user->active ? 1 : 0) === 1)>
                                <label class="custom-control-label" for="active">Usuário ativo</label>
                            </div>
                            @error('active')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Usuários inativos não conseguem acessar o sistema.
                                @if($user->isRoot())
                                    Contas root só podem ser desativadas por outro usuário root.
                                @endif
                            </small>
                        </div>
                    @endif
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
