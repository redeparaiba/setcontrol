<?php

namespace App\Http\Requests\IssueReport;

use Illuminate\Foundation\Http\FormRequest;

class StoreIssueReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reportable_type' => 'required|in:App\Models\Kit,App\Models\Equipment',
            'reportable_id' => 'required|integer',
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:2000',
            'severity' => 'nullable|in:low,medium,high,critical',
            'set_maintenance' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'reportable_type.required' => 'Selecione o tipo de item.',
            'reportable_id.required' => 'Selecione o item com problema.',
            'title.required' => 'O título do problema é obrigatório.',
            'title.max' => 'O título não pode ter mais de 191 caracteres.',
            'description.required' => 'A descrição do problema é obrigatória.',
            'description.max' => 'A descrição não pode ter mais de 2000 caracteres.',
        ];
    }
}
