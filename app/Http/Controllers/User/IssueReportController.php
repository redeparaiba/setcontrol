<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueReport\StoreIssueReportRequest;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Kit;
use App\Services\IssueReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class IssueReportController extends Controller
{
    public function __construct(
        protected IssueReportService $issueReportService
    ) {}

    public function index(Request $request): View
    {
        $isGestor = Auth::user()->isGestor();

        $reports = IssueReport::with(['reportable', 'user'])
            ->when(! $isGestor, fn ($q) => $q->where('user_id', Auth::id()))
            ->when($request->status, fn ($q, $status) => $q->byStatus($status))
            ->orderBy('created_at', 'desc')
            ->paginate(config('setcon.pagination.user_reservations', 10))
            ->withQueryString();

        return view('user.issue-reports.index', compact('reports'));
    }

    public function create(Request $request): View
    {
        $type = $request->query('type');
        $itemId = $request->query('item');

        $selectedItem = null;
        if ($type === 'kit' && $itemId) {
            $selectedItem = Kit::find($itemId);
        } elseif ($type === 'equipment' && $itemId) {
            $selectedItem = Equipment::find($itemId);
        }

        $kits = Kit::orderBy('name')->get();
        $equipments = Equipment::with('category')->orderBy('name')->get();

        return view('user.issue-reports.create', compact('kits', 'equipments', 'selectedItem', 'type'));
    }

    public function store(StoreIssueReportRequest $request): RedirectResponse
    {
        $report = $this->issueReportService->create($request->validated());

        return redirect()
            ->route('user.issue-reports.show', $report)
            ->with('success', 'Problema relatado com sucesso.');
    }

    public function show(IssueReport $issue_report): View
    {
        $this->authorize('view', $issue_report);

        $issue_report->load(['reportable', 'resolvedByUser', 'user']);

        return view('user.issue-reports.show', ['issueReport' => $issue_report]);
    }
}
