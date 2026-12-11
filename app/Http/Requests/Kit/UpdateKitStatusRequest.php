<?php

namespace App\Http\Requests\Kit;

use App\Enums\EquipmentStatus;
use App\Models\Kit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKitStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Kit|null $kit */
        $kit = $this->route('kit');

        return $kit !== null && $this->user()->can('update', $kit);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(EquipmentStatus::class)],
        ];
    }
}
