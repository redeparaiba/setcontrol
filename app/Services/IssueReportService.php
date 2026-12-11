<?php

namespace App\Services;

use App\Enums\EquipmentStatus;
use App\Models\IssueReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IssueReportService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function create(array $data): IssueReport
    {
        $report = DB::transaction(function () use ($data) {
            $data['user_id'] = Auth::id();
            $data['status'] = 'open';

            $report = IssueReport::create($data);

            if (!empty($data['set_maintenance']) && Auth::user()?->canAccessAdmin()) {
                $this->setItemMaintenance($report);
            }

            return $report->load(['reportable', 'user']);
        });

        try {
            $this->notificationService->notifyIssueReportCreated($report);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de problema relatado.', [
                'issue_report_id' => $report->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $report;
    }

    public function update(IssueReport $report, array $data, bool $setMaintenance = false): IssueReport
    {
        return DB::transaction(function () use ($report, $data, $setMaintenance) {
            $report->update($data);
            $report->load('reportable');

            if ($setMaintenance) {
                $this->setItemMaintenance($report);
            } else {
                $reportable = $report->reportable;
                if ($reportable && method_exists($reportable, 'update')
                    && $reportable->status === EquipmentStatus::Maintenance) {
                    $reportable->update(['status' => EquipmentStatus::Available]);
                }
            }

            return $report->fresh()->load(['reportable', 'user']);
        });
    }

    public function resolve(IssueReport $report, string $resolution, bool $removeFromMaintenance = false): IssueReport
    {
        $report = DB::transaction(function () use ($report, $resolution, $removeFromMaintenance) {
            $report->update([
                'status' => 'resolved',
                'resolution' => $resolution,
                'resolved_by' => Auth::id(),
                'resolved_at' => now(),
            ]);

            if ($removeFromMaintenance) {
                $this->removeItemMaintenance($report);
            }

            return $report->fresh();
        });

        try {
            $this->notificationService->notifyIssueReportResolved($report);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de problema resolvido.', [
                'issue_report_id' => $report->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $report;
    }

    public function close(IssueReport $report): IssueReport
    {
        $report->update(['status' => 'closed']);
        return $report->fresh();
    }

    public function reopen(IssueReport $report): IssueReport
    {
        $report->update([
            'status' => 'open',
            'resolution' => null,
            'resolved_by' => null,
            'resolved_at' => null,
        ]);
        return $report->fresh();
    }

    protected function setItemMaintenance(IssueReport $report): void
    {
        $reportable = $report->reportable;
        if ($reportable && method_exists($reportable, 'update')) {
            $reportable->update(['status' => 'maintenance']);
        }
    }

    protected function removeItemMaintenance(IssueReport $report): void
    {
        $reportable = $report->reportable;
        if ($reportable && method_exists($reportable, 'update')) {
            $reportable->update(['status' => 'available']);
        }
    }
}
