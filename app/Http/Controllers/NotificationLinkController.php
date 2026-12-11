<?php

namespace App\Http\Controllers;

use App\Models\IssueReport;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationLinkController extends Controller
{
    public function reservation(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('view', $reservation);

        if ($request->user()->canAccessAdmin()) {
            return redirect()->route('admin.reservations.show', $reservation);
        }

        return redirect()->route('user.reservations.show', $reservation);
    }

    public function issueReport(Request $request, IssueReport $issueReport): RedirectResponse
    {
        $this->authorize('view', $issueReport);

        if ($request->user()->canAccessAdmin()) {
            return redirect()->route('admin.issue-reports.show', $issueReport);
        }

        return redirect()->route('user.issue-reports.show', $issueReport);
    }

    public function issueReports(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->canAccessAdmin()) {
            return redirect()->route('admin.issue-reports.index');
        }

        if ($user->isGestor()) {
            return redirect()->route('user.issue-reports.index');
        }

        abort(403, 'Acesso não autorizado.');
    }
}
