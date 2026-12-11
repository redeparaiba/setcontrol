@extends('adminlte::page')

@section('title', 'Kits')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Kits de Equipamentos</h1>
        <a href="{{ route('admin.kits.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Kit
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form action="" method="GET" class="row align-items-md-center sc-card-header-filters">
            <div class="col-12 col-md-4 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control"
                       placeholder="Buscar por nome ou cor..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-3 mb-2 mb-md-0">
                <select name="status" class="form-control">
                    <option value="">Todos os status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                    <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reservado</option>
                    <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>Em Uso</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mb-2 mb-md-0">
                <button type="submit" class="btn btn-info w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
            <div class="col-12 col-md-3 text-md-right mb-0 d-flex align-items-center justify-content-md-end">
                <span class="text-muted mb-0">{{ $kits->total() }} kit(s)</span>
            </div>
        </form>
    </div>
    <div class="card-body">
        @if($kits->count() > 0)
        <div class="row">
            @foreach($kits as $kit)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100" style="border-left: 5px solid {{ $kit->color ?? '#007bff' }};">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-box mr-1" style="color: {{ $kit->color ?? '#007bff' }};"></i>
                            {{ $kit->name }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Status:</strong>
                            <span class="badge badge-{{ $kit->status_color }}">
                                {{ $kit->status_label }}
                            </span>
                        </p>
                        <p><strong>Itens:</strong> {{ $kit->equipments->count() }} equipamentos</p>
                        <p class="text-muted small">
                            {{ Str::limit($kit->description, 80) ?? 'Sem descrição' }}
                        </p>
                        @if($kit->return_same_day)
                            <span class="badge badge-warning">Devolução mesmo dia</span>
                        @endif
                    </div>
                    <div class="card-footer sc-kit-index-card-footer">
                        <a href="{{ route('admin.kits.show', $kit) }}" class="btn btn-info btn-sm sc-kit-index-footer-btn">
                            <i class="fas fa-eye mr-1"></i> Ver detalhes
                        </a>
                        <a href="{{ route('admin.kits.edit', $kit) }}" class="btn btn-primary btn-sm sc-kit-index-footer-btn">
                            <i class="fas fa-edit mr-1"></i> Editar
                        </a>
                        <div class="sc-kit-index-footer-delete-form mb-0">
                            <button type="button" class="btn btn-danger btn-sm sc-kit-index-footer-btn"
                                    data-toggle="modal" data-target="#deleteKitModal"
                                    data-action="{{ route('admin.kits.destroy', $kit) }}"
                                    data-name="{{ $kit->name }}">
                                <i class="fas fa-trash mr-1"></i> Excluir
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        {{ $kits->links() }}
        @else
        <div class="text-center text-muted py-5">
            <i class="fas fa-box-open fa-4x mb-3"></i>
            <p>Nenhum kit encontrado.</p>
            <a href="{{ route('admin.kits.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Criar primeiro kit
            </a>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="deleteKitModal" tabindex="-1" aria-labelledby="deleteKitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="deleteKitModalLabel">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Excluir kit
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Tem certeza que deseja <strong>excluir</strong> o kit abaixo?</p>
                <p class="mb-0"><strong id="deleteKitName"></strong></p>
                <p class="text-muted small mb-0 mt-2">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer sc-modal-footer-split">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <form id="deleteKitForm" method="POST" class="d-inline">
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
$('#deleteKitModal').on('show.bs.modal', function (e) {
    var btn = $(e.relatedTarget);
    $('#deleteKitForm').attr('action', btn.data('action'));
    $('#deleteKitName').text(btn.data('name'));
});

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
