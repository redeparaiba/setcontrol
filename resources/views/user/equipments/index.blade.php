@extends('adminlte::page')

@section('title', 'Equipamentos')

@section('content_header')
    <h1>Equipamentos</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-video mr-1"></i>
            Lista de Equipamentos
        </h3>
    </div>
    <div class="card-body">
        {{-- Filtros --}}
        <form action="" method="GET" class="mb-4">
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Buscar por nome, marca, modelo..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <select name="category" class="form-control">
                            <option value="">Todas as categorias</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="">Todos os status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>
                                Disponível
                            </option>
                            <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>
                                Reservado
                            </option>
                            <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>
                                Em Uso
                            </option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                                Em Manutenção
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>

        @if($equipments->count() > 0)
        <div class="row">
            @foreach($equipments as $equipment)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-video mr-1 text-info"></i>
                            {{ $equipment->name }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-1">
                            <strong>Código:</strong> {{ $equipment->id }}
                        </p>

                        @if($equipment->category)
                        <p>
                            <span class="badge" style="background-color: {{ $equipment->category->color ?? '#6c757d' }}; color: white;">
                                {{ $equipment->category->name }}
                            </span>
                        </p>
                        @endif

                        <p class="text-muted small mb-2">
                            {{ Str::limit($equipment->description, 80) ?? 'Sem descrição' }}
                        </p>

                        <p class="mb-1">
                            <strong>Marca:</strong> {{ $equipment->brand ?? '-' }}
                        </p>
                        <p class="mb-1">
                            <strong>Modelo:</strong> {{ $equipment->model ?? '-' }}
                        </p>
                        <p>
                            <strong>Status:</strong>
                            <span class="badge badge-{{ $equipment->status_color }}">
                                {{ $equipment->status_label }}
                            </span>
                        </p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('user.equipments.show', $equipment) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Ver Detalhes
                        </a>
                        @if($equipment->isAvailable())
                        <a href="{{ route('user.reservations.create', ['type' => 'equipment', 'item' => $equipment->id]) }}" 
                           class="btn btn-success btn-sm">
                            <i class="fas fa-calendar-plus"></i> Reservar
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $equipments->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-video-slash fa-4x mb-3"></i>
            <p>Nenhum equipamento encontrado.</p>
        </div>
        @endif
    </div>
</div>
@stop
