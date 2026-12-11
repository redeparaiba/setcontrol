@extends('emails.layout')

@section('title', '[SetCon] Reserva Cancelada')

@section('header_bg', '#1C1C1E')

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #E2E7F0; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6L6 18M6 6L18 18" stroke="#6B7FA8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Reserva Cancelada</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá <strong style="color: #0D1525;">{{ $reservation->user->name ?? '' }}</strong>, sua reserva foi cancelada por um administrador.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #6B7FA8;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Código</td>
                    <td style="padding: 4px 0; color: #3D5080; font-size: 13px; font-weight: 600; font-family: 'DM Mono', Consolas, monospace;">{{ $reservation->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Período</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">
                        {{ optional($reservation->start_date)->format('d/m/Y H:i') }} — {{ optional($reservation->end_date)->format('d/m/Y H:i') }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Cancelado por</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $cancelledBy->name ?? 'Administrador' }}</td>
                </tr>
                @if($reservation->cancellation_reason)
                    <tr>
                        <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Motivo</td>
                        <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $reservation->cancellation_reason }}</td>
                    </tr>
                @endif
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

    {{-- Blue info note --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F0F6FF; border-radius: 10px; margin-bottom: 28px;">
        <tr><td style="padding: 16px 20px;">
            <p style="margin: 0; font-size: 13px; color: #3D5080; line-height: 1.7;">O equipamento já está disponível para novas reservas. Caso precise, você pode solicitar uma nova reserva a qualquer momento.</p>
        </td></tr>
    </table>

    {{-- CTA --}}
    <div style="text-align: center; margin-bottom: 32px;">
        <a href="{{ route('user.reservations.create') }}" style="display: inline-block; padding: 11px 28px; background: transparent; color: #3D5080; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; border: 1.5px solid #C5CFDF; font-family: 'DM Sans', 'Segoe UI', sans-serif;">Fazer nova reserva</a>
    </div>
@endsection
