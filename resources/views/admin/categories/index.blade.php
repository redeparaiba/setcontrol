@extends('adminlte::page')

@section('title', 'Categorias')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Categorias</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Categoria
        </a>
    </div>
@stop

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 sc-category-index-table">
                    <thead>
                        <tr>
                            <th class="align-middle">Nome</th>
                            <th class="align-middle d-none d-md-table-cell">Slug</th>
                            <th class="align-middle d-none d-md-table-cell">Ícone</th>
                            <th class="align-middle d-none d-md-table-cell">Equipamentos</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle d-none d-md-table-cell">Ordem</th>
                            <th class="align-middle text-right sc-category-index-actions-heading" style="min-width: 7.5rem;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td class="align-middle text-break">
                                    @if($category->color)
                                        <span class="badge" style="background-color: {{ $category->color }}; color: #fff;">
                                            @if($category->icon)
                                                <i class="{{ $category->icon }}"></i>
                                            @endif
                                            {{ $category->name }}
                                        </span>
                                    @else
                                        @if($category->icon)
                                            <i class="{{ $category->icon }}"></i>
                                        @endif
                                        {{ $category->name }}
                                    @endif
                                </td>
                                <td class="align-middle d-none d-md-table-cell"><code class="text-break">{{ $category->slug }}</code></td>
                                <td class="align-middle d-none d-md-table-cell text-break">
                                    @if($category->icon)
                                        <i class="{{ $category->icon }}"></i> {{ $category->icon }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="align-middle d-none d-md-table-cell">
                                    <span class="badge badge-info">
                                        {{ $category->equipments_count ?? $category->equipments->count() }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    @if($category->active)
                                        <span class="badge badge-success">Ativo</span>
                                    @else
                                        <span class="badge badge-danger">Inativo</span>
                                    @endif
                                </td>
                                <td class="align-middle d-none d-md-table-cell">{{ $category->sort_order }}</td>
                                <td class="align-middle sc-category-index-actions text-right">
                                    <div class="d-inline-flex flex-nowrap align-items-center justify-content-end">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="btn btn-sm btn-primary mr-1" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Excluir"
                                                data-toggle="modal" data-target="#deleteCategoryModal"
                                                data-action="{{ route('admin.categories.destroy', $category) }}"
                                                data-name="{{ $category->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 alert alert-info m-0 rounded-0 border-0">
                <i class="fas fa-info-circle"></i> Nenhuma categoria cadastrada.
                <a href="{{ route('admin.categories.create') }}">Criar primeira categoria</a>
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="deleteCategoryModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Excluir categoria
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Tem certeza que deseja <strong>excluir</strong> a categoria abaixo?</p>
                <p class="mb-0"><strong id="deleteCategoryName"></strong></p>
                <p class="text-muted small mb-0 mt-2">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deleteCategoryForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Sim, excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$('#deleteCategoryModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deleteCategoryForm').attr('action', btn.data('action'));
    $('#deleteCategoryName').text(btn.data('name'));
});
</script>
@stop
