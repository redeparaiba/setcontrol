<?php

namespace App\Http\Requests\IssueReport;

use App\Models\IssueReport;
use Illuminate\Foundation\Http\FormRequest;

class ResolveIssueReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var IssueReport|null $issueReport */
        $issueReport = $this->route('issue_report');

        return $issueReport !== null && $this->user()->can('resolve', $issueReport);
    }

    public function rules(): array
    {
        return [
            'resolution' => 'required|string|max:2000',
            'remove_maintenance' => 'nullable|boolean',
        ];
    }
}
