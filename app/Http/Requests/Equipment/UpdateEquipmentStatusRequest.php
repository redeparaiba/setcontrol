<?php

namespace App\Http\Requests\Equipment;

use App\Enums\EquipmentStatus;
use App\Models\Equipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Equipment|null $equipment */
        $equipment = $this->route('equipment');

        return $equipment !== null && $this->user()->can('update', $equipment);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(EquipmentStatus::class)],
        ];
    }
}
