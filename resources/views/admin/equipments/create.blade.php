@extends('adminlte::page')

@section('title', 'Novo Equipamento')

@section('content_header')
    <h1>Novo Equipamento</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.equipments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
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
                    </div>

                    <div class="form-group">
                        <label for="description">Descrição</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="category_id">Categoria</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">Selecione...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="serial_number">Número de Série</label>
                                <input type="text" name="serial_number" id="serial_number" 
                                       class="form-control" value="{{ old('serial_number') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Disponível</option>
                                    <option value="reserved" {{ old('status') == 'reserved' ? 'selected' : '' }}>Reservado</option>
                                    <option value="in_use" {{ old('status') == 'in_use' ? 'selected' : '' }}>Em Uso</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                                    <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand">Marca</label>
                                <input type="text" name="brand" id="brand" 
                                       class="form-control" value="{{ old('brand') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Modelo</label>
                                <input type="text" name="model" id="model" 
                                       class="form-control" value="{{ old('model') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity">Quantidade</label>
                                <input type="number" name="quantity" id="quantity" 
                                       class="form-control" value="{{ old('quantity', 1) }}" min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="acquisition_date">Data de Aquisição</label>
                                <input type="date" name="acquisition_date" id="acquisition_date" 
                                       class="form-control" value="{{ old('acquisition_date') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="warranty_until">Garantia Até</label>
                                <input type="date" name="warranty_until" id="warranty_until" 
                                       class="form-control" value="{{ old('warranty_until') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="photo" class="d-block font-weight-bold">Foto do equipamento</label>
                        <p class="text-muted small mb-2">Opcional. Ajuda a identificar o item nas listagens.</p>
                        <div class="sc-equipment-photo-upload border rounded p-3">
                            <div class="d-flex flex-column flex-md-row align-items-md-start">
                                <div id="photo-preview-wrap" class="d-none flex-shrink-0 text-center mb-3 mb-md-0 mr-md-3">
                                    <img id="photo-preview-img" src="" alt="Pré-visualização da foto" class="img-thumbnail sc-equipment-photo-preview-img">
                                </div>
                                <div class="flex-grow-1 w-100" style="min-width: 0;">
                                    <div class="custom-file">
                                        <input type="file"
                                               name="photo"
                                               id="photo"
                                               class="custom-file-input @error('photo') is-invalid @enderror"
                                               accept="image/jpeg,image/png,.jpg,.jpeg,.png">
                                        <label class="custom-file-label text-truncate" for="photo" data-browse="Procurar">Escolher arquivo…</label>
                                        @error('photo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center mt-2 small text-muted sc-equipment-photo-hints">
                                        <span class="mr-2 mb-1"><i class="fas fa-image text-primary mr-1"></i>JPG ou PNG</span>
                                        <span class="mr-2 mb-1 d-none d-sm-inline">·</span>
                                        <span class="mb-1"><i class="fas fa-database text-secondary mr-1"></i>até 2&nbsp;MB</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Observações</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="card-footer sc-mobile-sticky-actions text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar
                    </button>
                    <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
(function () {
    var input = document.getElementById('photo');
    if (!input) return;
    var label = input.nextElementSibling;
    var wrap = document.getElementById('photo-preview-wrap');
    var img = document.getElementById('photo-preview-img');
    var defaultLabel = 'Escolher arquivo…';

    input.addEventListener('change', function () {
        var file = this.files && this.files[0];
        if (!label) return;
        if (file) {
            label.textContent = file.name;
            if (file.type.indexOf('image/') === 0 && wrap && img) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    wrap.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        } else {
            label.textContent = defaultLabel;
            if (wrap) wrap.classList.add('d-none');
            if (img) img.removeAttribute('src');
        }
    });
})();
</script>
@stop
