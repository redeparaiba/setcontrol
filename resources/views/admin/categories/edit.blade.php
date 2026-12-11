@extends('adminlte::page')

@section('title', 'Editar Categoria')

@section('content_header')
    <h1>Editar Categoria: {{ $category->name }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name">Nome *</label>
                                <input type="text" name="name" id="name" 
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="sort_order">Ordem</label>
                                <input type="number" name="sort_order" id="sort_order" 
                                       class="form-control" value="{{ old('sort_order', $category->sort_order) }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            @include('admin.categories.partials.icon-picker', [
                                'selectedIcon' => old('icon', $category->icon ?: 'fas fa-tag'),
                            ])
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="color">Cor</label>
                                <input type="color" name="color" id="color" 
                                       class="form-control" value="{{ old('color', $category->color ?? '#007bff') }}" 
                                       style="height: 38px;">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="active" 
                                   name="active" value="1" {{ old('active', $category->active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="active">Categoria Ativa</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
