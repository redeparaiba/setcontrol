<?php

namespace App\Http\Requests\Reservation;

use App\Services\ReservationService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $reservation = $this->route('reservation');
        return $this->user()->canAccessAdmin() || $reservation->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'department' => 'sometimes|required|string|max:100',
            'purpose' => 'nullable|string|max:500',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.equipment_id' => 'required_with:items|exists:equipments,id',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.selected_options' => 'nullable|array',
            'items.*.notes' => 'nullable|string|max:500',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (!$validator->errors()->any() && ($this->has('start_date') || $this->has('end_date'))) {
                $reservation = $this->route('reservation');
                $service = app(ReservationService::class);
                
                $isAvailable = $service->checkAvailability(
                    $reservation->reservable_type,
                    $reservation->reservable_id,
                    $this->start_date ?? $reservation->start_date->format('Y-m-d H:i:s'),
                    $this->end_date ?? $reservation->end_date->format('Y-m-d H:i:s'),
                    $reservation->id
                );

                if (!$isAvailable) {
                    $validator->errors()->add('start_date', 'Este item não está disponível para o período selecionado.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'department.required' => 'O setor solicitante é obrigatório.',
            'start_date.required' => 'A data/hora de início é obrigatória.',
            'end_date.required' => 'A data/hora de término é obrigatória.',
            'end_date.after_or_equal' => 'A data/hora de término deve ser igual ou posterior à data/hora de início.',
        ];
    }
}
