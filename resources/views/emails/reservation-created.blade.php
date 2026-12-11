@extends('emails.layout')

@section('title', '[SetCon] Nova Reserva')

@section('header_badge')
    <span style="display: inline-block; padding: 5px 14px; background: rgba(91,144,248,0.15); border: 1px solid rgba(91,144,248,0.3); color: #93B9FB; border-radius: 20px; font-size: 12px; font-weight: 600; letter-spacing: 0.02em; font-family: 'DM Sans', 'Segoe UI', sans-serif;">Pendente</span>
@endsection

@section('content')
    {{-- Status icon --}}
    <div style="width: 56px; height: 56px; border-radius: 50%; background: #E3EDFE; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 2V5M16 2V5M3.5 9.09H20.5M21 8.5V17C21 20 19.5 22 16 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z" stroke="#1A56DB" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M15.695 13.7H15.704M15.695 16.7H15.704M11.995 13.7H12.005M11.995 16.7H12.005M8.295 13.7H8.305M8.295 16.7H8.305" stroke="#1A56DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Nova Reserva Solicitada</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá, uma nova reserva foi solicitada e aguarda análise.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #1A56DB;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Código</td>
                    <td style="padding: 4px 0; color: #1045AF; font-size: 13px; font-weight: 600; font-family: 'DM Mono', Consolas, monospace;">{{ $reservation->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Solicitante</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Setor</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $reservation->department ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Finalidade</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $reservation->purpose ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Período</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">
                        {{ optional($reservation->start_date)->format('d/m/Y H:i') }} até {{ optional($reservation->end_date)->format('d/m/Y H:i') }}
                    </td>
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
                @if($reservation->notes)
                    <tr> <td colspan="2" style="height: 12px;"><div style="height: 1px; background: #E2E7F0;"></div> </td> </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Observações</td>
                        <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $reservation->notes }}</td>
                    </tr>
                @endif
            </table>
        </td></tr>
    </table>

    {{-- CTAs --}}
    <div style="text-align: center; margin-bottom: 32px;">
        <a href="{{ route('notifications.reservations.show', $reservation) }}" style="display: inline-block; padding: 12px 28px; background-color: #1A56DB; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(26,86,219,0.3);">Ver solicitação</a>
    </div>

    {{-- Divider --}}
    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>

    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Reservas pendentes por mais de 72h são canceladas automaticamente pelo sistema.</p>
@endsection
