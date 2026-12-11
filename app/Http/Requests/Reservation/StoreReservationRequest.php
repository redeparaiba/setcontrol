<?php

namespace App\Http\Requests\Reservation;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\ReservationService;
use Illuminate\Validation\Rule;
use App\Models\Reservation;
use App\Models\Equipment;
use App\Models\Setting;
use Carbon\Carbon;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];
        $type  = $this->input('reservable_type');

        if ($type === Reservation::RESERVABLE_EQUIPMENT) {
            // reservable_id vem do primeiro item da lista dinâmica
            $firstItemEquipmentId = $this->input('items.0.equipment_id');
            if ($firstItemEquipmentId && ! $this->filled('reservable_id')) {
                $merge['reservable_id'] = $firstItemEquipmentId;
            }
        } elseif ($type === Reservation::RESERVABLE_KIT) {
            if ($this->filled('kit_id') && ! $this->filled('reservable_id')) {
                $merge['reservable_id'] = $this->input('kit_id');
            }

            // Garante que dados residuais de equipamentos não contaminem a validação do kit.
            // O form pode enviar items[*][quantity] mesmo com a seção de equipamentos oculta.
            $this->request->remove('items');
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        $type = $this->input('reservable_type');

        $rules = [
            'reservable_type' => ['required', 'string', Rule::in([Reservation::RESERVABLE_KIT, Reservation::RESERVABLE_EQUIPMENT])],
            'reservable_id'   => 'required|integer',
            'department'      => 'required|string|max:100',
            'purpose'         => 'nullable|string|max:500',
            'start_date'      => 'required|date|after_or_equal:now',
            'end_date'        => 'required|date|after_or_equal:start_date',
            'notes'           => 'nullable|string|max:1000',
        ];

        if ($type === Reservation::RESERVABLE_EQUIPMENT) {
            $rules['items']                      = 'required|array|min:1';
            $rules['items.*.equipment_id']       = 'required|exists:equipments,id';
            $rules['items.*.quantity']           = 'nullable|integer|min:1';
            $rules['items.*.selected_options']   = 'nullable|array';
            $rules['items.*.notes']              = 'nullable|string|max:500';
        }
        // Para kit: sem regras de items — o campo foi removido em prepareForValidation()

        if ($this->user()->canAccessAdmin()) {
            $rules['user_id'] = ['required', 'integer', 'exists:users,id'];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->any()) {
                return;
            }

            $advanceDays = (int) Setting::get('reservation_advance_days', 30);
            if ($this->start_date && Carbon::parse($this->start_date)->gt(now()->addDays($advanceDays))) {
                $validator->errors()->add('start_date', "A reserva não pode ser feita com mais de {$advanceDays} dias de antecedência.");
            }

            $maxHours = (int) Setting::get('reservation_max_duration', 72);
            if ($this->start_date && $this->end_date) {
                $duration = Carbon::parse($this->start_date)->diffInHours(Carbon::parse($this->end_date));
                if ($duration > $maxHours) {
                    $validator->errors()->add('end_date', "A duração da reserva não pode exceder {$maxHours} horas.");
                }
            }

            if ($validator->errors()->any()) {
                return;
            }

            // Valida quantidade solicitada vs estoque disponível
            $type = $this->input('reservable_type');
            if ($type === Reservation::RESERVABLE_EQUIPMENT) {
                foreach ((array) $this->input('items', []) as $idx => $item) {
                    $equipmentId = $item['equipment_id'] ?? null;
                    $qty         = (int) ($item['quantity'] ?? 1);

                    if (! $equipmentId) {
                        continue;
                    }

                    $equipment = Equipment::find($equipmentId);
                    if ($equipment && $qty > $equipment->quantity) {
                        $validator->errors()->add(
                            "items.{$idx}.quantity",
                            "Quantidade solicitada ({$qty}) excede o estoque disponível ({$equipment->quantity}) de \"{$equipment->name}\"."
                        );
                    }
                }

                if ($validator->errors()->any()) {
                    return;
                }
            }

            // Para equipamentos bulk (quantity > 1), a disponibilidade é controlada pela
            // quantidade em estoque (já validada acima). O check de sobreposição de período
            // só é necessário para equipamentos únicos (quantity = 1) e para kits.
            $skipPeriodCheck = false;

            if ($this->input('reservable_type') === Reservation::RESERVABLE_EQUIPMENT) {
                $equipment = Equipment::find($this->reservable_id);
                if ($equipment && $equipment->quantity > 1) {
                    $skipPeriodCheck = true;
                }
            }

            if (! $skipPeriodCheck) {
                $service = app(ReservationService::class);

                $isAvailable = $service->checkAvailability(
                    $this->reservable_type,
                    $this->reservable_id,
                    $this->start_date,
                    $this->end_date
                );

                if (! $isAvailable) {
                    $validator->errors()->add('reservable_id', 'Este item não está disponível para o período selecionado.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'reservable_type.required'    => 'Selecione o tipo de item para reserva.',
            'reservable_id.required'      => 'Selecione o item para reserva.',
            'department.required'         => 'O setor solicitante é obrigatório.',
            'start_date.required'         => 'A data/hora de início é obrigatória.',
            'start_date.after_or_equal'   => 'A data/hora de início deve ser agora ou posterior.',
            'end_date.required'           => 'A data/hora de término é obrigatória.',
            'end_date.after_or_equal'     => 'A data/hora de término deve ser igual ou posterior à data/hora de início.',
            'items.required'              => 'Adicione ao menos um equipamento à reserva.',
            'items.min'                   => 'Adicione ao menos um equipamento à reserva.',
            'items.*.equipment_id.required' => 'Selecione o equipamento.',
            'items.*.equipment_id.exists'   => 'O equipamento selecionado não existe.',
            'items.*.quantity.min'          => 'A quantidade deve ser no mínimo 1.',
        ];
    }
}
