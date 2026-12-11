@extends('adminlte::page')

@section('title', 'Equipamentos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Equipamentos</h1>
        <a href="{{ route('admin.equipments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Equipamento
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header" style="background-color: var(--sc-ink-50);">
        <form action="" method="GET" class="row align-items-center sc-card-header-filters">
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="background:transparent; border-right:0; border-color:var(--sc-ink-200); border-radius: var(--sc-radius-md) 0 0 var(--sc-radius-md);">
                            <i class="fas fa-search" style="color:var(--sc-ink-300); font-size:12px;"></i>
                        </span>
                    </div>
                    <input type="text" name="search" class="form-control" style="border-left:0;"
                           placeholder="Buscar equipamento..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="category" class="form-control">
                    <option value="">Categoria</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <select name="status" class="form-control">
                    <option value="">Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                    <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reservado</option>
                    <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>Em Uso</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search mr-1"></i> Filtrar
                </button>
            </div>
            <div class="col-12 col-md-3 text-md-right">
                <span class="text-muted" style="font-size:13px;">
                    <i class="fas fa-cube mr-1" style="opacity:0.5;"></i>
                    {{ $equipments->total() }} equipamento(s)
                </span>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped table-hover table-rows-navigate">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-lg-table-cell">Categoria</th>
                    <th class="d-none d-lg-table-cell">Marca/Modelo</th>
                    <th>Status</th>
                    <th class="text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $equipment)
                <tr data-url="{{ route('admin.equipments.show', $equipment) }}">
                    <td>
                        <strong>{{ $equipment->name }}</strong>
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @if($equipment->category)
                            <span class="badge" style="background-color: {{ $equipment->category->color ?? '#6c757d' }}; color: white;">
                                {{ $equipment->category->name }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $equipment->brand }} {{ $equipment->model }}</td>
                    <td>
                        <span class="badge badge-{{ $equipment->status_color }}">
                            {{ $equipment->status_label }}
                        </span>
                    </td>
                    <td class="text-right text-nowrap">
                        <a href="{{ route('admin.equipments.edit', $equipment) }}" class="btn btn-sm btn-primary" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger" title="Excluir"
                                data-toggle="modal" data-target="#deleteEquipmentModal"
                                data-action="{{ route('admin.equipments.destroy', $equipment) }}"
                                data-name="{{ $equipment->name }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Nenhum equipamento encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    @if($equipments->hasPages())
    <div class="card-footer">
        {{ $equipments->links() }}
    </div>
    @endif
</div>

<div class="modal fade" id="deleteEquipmentModal" tabindex="-1" aria-labelledby="deleteEquipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid var(--sc-red-100);">
                <h5 class="modal-title" id="deleteEquipmentModalLabel" style="color: var(--sc-red-600);">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Excluir equipamento
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div style="width:56px; height:56px; border-radius:50%; background:var(--sc-red-100); display:inline-flex; align-items:center; justify-content:center;">
                        <i class="fas fa-trash" style="color:var(--sc-red-600); font-size:1.2rem;"></i>
                    </div>
                </div>
                <p class="mb-2 text-center">Tem certeza que deseja <strong>excluir</strong> o equipamento abaixo?</p>
                <p class="mb-0 text-center" style="font-size: 1.05rem;"><strong id="deleteEquipmentName"></strong></p>
                <p class="text-muted small mb-0 mt-2 text-center">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deleteEquipmentForm" method="POST" class="d-inline">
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
$('#deleteEquipmentModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deleteEquipmentForm').attr('action', btn.data('action'));
    $('#deleteEquipmentName').text(btn.data('name'));
});

@if(session('success'))
Swal.fire({ icon: 'success', title: 'Sucesso', text: @json(session('success')), timer: 3000, showConfirmButton: false });
@endif

@if(session('error'))
Swal.fire({ icon: 'error', title: 'Não foi possível excluir', text: @json(session('error')) });
@endif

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
