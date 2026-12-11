@extends('adminlte::page')

@section('title', 'Nova Reserva')

@section('content_header')
    <h1>Nova Reserva</h1>
@stop

@section('content')
@php
    $resType  = old('reservable_type', 'equipment');
    $oldItems = old('items', []);
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.reservations.store') }}" method="POST" id="reservation-form">
                @csrf
                <div class="card-body">

                    {{-- Usuário --}}
                    <div class="form-group">
                        <label for="user_id">Usuário *</label>
                        <select name="user_id" id="user_id"
                                class="form-control @error('user_id') is-invalid @enderror" required>
                            <option value="">Selecione o usuário...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tipo de reserva --}}
                    <div class="form-group">
                        <label>Tipo de Reserva *</label>
                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                            <label class="btn btn-outline-primary {{ $resType === 'equipment' ? 'active' : '' }}">
                                <input type="radio" name="reservable_type" id="type_equipment" value="equipment"
                                    {{ $resType === 'equipment' ? 'checked' : '' }}>
                                <i class="fas fa-camera mr-1"></i>Equipamentos
                            </label>
                            <label class="btn btn-outline-primary {{ $resType === 'kit' ? 'active' : '' }}">
                                <input type="radio" name="reservable_type" id="type_kit" value="kit"
                                    {{ $resType === 'kit' ? 'checked' : '' }}>
                                <i class="fas fa-box mr-1"></i>Kits
                            </label>
                        </div>
                    </div>

                    {{-- Setor e finalidade --}}
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <div class="form-group">
                                <label for="department">Setor Solicitante *</label>
                                <select name="department" id="department"
                                        class="form-control @error('department') is-invalid @enderror" required>
                                    <option value="">Selecione o setor...</option>
                                    @foreach($sectors as $sector)
                                        <option value="{{ $sector->name }}"
                                                {{ old('department') == $sector->name ? 'selected' : '' }}>
                                            {{ $sector->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <div class="form-group">
                                <label for="purpose">Finalidade *</label>
                                <input type="text" name="purpose" id="purpose"
                                       class="form-control @error('purpose') is-invalid @enderror"
                                       value="{{ old('purpose') }}">
                                @error('purpose')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Data/Hora Início *</label>
                                <input type="datetime-local" name="start_date" id="start_date"
                                       class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">Data/Hora Fim *</label>
                                <input type="datetime-local" name="end_date" id="end_date"
                                       class="form-control @error('end_date') is-invalid @enderror"
                                       value="{{ old('end_date') }}" required>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Observações</label>
                        <textarea name="notes" id="notes" rows="2"
                                  class="form-control">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Seleção de Kit --}}
                    <div class="form-group" id="kit-select"
                         style="{{ $resType !== 'kit' ? 'display:none' : '' }}">
                        <label for="kit_id">Kit *</label>
                        <select name="kit_id" id="kit_id" class="form-control">
                            <option value="">Selecione o kit...</option>
                            @foreach($kits as $kit)
                                <option value="{{ $kit->id }}"
                                        {{ old('kit_id') == $kit->id ? 'selected' : '' }}>
                                    {{ $kit->name }} ({{ $kit->status_label }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lista dinâmica de equipamentos --}}
                    <div id="equipment_items_section"
                         style="{{ $resType !== 'equipment' ? 'display:none' : '' }}">
                        <hr>
                        <label class="d-block font-weight-bold mb-2">
                            <i class="fas fa-camera mr-1"></i> Equipamentos *
                        </label>

                        @error('items')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror

                        <div id="items-container">
                            @if($resType === 'equipment' && count($oldItems))
                                @foreach($oldItems as $idx => $oldItem)
                                    <div class="equipment-item-row card card-body py-2 mb-2">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-md-7 mb-2 mb-md-0">
                                                <select name="items[{{ $idx }}][equipment_id]"
                                                        class="form-control equipment-select" required>
                                                    <option value="">Selecione o equipamento...</option>
                                                    @foreach($equipments as $equipment)
                                                        <option value="{{ $equipment->id }}"
                                                                data-max="{{ $equipment->quantity }}"
                                                                {{ ($oldItem['equipment_id'] ?? null) == $equipment->id ? 'selected' : '' }}>
                                                            {{ $equipment->name }} — {{ $equipment->category?->name }}
                                                            ({{ $equipment->status_label }}) — Disponível: {{ $equipment->quantity }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error("items.{$idx}.equipment_id")
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-8 col-md-3 mb-2 mb-md-0">
                                                <input type="number"
                                                       name="items[{{ $idx }}][quantity]"
                                                       class="form-control quantity-input"
                                                       value="{{ $oldItem['quantity'] ?? 1 }}"
                                                       min="1" max="9999" placeholder="Qtd">
                                                @error("items.{$idx}.quantity")
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-4 col-md-2 text-right">
                                                <button type="button"
                                                        class="btn btn-sm btn-danger remove-item-btn"
                                                        title="Remover">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                @if($resType === 'equipment')
                                    <div class="equipment-item-row card card-body py-2 mb-2">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-md-7 mb-2 mb-md-0">
                                                <select name="items[0][equipment_id]"
                                                        class="form-control equipment-select" required>
                                                    <option value="">Selecione o equipamento...</option>
                                                    @foreach($equipments as $equipment)
                                                        <option value="{{ $equipment->id }}"
                                                                data-max="{{ $equipment->quantity }}">
                                                            {{ $equipment->name }} — {{ $equipment->category?->name }}
                                                            ({{ $equipment->status_label }}) — Disponível: {{ $equipment->quantity }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-8 col-md-3 mb-2 mb-md-0">
                                                <input type="number"
                                                       name="items[0][quantity]"
                                                       class="form-control quantity-input"
                                                       value="1" min="1" max="9999" placeholder="Qtd">
                                            </div>
                                            <div class="col-4 col-md-2 text-right">
                                                <button type="button"
                                                        class="btn btn-sm btn-danger remove-item-btn"
                                                        title="Remover">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <button type="button" id="add-item-btn" class="btn btn-info mt-1">
                            <i class="fas fa-plus mr-1"></i> Adicionar
                        </button>
                    </div>

                    @error('reservable_id')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror

                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Criar Reserva
                    </button>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Template oculto para novas linhas de equipamento --}}
<template id="item-row-template">
    <div class="equipment-item-row card card-body py-2 mb-2">
        <div class="row align-items-center">
            <div class="col-12 col-md-7 mb-2 mb-md-0">
                <select name="items[__IDX__][equipment_id]"
                        class="form-control equipment-select" required>
                    <option value="">Selecione o equipamento...</option>
                    @foreach($equipments as $equipment)
                        <option value="{{ $equipment->id }}"
                                data-max="{{ $equipment->quantity }}">
                            {{ $equipment->name }} — {{ $equipment->category?->name }}
                            ({{ $equipment->status_label }}) — Disponível: {{ $equipment->quantity }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-8 col-md-3 mb-2 mb-md-0">
                <input type="number"
                       name="items[__IDX__][quantity]"
                       class="form-control quantity-input"
                       value="1" min="1" max="9999" placeholder="Qtd">
            </div>
            <div class="col-4 col-md-2 text-right">
                <button type="button"
                        class="btn btn-sm btn-danger remove-item-btn"
                        title="Remover">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</template>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeKit         = document.getElementById('type_kit');
    const typeEquipment   = document.getElementById('type_equipment');
    const kitSelect       = document.getElementById('kit-select');
    const itemsSection    = document.getElementById('equipment_items_section');
    const itemsContainer  = document.getElementById('items-container');
    const addItemBtn      = document.getElementById('add-item-btn');
    const template        = document.getElementById('item-row-template');

    let itemIndex = itemsContainer.querySelectorAll('.equipment-item-row').length;

    // ── Visibilidade kit/equipamentos ────────────────────────────────────
    function updateVisibility() {
        const isKit = typeKit.checked;
        kitSelect.style.display    = isKit ? 'block' : 'none';
        itemsSection.style.display = isKit ? 'none'  : 'block';

        kitSelect.querySelectorAll('select').forEach(el => {
            el.required = isKit;
            el.disabled = !isKit;
        });
        itemsContainer.querySelectorAll('.equipment-select, .quantity-input').forEach(el => {
            el.disabled = isKit;
        });
        itemsContainer.querySelectorAll('.equipment-select').forEach(el => {
            el.required = !isKit;
        });
    }

    // ── Atualizar max da quantidade ao trocar equipamento ────────────────
    function bindEquipmentSelectEvents(row) {
        const sel = row.querySelector('.equipment-select');
        const qty = row.querySelector('.quantity-input');
        if (!sel || !qty) return;

        sel.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const maxVal   = parseInt(selected.getAttribute('data-max') || '9999', 10);
            qty.max = maxVal > 0 ? maxVal : 9999;
            if (parseInt(qty.value, 10) > maxVal) qty.value = maxVal;
        });
    }

    // ── Botão remover ────────────────────────────────────────────────────
    function bindRemoveBtn(row) {
        row.querySelector('.remove-item-btn')?.addEventListener('click', function () {
            if (itemsContainer.querySelectorAll('.equipment-item-row').length > 1) {
                row.remove();
                reindexRows();
            }
        });
    }

    // ── Re-indexar names após remoção ────────────────────────────────────
    function reindexRows() {
        itemsContainer.querySelectorAll('.equipment-item-row').forEach(function (row, idx) {
            row.querySelector('.equipment-select').name = 'items[' + idx + '][equipment_id]';
            row.querySelector('.quantity-input').name   = 'items[' + idx + '][quantity]';
        });
        itemIndex = itemsContainer.querySelectorAll('.equipment-item-row').length;
    }

    // ── Adicionar nova linha ─────────────────────────────────────────────
    addItemBtn.addEventListener('click', function () {
        const clone = template.content.cloneNode(true);
        const row   = clone.querySelector('.equipment-item-row');

        row.querySelectorAll('[name]').forEach(function (el) {
            el.name = el.name.replace('__IDX__', itemIndex);
        });

        itemIndex++;
        bindEquipmentSelectEvents(row);
        bindRemoveBtn(row);
        itemsContainer.appendChild(row);
    });

    // ── Init: vincular eventos nas linhas existentes ─────────────────────
    itemsContainer.querySelectorAll('.equipment-item-row').forEach(function (row) {
        bindEquipmentSelectEvents(row);
        bindRemoveBtn(row);
    });

    typeKit.addEventListener('change', updateVisibility);
    typeEquipment.addEventListener('change', updateVisibility);

    updateVisibility();
});
</script>
@stop
