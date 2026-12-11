@php
    $tipo = $reservation->isKitReservation() ? 'Kit' : 'Equipamento';
@endphp

@extends('emails.layout')

@section('title', '[SetCon] ' . $tipo . ' Devolvido')

@section('header_bg', 'linear-gradient(135deg, #0A2E6E 0%, #1045AF 100%)')

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #FEF3C7; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 8V12L15 15M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="#B45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">{{ $tipo }} Devolvido</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá <strong style="color: #0D1525;">{{ $user->name ?? '' }}</strong>, a devolução dos equipamentos da reserva <strong style="color: #0D1525;">#{{ $reservation->id }}</strong> foi registrada com sucesso.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #B45309;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Código</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 700; font-family: 'DM Mono', Consolas, monospace;">{{ $reservation->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Data da Devolução</td>
                    <td style="padding: 4px 0; color: #B45309; font-size: 13px; font-weight: 700;">{{ optional($reservation->returned_at)->format('d/m/Y H:i') }}</td>
                </tr>
                <tr><td colspan="2" style="height: 12px;"></td></tr>
                @if($reservation->isKitReservation())
                    <tr>
                        <td colspan="2" style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $reservation->reservable->name ?? 'Kit' }}</td>
                    </tr>
                    <tr><td colspan="2" style="height: 12px;"><div style="height: 1px; background: #E2E7F0;"></div></td></tr>
                    @if($reservation->reservable->equipments && $reservation->reservable->equipments->isNotEmpty())
                        @foreach($reservation->reservable->equipments as $eq)
                        <tr>
                            <td style="padding: 2px 0; color: #6B7FA8; font-size: 12px;">{{ $eq->pivot->quantity ?? 1 }}x</td>
                            <td style="padding: 2px 0 2px 16px; color: #6B7FA8; font-size: 12px; vertical-align: top;">{{ $eq->name }}</td>
                        </tr>
                        @endforeach
                    @endif
                @else
                    <tr>
                        <td style="padding: 0 0 8px; color: #6B7FA8; font-size: 12px; font-weight: 600; letter-spacing: 0.06em;">Quantidade</td>
                        <td style="padding: 0 0 8px; color: #6B7FA8; font-size: 12px; font-weight: 600; letter-spacing: 0.06em;">Item</td>
                    </tr>
                    <tr><td colspan="2" style="height: 12px;"><div style="height: 1px; background: #E2E7F0;"></div></td></tr>
                    @foreach($reservation->items as $item)
                    <tr>
                        <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">{{ $item->quantity }}</td>
                        <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $item->equipment->name ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                @endif                
            </table>
        </td></tr>
    </table>

    {{-- CTA --}}
    <div style="text-align: center; margin-bottom: 32px;">
        <a href="{{ route('user.reservations.show', $reservation) }}" style="display: inline-block; padding: 12px 28px; background-color: #1A56DB; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(26,86,219,0.3);">Ver minha reserva</a>
    </div>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>

    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Obrigado por utilizar o SetCon · Gestão de Equipamentos.</p>
@endsection
