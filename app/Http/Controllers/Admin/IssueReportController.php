<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueReport\ResolveIssueReportRequest;
use App\Http\Requests\IssueReport\StoreIssueReportRequest;
use App\Http\Requests\IssueReport\UpdateIssueReportRequest;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Kit;
use App\Services\IssueReportService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class IssueReportController extends Controller
{
    public function __construct(
        protected IssueReportService $issueReportService,
        protected NotificationService $notificationService,
    ) {}

    public function index(Request $request): View
    {
        $reports = IssueReport::with(['user', 'reportable', 'resolvedByUser'])
            ->when($request->search, fn ($q, $search) =>
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            )
            ->when($request->status, fn ($q, $status) => $q->byStatus($status))
            ->when($request->severity, fn ($q, $severity) => $q->bySeverity($severity))
            ->when($request->type, fn ($q, $type) => $q->where('reportable_type', $type))
            ->orderBy($request->sort ?? 'created_at', $request->direction ?? 'desc')
            ->paginate($request->per_page ?? config('setcon.pagination.admin_default', 15))
            ->withQueryString();

        return view('admin.issue-reports.index', compact('reports'));
    }

    public function create(): View
    {
        $kits = Kit::orderBy('name')->get();
        $equipments = Equipment::with('category')->orderBy('name')->get();

        return view('admin.issue-reports.create', compact('kits', 'equipments'));
    }

    public function store(StoreIssueReportRequest $request): RedirectResponse
    {
        $report = $this->issueReportService->create($request->validated());

        return redirect()
            ->route('admin.issue-reports.show', $report)
            ->with('success', 'Problema relatado com sucesso.');
    }

    public function show(IssueReport $issue_report): View
    {
        $issue_report->load(['user', 'reportable', 'resolvedByUser']);

        return view('admin.issue-reports.show', ['issueReport' => $issue_report]);
    }

    public function edit(IssueReport $issue_report): View
    {
        $this->authorize('update', $issue_report);

        $kits = Kit::orderBy('name')->get();
        $equipments = Equipment::with('category')->orderBy('name')->get();

        return view('admin.issue-reports.edit', ['issueReport' => $issue_report, 'kits' => $kits, 'equipments' => $equipments]);
    }

    public function update(UpdateIssueReportRequest $request, IssueReport $issue_report): RedirectResponse
    {
        $validated = $request->validated();
        $setMaintenance = $request->boolean('set_maintenance');
        unset($validated['set_maintenance']);

        $this->issueReportService->update($issue_report, $validated, $setMaintenance);

        return redirect()
            ->route('admin.issue-reports.show', $issue_report)
            ->with('success', 'Problema atualizado com sucesso.');
    }

    public function accept(IssueReport $issue_report): RedirectResponse
    {
        $issue_report->update(['status' => 'in_analysis']);

        try {
            $this->notificationService->notifyIssueReportAccepted($issue_report);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de problema aceito.', [
                'issue_report_id' => $issue_report->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Problema aceito e em análise.');
    }

    public function reject(IssueReport $issue_report): RedirectResponse
    {
        $issue_report->update(['status' => 'closed']);

        try {
            $this->notificationService->notifyIssueReportRejected($issue_report);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de problema recusado.', [
                'issue_report_id' => $issue_report->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Problema recusado.');
    }

    public function destroy(IssueReport $issue_report): RedirectResponse
    {
        $this->authorize('delete', $issue_report);
        $issue_report->delete();

        return redirect()
            ->route('admin.issue-reports.index')
            ->with('success', 'Problema excluído com sucesso.');
    }

    public function resolve(ResolveIssueReportRequest $request, IssueReport $issue_report): RedirectResponse
    {
        $this->issueReportService->resolve(
            $issue_report,
            $request->validated('resolution'),
            $request->boolean('remove_maintenance')
        );

        return back()->with('success', 'Problema resolvido com sucesso.');
    }

    public function close(IssueReport $issue_report): RedirectResponse
    {
        $this->authorize('close', $issue_report);
        $this->issueReportService->close($issue_report);

        return back()->with('success', 'Problema fechado com sucesso.');
    }

    public function reopen(IssueReport $issue_report): RedirectResponse
    {
        $this->authorize('update', $issue_report);
        $this->issueReportService->reopen($issue_report);

        return back()->with('success', 'Problema reaberto com sucesso.');
    }
}
