@extends('adminlte::page')

@section('title', 'Kits')

@section('content_header')
    <h1>Kits de Equipamentos</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-box mr-1"></i>
            Kits Disponíveis
        </h3>
        <div class="card-tools">
            <form action="" method="GET" class="form-inline">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Buscar..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        @if($kits->count() > 0)
        <div class="row">
            @foreach($kits as $kit)
            <div class="col-lg-4 col-md-6 mb-4">
                @include('user.kits.kit-card', ['kit' => $kit])
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $kits->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-box-open fa-4x mb-3"></i>
            <p>Nenhum kit encontrado.</p>
        </div>
        @endif
    </div>
</div>
@stop
