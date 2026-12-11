@extends('adminlte::page')

@section('title', 'Nova Reserva')

@section('content_header')
    <h1>Nova Reserva</h1>
@stop

@section('content')
@php
    $resType       = old('reservable_type', $type ?? 'equipment');
    $oldItems      = old('items', []);
    $approvalKits  = \App\Models\Setting::get('require_approval_kits', false);
    $approvalItens = \App\Models\Setting::get('require_approval_itens', false);
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-plus mr-1"></i>
                    Dados da Reserva
                </h3>
            </div>
            <form action="{{ route('user.reservations.store') }}" method="POST" id="reservation-form">
                @csrf
                <div class="card-body">

                    {{-- Tipo da reserva --}}
                    <div class="form-group">
                        <label>Tipo da Reserva *</label>
                        <div class="btn-group btn-group-toggle w-100 sc-reservation-type-toggle" data-toggle="buttons">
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
                        @error('reservable_type')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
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

                    {{-- Datas --}}
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <div class="form-group">
                                <label for="start_date">Data/Hora de Início *</label>
                                <input type="datetime-local" name="start_date" id="start_date"
                                       class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date') }}"
                                       min="{{ date('Y-m-d\TH:i') }}" required>
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <div class="form-group">
                                <label for="end_date">Data/Hora de Término *</label>
                                <input type="datetime-local" name="end_date" id="end_date"
                                       class="form-control @error('end_date') is-invalid @enderror"
                                       value="{{ old('end_date') }}"
                                       min="{{ date('Y-m-d\TH:i') }}" required>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Observações --}}
                    <div class="form-group">
                        <label for="notes">Observações</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Seleção de Kit --}}
                    <div class="form-group" id="kit_select_group" style="{{ $resType !== 'kit' ? 'display:none' : '' }}">
                        <label for="kit_id">Selecione o Kit *</label>
                        <select name="kit_id" id="kit_id" class="form-control">
                            <option value="">Selecione...</option>
                            @foreach($kits as $kit)
                                <option value="{{ $kit->id }}"
                                        {{ old('kit_id', $resType === 'kit' ? $selectedItem?->id : null) == $kit->id ? 'selected' : '' }}>
                                    {{ $kit->name }} - {{ $kit->status_label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lista dinâmica de equipamentos --}}
                    <div id="equipment_items_section" style="{{ $resType !== 'equipment' ? 'display:none' : '' }}">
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
                                                            {{ $equipment->name }}
                                                            @if($equipment->category) ({{ $equipment->category->name }}) @endif
                                                            — Disponível: {{ $equipment->quantity }}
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
                                {{-- Primeira linha padrão quando tipo=equipamento --}}
                                @if($resType === 'equipment')
                                    <div class="equipment-item-row card card-body py-2 mb-2">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-md-7 mb-2 mb-md-0">
                                                <select name="items[0][equipment_id]"
                                                        class="form-control equipment-select" required>
                                                    <option value="">Selecione o equipamento...</option>
                                                    @foreach($equipments as $equipment)
                                                        <option value="{{ $equipment->id }}"
                                                                data-max="{{ $equipment->quantity }}"
                                                                {{ ($resType === 'equipment' && $selectedItem?->id == $equipment->id) ? 'selected' : '' }}>
                                                            {{ $equipment->name }}
                                                            @if($equipment->category) ({{ $equipment->category->name }}) @endif
                                                            — Disponível: {{ $equipment->quantity }}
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
                        <i class="fas fa-check"></i> Solicitar Reserva
                    </button>
                    <a href="{{ route('user.reservations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Painel Importante --}}
    <div class="col-lg-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Importante
                </h3>
            </div>
            <div class="card-body">
                <div id="info-approval-pending" style="display:none">
                    <p>
                        <i class="fas fa-hourglass-half text-warning"></i>
                        Após solicitar, sua reserva ficará pendente até aprovação.
                    </p>
                    <p>
                        <i class="fas fa-bell text-info"></i>
                        Você receberá uma notificação quando a reserva for aprovada.
                    </p>
                </div>
                <div id="info-approval-auto" style="display:none">
                    <p>
                        <i class="fas fa-check-circle text-success"></i>
                        Sua reserva será <strong>aprovada automaticamente</strong>.
                    </p>
                </div>
                <p>
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    Verifique a disponibilidade do item antes de solicitar.
                </p>
            </div>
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
                            {{ $equipment->name }}
                            @if($equipment->category) ({{ $equipment->category->name }}) @endif
                            — Disponível: {{ $equipment->quantity }}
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
    const approvalKits  = {{ $approvalKits ? 'true' : 'false' }};
    const approvalItens = {{ $approvalItens ? 'true' : 'false' }};

    const typeKit             = document.getElementById('type_kit');
    const typeEquipment       = document.getElementById('type_equipment');
    const kitGroup            = document.getElementById('kit_select_group');
    const itemsSection        = document.getElementById('equipment_items_section');
    const itemsContainer      = document.getElementById('items-container');
    const addItemBtn          = document.getElementById('add-item-btn');
    const template            = document.getElementById('item-row-template');
    const infoPending         = document.getElementById('info-approval-pending');
    const infoAuto            = document.getElementById('info-approval-auto');

    let itemIndex = itemsContainer.querySelectorAll('.equipment-item-row').length;

    // ── Painel "Importante" ──────────────────────────────────────────────
    function updateApprovalInfo() {
        const isKit     = typeKit.checked;
        const needsAppr = isKit ? approvalKits : approvalItens;
        infoPending.style.display = needsAppr ? 'block' : 'none';
        infoAuto.style.display    = needsAppr ? 'none'  : 'block';
    }

    // ── Visibilidade kit/equipamentos ────────────────────────────────────
    function updateVisibility() {
        const isKit = typeKit.checked;
        kitGroup.style.display   = isKit ? 'block' : 'none';
        itemsSection.style.display = isKit ? 'none' : 'block';

        // Habilitar/desabilitar required nos selects para não bloquear submit
        kitGroup.querySelectorAll('select').forEach(el => {
            el.required = isKit;
            el.disabled = !isKit;
        });
        itemsContainer.querySelectorAll('.equipment-select, .quantity-input').forEach(el => {
            el.disabled = isKit;
        });
        itemsContainer.querySelectorAll('.equipment-select').forEach(el => {
            el.required = !isKit;
        });

        updateApprovalInfo();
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
