@extends('adminlte::auth.login')

@section('auth_header', 'Acesso Negado')

@section('auth_body')
    <div class="text-center">
        <i class="fas fa-ban fa-3x text-danger mb-3"></i>
        <p>
            O e-mail <strong>{{ session('email', 'informado') }}</strong> não pertence
            a um domínio autorizado para acessar este sistema.
        </p>
        <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-3">
            <i class="fas fa-arrow-left mr-1"></i> Voltar ao Login
        </a>
    </div>
@stop
