@extends('adminlte::page')

@section('title', 'Problemas Reportados')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Problemas Reportados</h1>
        <a href="{{ route('user.issue-reports.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Relato
        </a>
    </div>
@stop

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        @if($reports->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped table-rows-navigate">
                    <thead>
                        <tr>
                            <th>Item</th>
                            @if(auth()->user()->isGestor())
                            <th class="d-none d-lg-table-cell">Reportado por</th>
                            @endif
                            <th class="d-none d-lg-table-cell">Título</th>
                            <th class="d-none d-lg-table-cell">Data</th>
                            <th class="d-none d-lg-table-cell">Severidade</th>
                            <th class="text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                            <tr data-url="{{ route('user.issue-reports.show', $report) }}">
                                <td> <strong>{{ $report->reportable?->name ?? 'N/A' }}</strong> </td>
                                @if(auth()->user()->isGestor())
                                <td class="d-none d-lg-table-cell">{{ $report->user->name ?? 'N/A' }}</td>
                                @endif
                                <td class="d-none d-lg-table-cell">{{ Str::limit($report->title, 40) }}</td>
                                <td class="d-none d-lg-table-cell">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge badge-{{ $report->severity_color }}">
                                        {{ $report->severity_label }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $report->status_color }}">
                                        {{ $report->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $reports->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> {{ auth()->user()->isGestor() ? 'Nenhum problema reportado.' : 'Você ainda não reportou nenhum problema.' }}
                <a href="{{ route('user.issue-reports.create') }}" class="alert-link">Reportar primeiro problema</a>
            </div>
        @endif
    </div>
</div>
@stop
