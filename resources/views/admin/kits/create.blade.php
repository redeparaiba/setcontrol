@extends('adminlte::page')

@section('title', 'Novo Kit')

@section('content_header')
    <h1>Novo Kit</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('admin.kits.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Informações do Kit</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name">Nome *</label>
                                <input type="text" name="name" id="name" 
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Cor</label>
                                <input type="color" name="color" id="color" 
                                       class="form-control" value="{{ old('color', '#007bff') }}"
                                       style="height: 38px;">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição</label>
                        <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Disponível</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                                    <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="d-none d-md-inline">&nbsp;</label>
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" name="return_same_day" id="return_same_day" 
                                           class="custom-control-input" value="1"
                                           {{ old('return_same_day', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="return_same_day">
                                        Devolução obrigatória no mesmo dia
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Regras de Uso</label>
                        <textarea name="notes" id="notes" rows="4" class="form-control"
                                  placeholder="Informe as regras de uso deste kit...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Itens do Kit --}}
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">Itens do Kit</h3>
                </div>
                <div class="card-body">
                    <div id="kit-items">
                        <div class="row align-items-end mb-3 kit-item sc-kit-edit-equipment-row">
                            <div class="col-12 col-md-5 order-1 order-md-1 mb-2 mb-md-0">
                                <label class="d-md-none small font-weight-bold text-muted mb-1">Equipamento</label>
                                <select name="items[0][equipment_id]" class="form-control">
                                    <option value="">Selecione o equipamento...</option>
                                    @foreach($equipments as $equipment)
                                        <option value="{{ $equipment->id }}">
                                            {{ $equipment->name }}
                                            @if($equipment->category) ({{ $equipment->category->name }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2 order-2 order-md-2 mb-0">
                                <label class="d-md-none small font-weight-bold text-muted mb-1">Quantidade</label>
                                <input type="number" name="items[0][quantity]" class="form-control sc-kit-edit-qty-input"
                                       placeholder="Qtd." value="1" min="1" inputmode="numeric">
                            </div>
                            <div class="col-4 col-md-2 order-3 order-md-3 mb-0 mt-2 mt-md-0">
                                <div class="custom-control custom-checkbox custom-optional mt-md-2">
                                    <input type="checkbox" name="items[0][is_optional]"
                                           class="custom-control-input" id="optional_0" value="1">
                                    <label class="custom-control-label" for="optional_0">Opcional</label>
                                </div>
                            </div>
                            <div class="col-2 col-md-2 order-4 text-right order-md-4 mb-0">
                                <button type="button" class="btn btn-danger remove-item sc-kit-edit-remove-btn" title="Remover item da lista">
                                    <span class="d-md-inline"><i class="fas fa-times"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success d-md-inline-block" id="add-item">
                        <i class="fas fa-plus"></i> Adicionar Item
                    </button>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar
                    </button>
                    <a href="{{ route('admin.kits.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
let itemIndex = 1;

document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('kit-items');
    const divider = container.querySelectorAll('.kit-item').length > 0
        ? '<hr class="my-3 sc-kit-items-divider">'
        : '';
    const html = `
        <div class="row align-items-end mb-3 kit-item sc-kit-edit-equipment-row">
            <div class="col-12 col-md-5 order-1 order-md-1 mb-2 mb-md-0">
                <label class="d-md-none small font-weight-bold text-muted mb-1">Equipamento</label>
                <select name="items[${itemIndex}][equipment_id]" class="form-control">
                    <option value="">Selecione o equipamento...</option>
                    @foreach($equipments as $equipment)
                        <option value="{{ $equipment->id }}">
                            {{ $equipment->name }}
                            @if($equipment->category) ({{ $equipment->category->name }}) @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 order-2 order-md-2 mb-0">
                <label class="d-md-none small font-weight-bold text-muted mb-1">Quantidade</label>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control sc-kit-edit-qty-input"
                       placeholder="Qtd." value="1" min="1" inputmode="numeric">
            </div>
            <div class="col-4 col-md-2 order-3 order-md-3 mb-0 mt-2 mt-md-0">
                <div class="custom-control custom-checkbox custom-optional mt-md-2">
                    <input type="checkbox" name="items[${itemIndex}][is_optional]"
                           class="custom-control-input" id="optional_${itemIndex}" value="1">
                    <label class="custom-control-label" for="optional_${itemIndex}">Opcional</label>
                </div>
            </div>
            <div class="col-2 col-md-2 order-4 text-right order-md-4 mb-0">
                <button type="button" class="btn btn-danger remove-item sc-kit-edit-remove-btn" title="Remover item da lista">
                    <span class="d-md-inline"><i class="fas fa-times"></i></span>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', divider + html);
    itemIndex++;

    requestAnimationFrame(function () {
        var cw = document.querySelector('.content-wrapper');
        if (cw && cw.scrollHeight > cw.clientHeight) {
            cw.scrollTo({ top: cw.scrollHeight, behavior: 'smooth' });
            return;
        }
        var root = document.scrollingElement || document.documentElement;
        root.scrollTo({ top: root.scrollHeight, behavior: 'smooth' });
    });
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
        const item = e.target.closest('.kit-item');
        if (!item || document.querySelectorAll('.kit-item').length <= 1) {
            return;
        }
        const prev = item.previousElementSibling;
        const next = item.nextElementSibling;
        if (prev && prev.tagName === 'HR') {
            prev.remove();
        } else if (next && next.tagName === 'HR') {
            next.remove();
        }
        item.remove();
    }
});
</script>
@stop
