<?php

namespace App\Http\Requests\Kit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canAccessAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:available,reserved,in_use,maintenance,unavailable',
            'return_same_day' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.equipment_id' => 'required_with:items|exists:equipments,id',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.is_optional' => 'nullable|boolean',
            'items.*.options' => 'nullable|array',
            'items.*.notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do kit é obrigatório.',
            'name.max' => 'O nome não pode ter mais de 191 caracteres.',
            'photo.image' => 'O arquivo deve ser uma imagem.',
            'photo.max' => 'A imagem não pode ter mais de 2MB.',
            'items.*.equipment_id.exists' => 'Equipamento inválido selecionado.',
        ];
    }
}
