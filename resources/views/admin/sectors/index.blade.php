@extends('adminlte::page')

@section('title', 'Setores')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Setores</h1>
        <a href="{{ route('admin.sectors.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Setor
        </a>
    </div>
@stop

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        @if($sectors->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 sc-sector-index-table">
                    <thead>
                        <tr>
                            <th class="align-middle">Nome</th>
                            <th class="align-middle d-none d-md-table-cell">Descrição</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle text-right sc-sector-index-actions-heading" style="min-width: 7.5rem;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sectors as $sector)
                            <tr>
                                <td class="align-middle"><strong>{{ $sector->name }}</strong></td>
                                <td class="align-middle d-none d-md-table-cell text-break">
                                    {{ Str::limit($sector->description, 50) ?? '-' }}
                                </td>
                                <td class="align-middle">
                                    @if($sector->is_active)
                                        <span class="badge badge-success">Ativo</span>
                                    @else
                                        <span class="badge badge-danger">Inativo</span>
                                    @endif
                                </td>
                                <td class="align-middle sc-sector-index-actions text-right">
                                    <div class="d-inline-flex flex-nowrap align-items-center justify-content-end">
                                        <a href="{{ route('admin.sectors.edit', $sector) }}"
                                           class="btn btn-sm btn-primary mr-1" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" title="Excluir"
                                                data-toggle="modal" data-target="#deleteSectorModal"
                                                data-action="{{ route('admin.sectors.destroy', $sector) }}"
                                                data-name="{{ $sector->name }}">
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
            <div class="p-4 text-center text-muted">
                <i class="fas fa-building fa-3x mb-3"></i>
                <p>Nenhum setor cadastrado.</p>
                <a href="{{ route('admin.sectors.create') }}">Criar primeiro setor</a>
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="deleteSectorModal" tabindex="-1" aria-labelledby="deleteSectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="deleteSectorModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Excluir setor
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Tem certeza que deseja <strong>excluir</strong> o setor abaixo?</p>
                <p class="mb-0"><strong id="deleteSectorName"></strong></p>
                <p class="text-muted small mb-0 mt-2">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deleteSectorForm" method="POST" class="d-inline">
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
$('#deleteSectorModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deleteSectorForm').attr('action', btn.data('action'));
    $('#deleteSectorName').text(btn.data('name'));
});
</script>
@stop
