@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Dashboard</h1>
        </div>
        <div class="text-muted d-none d-md-block">
            <i class="far fa-calendar-alt mr-1"></i>
            {{ now()->translatedFormat('l, d M Y') }}
        </div>
    </div>
@stop

@section('content')
{{-- Estatísticas Gerais --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_equipments'] }}</h3>
                <p>Equipamentos</p>
            </div>
            <div class="icon">
                <i class="fas fa-video"></i>
            </div>
            <a href="{{ route('admin.equipments.index') }}" class="small-box-footer">
                Ver mais <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['total_kits'] }}</h3>
                <p>Kits</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
            <a href="{{ route('admin.kits.index') }}" class="small-box-footer">
                Ver mais <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['pending_reservations'] }}</h3>
                <p>Reservas Pendentes</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}" class="small-box-footer">
                Ver mais <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['open_issues'] }}</h3>
                <p>Problemas Abertos</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="{{ route('admin.issue-reports.index', ['status' => 'open']) }}" class="small-box-footer">
                Ver mais <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Segunda linha de estatísticas --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-info"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Equipamentos Disponíveis</span>
                <span class="info-box-number">{{ $stats['available_equipments'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-success"><i class="fas fa-box-open"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Kits Disponíveis</span>
                <span class="info-box-number">{{ $stats['available_kits'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Em Manutenção</span>
                <span class="info-box-number">{{ $stats['maintenance_equipments'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Usuários Ativos</span>
                <span class="info-box-number">{{ $stats['active_users'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Reservas de Hoje --}}
    <div class="col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-day mr-1"></i>
                    Reservas para Hoje ({{ $stats['today_reservations'] }})
                </h3>
            </div>
            <div class="card-body p-0">
                @if($todayReservations->count() > 0)
                    <div class="table-responsive">
                    <table class="table table-striped table-hover table-rows-navigate">
                        <thead>
                            <tr>
                                <th class="d-none d-lg-table-cell">Usuário</th>
                                <th>Item</th>
                                <th>Horário</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayReservations as $reservation)
                            <tr data-href="{{ route('admin.reservations.show', $reservation) }}">
                                <td class="d-none d-lg-table-cell">{{ $reservation->user->first_name ?? 'N/A' }}</td>
                                <td>
                                    @if($reservation->reservable)
                                        {{ $reservation->reservable->name }}
                                    @else
                                        <span class="text-muted">Removido</span>
                                    @endif
                                </td>
                                <td>{{ $reservation->start_date->format('H:i') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $reservation->status_color }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="p-4 text-center">
                        <div style="width:56px; height:56px; border-radius:50%; background:var(--sc-blue-50); display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
                            <i class="fas fa-calendar-day" style="color:var(--sc-blue-400);"></i>
                        </div>
                        <p class="text-muted mb-0" style="font-size:13px;">Nenhuma reserva para hoje.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Reservas Recentes --}}
    <div class="col-lg-6">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock mr-1"></i>
                    Reservas Recentes
                </h3>
            </div>
            <div class="card-body p-0">
                @if($recentReservations->count() > 0)
                    <div class="table-responsive">
                    <table class="table table-striped table-hover table-rows-navigate">
                        <thead>
                            <tr>
                                <th class="d-none d-lg-table-cell">Usuário</th>
                                <th>Item</th>
                                <th class="d-none d-lg-table-cell">Data</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReservations->take(5) as $reservation)
                            <tr data-href="{{ route('admin.reservations.show', $reservation) }}">
                                <td class="d-none d-lg-table-cell">{{ $reservation->user->first_name ?? 'N/A' }}</td>
                                <td>
                                    @if($reservation->reservable)
                                        {{ Str::limit($reservation->reservable->name, 20) }}
                                    @else
                                        <span class="text-muted">Removido</span>
                                    @endif
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $reservation->start_date->format('d/m H:i') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $reservation->status_color }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="p-4 text-center">
                        <div style="width:56px; height:56px; border-radius:50%; background:var(--sc-ink-50); display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
                            <i class="fas fa-clock" style="color:var(--sc-ink-300);"></i>
                        </div>
                        <p class="text-muted mb-0" style="font-size:13px;">Nenhuma reserva recente.</p>
                    </div>
                @endif
            </div>
            @if($recentReservations->count() > 5)
            <div class="card-footer">
                <a href="{{ route('admin.reservations.index') }}">Ver todas</a>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Gráficos --}}
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-1"></i>
                    Reservas dos Últimos 7 Dias
                </h3>
            </div>
            <div class="card-body">
                <canvas id="weeklyReservationsChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-1"></i>
                    Equipamentos por Categoria
                </h3>
            </div>
            <div class="card-body">
                <canvas id="equipmentByCategoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Problemas Abertos --}}
    <div class="col-lg-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Problemas Abertos
                    @if($stats['critical_issues'] > 0)
                        <span class="badge badge-danger ml-2">{{ $stats['critical_issues'] }} crítico(s)</span>
                    @endif
                </h3>
            </div>
            <div class="card-body p-0">
                @if($recentIssues->count() > 0)
                    <div class="table-responsive">
                    <table class="table table-striped table-hover table-rows-navigate">
                        <thead>
                            <tr>
                                <th class="d-none d-lg-table-cell">Título</th>
                                <th>Item</th>
                                <th class="d-none d-lg-table-cell">Reportado por</th>
                                <th class="text-center">Severidade</th>
                                <th class="d-none d-lg-table-cell">Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentIssues->take(5) as $issue)
                            <tr data-href="{{ route('admin.issue-reports.show', $issue) }}">
                                <td class="d-none d-lg-table-cell">
                                    {{ Str::limit($issue->title, 30) }}
                                </td>
                                <td>
                                    @if($issue->reportable)
                                        {{ $issue->reportable->name }}
                                    @else
                                        <span class="text-muted">Removido</span>
                                    @endif
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $issue->user->first_name ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $issue->severity_color }}">
                                        {{ $issue->severity_label }}
                                    </span>
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $issue->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @else
                    <div class="p-4 text-center">
                        <div style="width:56px; height:56px; border-radius:50%; background:var(--sc-green-100); display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
                            <i class="fas fa-check-circle" style="color:var(--sc-green-600);"></i>
                        </div>
                        <p class="text-muted mb-0" style="font-size:13px;">Nenhum problema aberto no momento!</p>
                    </div>
                @endif
            </div>
            @if($recentIssues->count() > 5)
            <div class="card-footer">
                <a href="{{ route('admin.issue-reports.index') }}">Ver todos os problemas</a>
            </div>
            @endif
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const weeklyData = @json($weeklyReservations);
    const categoryData = @json($equipmentByCategory);

    new Chart(document.getElementById('weeklyReservationsChart'), {
        type: 'line',
        data: {
            labels: weeklyData.map(d => d.date),
            datasets: [{
                label: 'Reservas',
                data: weeklyData.map(d => d.count),
                borderColor: '#1A56DB',
                backgroundColor: (ctx) => {
                    const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
                    gradient.addColorStop(0, 'rgba(26, 86, 219, 0.15)');
                    gradient.addColorStop(1, 'rgba(26, 86, 219, 0.01)');
                    return gradient;
                },
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#1A56DB',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#080E1A',
                    titleFont: { family: "'DM Sans', sans-serif", size: 12 },
                    bodyFont: { family: "'DM Sans', sans-serif", size: 13 },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { family: "'DM Sans', sans-serif", size: 11 }, color: '#6B7FA8' },
                    grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false }
                },
                x: {
                    ticks: { font: { family: "'DM Sans', sans-serif", size: 11 }, color: '#6B7FA8' },
                    grid: { display: false }
                }
            }
        }
    });

    if (categoryData.length > 0) {
        new Chart(document.getElementById('equipmentByCategoryChart'), {
            type: 'doughnut',
            data: {
                labels: categoryData.map(d => d.category),
                datasets: [{
                    data: categoryData.map(d => d.total),
                    backgroundColor: [
                        '#1A56DB', '#10B981', '#F59E0B', '#EF4444',
                        '#0891B2', '#64748B', '#7C3AED', '#EC4899'
                    ],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            borderRadius: 3,
                            useBorderRadius: true,
                            padding: 16,
                            font: { family: "'DM Sans', sans-serif", size: 12 },
                            color: '#3D5080'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#080E1A',
                        titleFont: { family: "'DM Sans', sans-serif", size: 12 },
                        bodyFont: { family: "'DM Sans', sans-serif", size: 13 },
                        padding: 12,
                        cornerRadius: 8
                    }
                }
            }
        });
    }
});
</script>
@stop
