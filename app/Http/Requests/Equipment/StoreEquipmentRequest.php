<?php

namespace App\Http\Requests\Equipment;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canAccessAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing([
            'quantity'     => 1,
            'min_quantity' => 0,
        ]);

        if (is_null($this->quantity)) {
            $this->merge(['quantity' => 1]);
        }

        if (is_null($this->min_quantity)) {
            $this->merge(['min_quantity' => 0]);
        }
    }

    public function rules(): array
    {
        return [
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:1000',
            'serial_number' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'status' => 'nullable|in:available,reserved,in_use,maintenance,unavailable',
            'quantity' => 'required|integer|min:0',
            'min_quantity' => 'required|integer|min:0',
            'is_consumable' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'notes' => 'nullable|string|max:1000',
            'acquisition_date' => 'nullable|date',
            'warranty_until' => 'nullable|date|after_or_equal:acquisition_date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do equipamento é obrigatório.',
            'name.max' => 'O nome não pode ter mais de 191 caracteres.',
            'photo.image' => 'O arquivo deve ser uma imagem.',
            'photo.max' => 'A imagem não pode ter mais de 2MB.',
            'warranty_until.after_or_equal' => 'A garantia deve ser posterior à data de aquisição.',
        ];
    }
}
