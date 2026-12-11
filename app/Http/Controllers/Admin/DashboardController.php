<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EquipmentStatus;
use App\Enums\IssueSeverity;
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', $this->getDashboardData());
    }

    /**
     * Carrega todos os dados necessários para o dashboard.
     * Reutilizado pelo Gestor\DashboardController.
     */
    protected function getDashboardData(): array
    {
        $statsTtl = (int) config('setcon.dashboard_cache_ttl.stats_seconds', 300);
        $shortTtl = (int) config('setcon.dashboard_cache_ttl.short_seconds', 60);

        $stats = Cache::remember('dashboard_stats', $statsTtl, function () {
            $eqStats = Equipment::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as available,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as maintenance
            ", [EquipmentStatus::Available->value, EquipmentStatus::Maintenance->value])->first();

            $kitStats = Kit::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as available
            ", [EquipmentStatus::Available->value])->first();

            $resStats = Reservation::selectRaw("
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as active
            ", [
                ReservationStatus::Pending->value,
                ReservationStatus::Confirmed->value,
                ReservationStatus::InUse->value,
            ])->first();

            $issueStats = IssueReport::open()->selectRaw("
                COUNT(*) as open_count,
                SUM(CASE WHEN severity = ? THEN 1 ELSE 0 END) as critical
            ", [IssueSeverity::Critical->value])->first();

            $userStats = User::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END) as activated
            ")->first();

            return [
                'total_equipments'       => (int) $eqStats->total,
                'available_equipments'   => (int) $eqStats->available,
                'maintenance_equipments' => (int) $eqStats->maintenance,
                'total_kits'             => (int) $kitStats->total,
                'available_kits'         => (int) $kitStats->available,
                'pending_reservations'   => (int) $resStats->pending,
                'active_reservations'    => (int) $resStats->active,
                'open_issues'            => (int) $issueStats->open_count,
                'critical_issues'        => (int) $issueStats->critical,
                'total_users'            => (int) $userStats->total,
                'active_users'           => (int) $userStats->activated,
            ];
        });

        $stats['today_reservations'] = Cache::remember('dashboard_today_count', $shortTtl, function () {
            return Reservation::whereDate('start_date', today())
                ->where('status', '!=', ReservationStatus::Cancelled)
                ->count();
        });

        $todayReservations = Cache::remember('dashboard_today_reservations', $shortTtl, function () {
            return Reservation::with(['user', 'reservable'])
                ->whereDate('start_date', today())
                ->where('status', '!=', ReservationStatus::Cancelled)
                ->orderBy('start_date')
                ->get();
        });

        $recentReservations = Cache::remember('dashboard_recent_reservations', $shortTtl, function () {
            return Reservation::with(['user', 'reservable'])
                ->latest()
                ->limit(6)
                ->get();
        });

        $recentIssues = Cache::remember('dashboard_recent_issues', $shortTtl, function () {
            return IssueReport::with(['user', 'reportable'])
                ->open()
                ->latest()
                ->limit(6)
                ->get();
        });

        $weeklyReservations = Cache::remember('dashboard_weekly', $statsTtl, function () {
            return $this->getWeeklyReservations();
        });

        $equipmentByCategory = Cache::remember('equipment_by_category', $statsTtl, function () {
            return $this->getEquipmentByCategory();
        });

        return compact(
            'stats',
            'recentReservations',
            'recentIssues',
            'todayReservations',
            'weeklyReservations',
            'equipmentByCategory'
        );
    }

    /**
     * Relatorio semanal: 1 query com GROUP BY em vez de 7 queries separadas.
     */
    protected function getWeeklyReservations(): array
    {
        $startDate = now()->subDays(6)->startOfDay();
        $endDate = now()->endOfDay();

        $counts = Reservation::selectRaw('DATE(start_date) as date, COUNT(*) as count')
            ->whereBetween('start_date', [$startDate, $endDate])
            ->groupByRaw('DATE(start_date)')
            ->pluck('count', 'date')
            ->toArray();

        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $data[] = [
                'date' => $date->format('d/m'),
                'count' => $counts[$key] ?? 0,
            ];
        }

        return $data;
    }

    protected function getEquipmentByCategory(): array
    {
        return Equipment::selectRaw('category_id, COUNT(*) as total')
            ->with('category:id,name')
            ->groupBy('category_id')
            ->get()
            ->map(fn ($item) => [
                'category' => $item->category?->name ?? 'Sem categoria',
                'total' => $item->total,
            ])
            ->toArray();
    }

    public static function clearDashboardCache(): void
    {
        $keys = [
            'dashboard_stats',
            'dashboard_today_count',
            'dashboard_today_reservations',
            'dashboard_recent_reservations',
            'dashboard_recent_issues',
            'dashboard_weekly',
            'equipment_by_category',
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}
