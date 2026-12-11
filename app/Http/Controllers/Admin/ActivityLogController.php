<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('view-logs');

        $maxPer = (int) config('setcon.pagination.activity_logs_max', 50);
        $perPage = max(1, min((int) $request->input('per_page', $maxPer), $maxPer));

        $logs = ActivityLog::with(['user', 'subject'])
            ->when($request->search, fn($q, $search) =>
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
            )
            ->when($request->user_id, fn($q, $userId) => $q->byUser($userId))
            ->when($request->action, fn($q, $action) => $q->byAction($action))
            ->when(
                $request->filled('date_from') && $request->filled('date_to'),
                fn($q) => $q->byPeriod(
                    Carbon::parse($request->date_from)->startOfDay(),
                    Carbon::parse($request->date_to)->endOfDay()
                )
            )
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.activity-logs.index', compact('logs', 'users'));
    }

    public function show(ActivityLog $activityLog): View
    {
        $this->authorize('view-logs');

        $activityLog->load(['user', 'subject']);

        return view('admin.activity-logs.show', compact('activityLog'));
    }
}
