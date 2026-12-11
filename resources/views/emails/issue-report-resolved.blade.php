@extends('emails.layout')

@section('title', '[SetCon] Problema Resolvido')

@section('header_bg', '#064E3B')

@section('header_badge')
    <span style="display: inline-block; padding: 4px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; background: rgba(16,185,129,0.2); border: 1px solid rgba(16,185,129,0.35); color: #6EE7B7;">Resolvido</span>
@endsection

@php
    $createUrl = route('user.reservations.create');
@endphp

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #D1FAE5; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 6L9 17l-5-5" stroke="#0F7B52" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Problema Resolvido</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá <strong style="color: #0D1525;">{{ $issueReport->user->name ?? '' }}</strong>, o problema que você relatou foi resolvido.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #0F7B52;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Equipamento</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $issueReport->reportable->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Protocolo</td>
                    <td style="padding: 4px 0; color: #1045AF; font-size: 13px; font-weight: 600; font-family: 'DM Mono', Consolas, monospace;">#PRB-{{ $issueReport->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Resolvido em</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ optional($issueReport->resolved_at)->format('d/m/Y H:i') ?? '—' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Status atual</td>
                    <td style="padding: 4px 0; color: #0F7B52; font-size: 13px; font-weight: 600;">Disponível para reservas</td>
                </tr>
            </table>
        </td></tr>
    </table>

    {{-- Alert strip --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #F0FDF4; border: 1px solid #A7F3D0; border-radius: 10px; margin-bottom: 20px;">
        <tr><td style="padding: 16px 24px;">
            <p style="margin: 0 0 2px; font-size: 13px; font-weight: 600; color: #065F46;">Solução aplicada</p>
            <p style="margin: 0; font-size: 12px; color: #065F46; line-height: 1.6;">{{ $resolution ?: 'Consulte os detalhes no sistema.' }}</p>
        </td></tr>
    </table>

    {{-- CTA --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-bottom: 28px;">
        <tr><td>
            <a href="{{ $createUrl }}" style="display: inline-block; padding: 12px 28px; background-color: #0F7B52; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(15,123,82,0.3);">Fazer nova reserva</a>
        </td></tr>
    </table>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>
    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Caso o problema persista, você pode relatar novamente pelo sistema.</p>
@endsection
