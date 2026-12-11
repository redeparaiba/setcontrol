@extends('adminlte::page')

@section('title', 'Meu Perfil')

@section('content_header')
    <h1>Meu Perfil</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-1"></i> Informações do Perfil
                </h3>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nome *</label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email"
                               class="form-control" 
                               value="{{ $user->email }}" readonly>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                    @if(session('status') === 'profile-updated')
                        <span class="text-success ml-3">
                            <i class="fas fa-check"></i> Perfil atualizado com sucesso!
                        </span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        @if(!auth()->user()->google_id)
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-lock mr-1"></i> Alterar Senha
                </h3>
            </div>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="current_password">Senha Atual *</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="current-password">
                            <div class="input-group-append">
                                <div class="input-group-text toggle-password" style="cursor:pointer"
                                     data-target="current_password" title="Exibir/ocultar senha">
                                    <span class="fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                        @error('current_password', 'updatePassword')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Nova Senha *</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="new-password">
                            <div class="input-group-append">
                                <div class="input-group-text toggle-password" style="cursor:pointer"
                                     data-target="password" title="Exibir/ocultar senha">
                                    <span class="fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                        @error('password', 'updatePassword')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Nova Senha *</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password">
                            <div class="input-group-append">
                                <div class="input-group-text toggle-password" style="cursor:pointer"
                                     data-target="password_confirmation" title="Exibir/ocultar senha">
                                    <span class="fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key"></i> Alterar Senha
                    </button>
                    @if(session('status') === 'password-updated')
                        <span class="text-success ml-3">
                            <i class="fas fa-check"></i> Senha alterada com sucesso!
                        </span>
                    @endif
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@stop
