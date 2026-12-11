@extends('emails.layout')

@section('title', '[SetCon] Novo Problema Relatado')

@section('header_bg', '#0D1525')

@section('header_badge')
    <span style="display: inline-block; padding: 4px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; background: rgba(220,38,38,0.15); border: 1px solid rgba(220,38,38,0.3); color: #FCA5A5;">{{ $issueReport->severity_label }}</span>
@endsection

@php
    $showUrl = route('notifications.issue-reports.show', $issueReport);
    $indexUrl = route('notifications.issue-reports.index');
    $severityStyles = match ($issueReport->severity->value) {
        'low' => ['bg' => '#E3EDFE', 'color' => '#0C3D8F', 'border' => '#C5D9FD'],
        'medium' => ['bg' => '#FEF3C7', 'color' => '#92400E', 'border' => '#FDE68A'],
        'high' => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#FECACA'],
        'critical' => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#DC2626'],
        default => ['bg' => '#E2E7F0', 'color' => '#2C3A5A', 'border' => '#C5CFDF'],
    };
@endphp

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #FEE2E2; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 9v4m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Novo Problema Relatado</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá, um novo problema foi relatado no sistema e aguarda análise.</p>

    {{-- Alert strip --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #FFF5F5; border: 1px solid #FECACA; border-radius: 10px; margin-bottom: 20px;">
        <tr><td style="padding: 16px 24px;">
            <p style="margin: 0 0 2px; font-size: 13px; font-weight: 600; color: #991B1B;">{{ $issueReport->reportable->name ?? 'N/A' }}</p>
            <p style="margin: 0; font-size: 12px; color: #B91C1C; line-height: 1.6;">{{ Str::limit($issueReport->description, 160) }}</p>
        </td></tr>
    </table>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #DC2626;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Reportado por</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Item</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->reportable->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Severidade</td>
                    <td style="padding: 4px 0;">
                        <span style="display: inline-block; padding: 4px 12px; background-color: {{ $severityStyles['bg'] }}; color: {{ $severityStyles['color'] }}; border: 1px solid {{ $severityStyles['border'] }}; border-radius: 100px; font-size: 11px; font-weight: 600;">
                            {{ $issueReport->severity_label }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Status do equipamento</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->set_maintenance ? 'Bloqueado para reservas' : 'Em avaliação' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Descrição</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ Str::limit($issueReport->description, 200) }}</td>
                </tr>
            </table>
        </td></tr>
    </table>

    {{-- CTAs --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-bottom: 28px;">
        <tr>
            <td style="padding-right: 10px;">
                <a href="{{ $showUrl }}" style="display: inline-block; padding: 12px 28px; background-color: #DC2626; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(220,38,38,0.3);">Analisar problema</a>
            </td>
            <td>
                <a href="{{ $indexUrl }}" style="display: inline-block; padding: 11px 28px; background: transparent; color: #3D5080; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; border: 1.5px solid #C5CFDF; font-family: 'DM Sans', 'Segoe UI', sans-serif;">Ver histórico</a>
            </td>
        </tr>
    </table>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>
    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Acesse o sistema para analisar e tomar as providências necessárias.</p>
@endsection
