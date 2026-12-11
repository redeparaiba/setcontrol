<?php

namespace App\Http\Requests\Reservation;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Reservation|null $reservation */
        $reservation = $this->route('reservation');

        return $reservation !== null && $this->user()->can('checkout', $reservation);
    }

    public function rules(): array
    {
        return [
            'items_data' => 'nullable|array',
        ];
    }
}
