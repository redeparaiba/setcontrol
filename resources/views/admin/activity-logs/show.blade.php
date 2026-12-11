@extends('adminlte::page')

@section('title', 'Detalhes do Log')

@section('content_header')
    <div class="w-100">
        <h1 class="text-break mb-2 mb-md-3">Detalhes do Log #{{ $activityLog->id }}</h1>
        <div class="d-flex justify-content-start align-items-center sc-content-header-actions">
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary flex-shrink-0">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title mb-0">Informações do Log</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $activityLog->id }}</td>
                    </tr>
                    <tr>
                        <th>Data/Hora:</th>
                        <td class="text-break">{{ $activityLog->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Usuário:</th>
                        <td class="text-break">
                            @if($activityLog->user)
                                <a href="{{ route('admin.users.show', $activityLog->user) }}">
                                    {{ $activityLog->user->name }}
                                </a>
                            @else
                                <span class="text-muted">Sistema</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Ação:</th>
                        <td>
                            <span class="badge badge-{{ $activityLog->action_color }}">
                                {{ $activityLog->action_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Endereço IP:</th>
                        <td class="text-break"><small>{{ $activityLog->ip_address }}</small></td>
                    </tr>
                    <tr>
                        <th>User Agent:</th>
                        <td class="text-break"><small>{{ $activityLog->user_agent }}</small></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 mt-3 mt-lg-0">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title mb-0">Descrição</h3>
            </div>
            <div class="card-body">
                <p class="mb-0 text-break">{{ $activityLog->description }}</p>
            </div>
        </div>

        @if($activityLog->subject_type)
            <div class="card card-secondary card-outline mt-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Objeto relacionado</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0 sc-table-detail-2col">
                        <tr>
                            <th>Tipo:</th>
                            <td class="text-break">{{ class_basename($activityLog->subject_type) }}</td>
                        </tr>
                        <tr>
                            <th>ID:</th>
                            <td>{{ $activityLog->subject_id }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif

        @if($activityLog->old_values)
            <div class="card card-danger card-outline mt-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Valores anteriores</h3>
                </div>
                <div class="card-body p-0">
                    <pre class="mb-0 p-3 small bg-light border-top overflow-auto" style="max-height: 320px;"><code>{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                </div>
            </div>
        @endif

        @if($activityLog->new_values)
            <div class="card card-success card-outline mt-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Valores novos</h3>
                </div>
                <div class="card-body p-0">
                    <pre class="mb-0 p-3 small bg-light border-top overflow-auto" style="max-height: 320px;"><code>{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                </div>
            </div>
        @endif
    </div>
</div>
@stop
