@extends('emails.layout')

@section('title', '[SetCon] Problema Aceito')

@section('header_bg', 'linear-gradient(135deg, #0A2E6E 0%, #1A56DB 100%)')

@section('header_badge')
    <span style="display: inline-block; padding: 4px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); color: #ffffff;">Em análise</span>
@endsection

@php
    $showUrl = route('user.issue-reports.show', $issueReport);
    $severityColor = match ($issueReport->severity->value) {
        'low' => '#0C3D8F',
        'medium' => '#B45309',
        'high', 'critical' => '#DC2626',
        default => '#3D5080',
    };
@endphp

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #E3EDFE; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" stroke="#1A56DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Problema Aceito para Análise</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá <strong style="color: #0D1525;">{{ $issueReport->user->name ?? '' }}</strong>, o problema que você relatou foi aceito e está em análise.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #1A56DB;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Equipamento</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->reportable->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Problema</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->title }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Severidade</td>
                    <td style="padding: 4px 0; color: {{ $severityColor }}; font-size: 13px; font-weight: 600;">{{ $issueReport->severity_label }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Protocolo</td>
                    <td style="padding: 4px 0; color: #1045AF; font-size: 13px; font-weight: 600; font-family: 'DM Mono', Consolas, monospace;">#PRB-{{ $issueReport->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Previsão</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">Até 2 dias úteis</td>
                </tr>
            </table>
        </td></tr>
    </table>

    {{-- CTA --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-bottom: 28px;">
        <tr><td>
            <a href="{{ $showUrl }}" style="display: inline-block; padding: 12px 28px; background-color: #1A56DB; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(26,86,219,0.3);">Acompanhar problema</a>
        </td></tr>
    </table>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>
    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Você será notificado por e-mail sobre qualquer atualização. Obrigado por nos ajudar a manter o acervo em boas condições.</p>
@endsection
