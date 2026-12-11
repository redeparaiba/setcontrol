<?php

namespace App\Http\Requests\IssueReport;

use App\Enums\IssueSeverity;
use App\Enums\IssueStatus;
use App\Models\IssueReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIssueReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var IssueReport|null $issueReport */
        $issueReport = $this->route('issue_report');

        return $issueReport !== null && $this->user()->can('update', $issueReport);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:2000',
            'severity' => ['nullable', Rule::enum(IssueSeverity::class)],
            'status' => ['nullable', Rule::enum(IssueStatus::class)],
            'set_maintenance' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título do problema é obrigatório.',
            'title.max' => 'O título não pode ter mais de 191 caracteres.',
            'description.required' => 'A descrição do problema é obrigatória.',
            'description.max' => 'A descrição não pode ter mais de 2000 caracteres.',
        ];
    }
}
