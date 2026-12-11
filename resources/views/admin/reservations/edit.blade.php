@extends('adminlte::page')

@section('title', 'Editar Reserva')

@section('content_header')
    <h1>Editar Reserva #{{ $reservation->id }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <form action="{{ route('admin.reservations.update', $reservation) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Usuário</label>
                        <input type="text" class="form-control" value="{{ $reservation->user->name }} ({{ $reservation->user->email }})" disabled>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Data/Hora Início *</label>
                                <input type="datetime-local" name="start_date" id="start_date" 
                                       class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date', $reservation->start_date->format('Y-m-d\TH:i')) }}" required>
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
                                       value="{{ old('end_date', $reservation->end_date->format('Y-m-d\TH:i')) }}" required>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="purpose">Finalidade *</label>
                        <textarea name="purpose" id="purpose" rows="3" 
                                  class="form-control @error('purpose') is-invalid @enderror" 
                                  required>{{ old('purpose', $reservation->purpose) }}</textarea>
                        @error('purpose')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="notes">Observações</label>
                        <textarea name="notes" id="notes" rows="2" 
                                  class="form-control">{{ old('notes', $reservation->notes) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" {{ old('status', $reservation->status->value) === 'pending' ? 'selected' : '' }}>Pendente</option>
                            <option value="confirmed" {{ old('status', $reservation->status->value) === 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                            <option value="in_use" {{ old('status', $reservation->status->value) === 'in_use' ? 'selected' : '' }}>Em uso</option>
                            <option value="completed" {{ old('status', $reservation->status->value) === 'completed' ? 'selected' : '' }}>Concluída</option>
                            <option value="cancelled" {{ old('status', $reservation->status->value) === 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>
                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>

        {{-- Card: Itens Reservados (somente leitura) --}}
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list mr-1"></i> Itens Reservados
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">Somente leitura</span>
                </div>
            </div>
            <div class="card-body p-0">
                @if($reservation->isKitReservation())
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <i class="fas fa-box text-info mr-1"></i>
                                    {{ $reservation->reservable?->name ?? 'Kit' }}
                                </th>
                                <th class="text-center" style="width:100px">Qtd.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservation->reservable?->equipments ?? [] as $kitEquipment)
                                <tr>
                                    <td>
                                        <i class="fas fa-camera text-secondary mr-1"></i>
                                        {{ $kitEquipment->name }}
                                    </td>
                                    <td class="text-center">{{ $kitEquipment->pivot->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Kit sem itens cadastrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Equipamento</th>
                                <th class="text-center" style="width:100px">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservation->items as $item)
                                <tr>
                                    <td>
                                        <i class="fas fa-camera text-secondary mr-1"></i>
                                        {{ $item->equipment?->name ?? 'N/A' }}
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Nenhum item registrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@stop
