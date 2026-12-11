@extends('emails.layout')

@section('title', '[SetCon] Problema Recusado')

@section('header_bg', '#0D1525')

@section('header_badge')
    <span style="display: inline-block; padding: 4px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; background: rgba(180,83,9,0.15); border: 1px solid rgba(180,83,9,0.3); color: #FCD34D;">Recusado</span>
@endsection

@php
    $showUrl = route('user.issue-reports.show', $issueReport);
@endphp

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #FEF3C7; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="#B45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Problema Recusado</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá <strong style="color: #0D1525;">{{ $issueReport->user->name ?? '' }}</strong>, o problema que você relatou foi analisado e recusado pela administração.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #B45309;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Equipamento</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->reportable->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Problema relatado</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->title }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Protocolo</td>
                    <td style="padding: 4px 0; color: #3D5080; font-size: 13px; font-weight: 600; font-family: 'DM Mono', Consolas, monospace;">#PRB-{{ $issueReport->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Status</td>
                    <td style="padding: 4px 0; color: #B45309; font-size: 13px; font-weight: 600;">Recusado</td>
                </tr>
            </table>
        </td></tr>
    </table>

    {{-- Alert strip --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; margin-bottom: 20px;">
        <tr><td style="padding: 16px 24px;">
            <p style="margin: 0 0 2px; font-size: 13px; font-weight: 600; color: #92400E;">Motivo da recusa</p>
            <p style="margin: 0; font-size: 12px; color: #92400E; line-height: 1.6;">O problema relatado foi avaliado e não atende aos critérios para prosseguimento. Consulte a administração para mais detalhes.</p>
        </td></tr>
    </table>

    {{-- CTA --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-bottom: 28px;">
        <tr><td>
            <a href="{{ $showUrl }}" style="display: inline-block; padding: 11px 28px; background: transparent; color: #3D5080; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; border: 1.5px solid #C5CFDF; font-family: 'DM Sans', 'Segoe UI', sans-serif;">Ver detalhes técnicos</a>
        </td></tr>
    </table>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>
    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Caso tenha dúvidas ou discorde da decisão, entre em contato com a administração.</p>
@endsection
