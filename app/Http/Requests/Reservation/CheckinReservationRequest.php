<?php

namespace App\Http\Requests\Reservation;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;

class CheckinReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Reservation|null $reservation */
        $reservation = $this->route('reservation');

        return $reservation !== null && $this->user()->can('checkin', $reservation);
    }

    public function rules(): array
    {
        return [
            'items_data' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
