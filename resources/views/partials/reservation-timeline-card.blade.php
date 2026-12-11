{{-- Linha do tempo da reserva (usuário e admin) --}}
<div class="card card-outline card-secondary mt-3">
    <div class="card-header py-2">
        <h3 class="card-title text-sm mb-0">
            <i class="fas fa-stream mr-1"></i> Linha do tempo
        </h3>
    </div>
    <div class="card-body p-0">
        <ul class="list-unstyled mb-0 sc-reservation-timeline-list">
            <li class="px-3 py-2 border-bottom">
                <div class="d-flex align-items-start">
                    <i class="fas fa-plus-circle text-primary fa-fw mt-1 mr-2"></i>
                    <div class="flex-grow-1 text-break">
                        <div class="font-weight-bold small mb-0">Reserva criada</div>
                        <div class="text-muted small">{{ $reservation->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </li>

            @if($reservation->isCancelled() && $reservation->cancelled_at)
                <li class="px-3 py-2 border-bottom">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-ban text-danger fa-fw mt-1 mr-2"></i>
                        <div class="flex-grow-1 text-break">
                            <div class="font-weight-bold small mb-0">Reserva cancelada</div>
                            <div class="text-muted small">{{ $reservation->cancelled_at->format('d/m/Y H:i') }}</div>
                            @if($reservation->cancellation_reason)
                                <p class="small text-secondary mb-0 mt-1">{{ $reservation->cancellation_reason }}</p>
                            @endif
                        </div>
                    </div>
                </li>
            @else
                @if($reservation->confirmed_at)
                    <li class="px-3 py-2 border-bottom">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-check-circle text-success fa-fw mt-1 mr-2"></i>
                            <div class="flex-grow-1 text-break">
                                <div class="font-weight-bold small mb-0">Reserva confirmada</div>
                                <div class="text-muted small">{{ $reservation->confirmed_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </li>
                @endif

                @if($reservation->checkout_at)
                    <li class="px-3 py-2 border-bottom">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-box-open text-info fa-fw mt-1 mr-2"></i>
                            <div class="flex-grow-1 text-break">
                                <div class="font-weight-bold small mb-0">Itens retirados</div>
                                <div class="text-muted small">{{ $reservation->checkout_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </li>
                @endif

                @if($reservation->returned_at)
                    <li class="px-3 py-2 border-bottom">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-undo text-success fa-fw mt-1 mr-2"></i>
                            <div class="flex-grow-1 text-break">
                                <div class="font-weight-bold small mb-0">Itens devolvidos</div>
                                <div class="text-muted small">{{ $reservation->returned_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </li>
                @endif
            @endif
        </ul>
    </div>
</div>
