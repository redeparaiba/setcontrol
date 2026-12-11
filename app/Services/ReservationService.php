<?php

namespace App\Services;

use App\Enums\EquipmentStatus;
use App\Enums\ReservationStatus;
use App\Models\ActivityLog;
use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function create(array $data): Reservation
    {
        $reservation = DB::transaction(function () use ($data) {
            $items = $data['items'] ?? [];
            unset($data['items']);

            $data['user_id'] = $data['user_id'] ?? Auth::id();

            $settingKey = ($data['reservable_type'] ?? '') === Reservation::RESERVABLE_KIT
                ? 'require_approval_kits'
                : 'require_approval_itens';
            $requireApproval = Setting::get($settingKey, false);
            $data['status'] = $requireApproval ? ReservationStatus::Pending : ReservationStatus::Confirmed;

            if (!$requireApproval) {
                $data['confirmed_at'] = now();
            }

            $reservation = Reservation::create($data);

            if (!empty($items)) {
                foreach ($items as $item) {
                    $reservation->items()->create([
                        'equipment_id' => $item['equipment_id'],
                        'quantity' => $item['quantity'] ?? 1,
                        'selected_options' => $item['selected_options'] ?? null,
                        'notes' => $item['notes'] ?? null,
                    ]);
                }
            }

            $reservation = $reservation->load(['reservable', 'items.equipment', 'user']);

            // Decrementa estoque e atualiza status dos itens ao criar
            $this->decrementEquipmentQuantities($reservation);
            $this->applyItemStatuses($reservation, EquipmentStatus::Reserved);

            return $reservation;
        });

        try {
            $this->notificationService->notifyReservationCreated($reservation);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de reserva criada.', [
                'reservation_id' => $reservation->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        return DB::transaction(function () use ($reservation, $data) {
            $items = $data['items'] ?? null;
            unset($data['items']);

            $reservation->update($data);

            if ($items !== null) {
                $reservation->items()->delete();
                foreach ($items as $item) {
                    $reservation->items()->create([
                        'equipment_id' => $item['equipment_id'],
                        'quantity' => $item['quantity'] ?? 1,
                        'selected_options' => $item['selected_options'] ?? null,
                        'notes' => $item['notes'] ?? null,
                    ]);
                }
            }

            return $reservation->fresh()->load(['reservable', 'items.equipment', 'user']);
        });
    }

    public function cancel(Reservation $reservation, ?string $reason = null): Reservation
    {
        if (!$reservation->canBeCancelled()) {
            throw new \LogicException(
                "A reserva #{$reservation->id} não pode ser cancelada pois está com status '{$reservation->status_label}'."
            );
        }

        $reservation = DB::transaction(function () use ($reservation, $reason) {
            $reservation->load(['reservable', 'items.equipment']);
            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => ReservationStatus::Cancelled,
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id(),
                'cancellation_reason' => $reason,
            ]);

            $this->logActivity($reservation, 'reservation.cancel', "Reserva #{$reservation->id} cancelada", [
                'status' => $oldStatus,
            ], [
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
            ]);

            // Devolve estoque e recalcula status dos itens após cancelamento
            $this->incrementEquipmentQuantities($reservation);
            $this->restoreItemStatuses($reservation);

            return $reservation->fresh();
        });

        try {
            if (Auth::user()?->canAccessAdmin()) {
                $this->notificationService->notifyReservationCancelled($reservation);
            }
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de reserva cancelada.', [
                'reservation_id' => $reservation->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    public function confirm(Reservation $reservation): Reservation
    {
        $reservation = DB::transaction(function () use ($reservation) {
            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => ReservationStatus::Confirmed,
                'confirmed_at' => now(),
            ]);

            $this->logActivity($reservation, 'reservation.confirm', "Reserva #{$reservation->id} confirmada", [
                'status' => $oldStatus,
            ], [
                'status' => 'confirmed',
            ]);

            // Quantity já foi decrementada em create(); aqui apenas reaplica status
            $reservation = $reservation->fresh()->load(['reservable', 'items.equipment']);
            $this->applyItemStatuses($reservation, EquipmentStatus::Reserved);

            return $reservation;
        });

        try {
            $this->notificationService->notifyReservationConfirmed($reservation);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de reserva confirmada.', [
                'reservation_id' => $reservation->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    public function checkout(Reservation $reservation, array $itemsData = []): Reservation
    {
        $reservation = DB::transaction(function () use ($reservation, $itemsData) {
            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => ReservationStatus::InUse,
                'checkout_at' => now(),
            ]);

            $reservation->load(['reservable', 'items.equipment']);

            // Quantity permanece decrementada; apenas altera status para in_use
            $this->applyItemStatuses($reservation, EquipmentStatus::InUse);

            $this->logActivity($reservation, 'reservation.checkout', "Retirada da reserva #{$reservation->id}", [
                'status' => $oldStatus,
            ], array_filter([
                'status' => 'in_use',
                'reservation_id' => $reservation->id,
                'items_data' => $itemsData ?: null,
            ]));

            return $reservation->fresh();
        });

        try {
            $this->notificationService->notifyReservationCheckout($reservation);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de retirada de equipamento.', [
                'reservation_id' => $reservation->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    public function checkin(Reservation $reservation, array $itemsData = [], ?string $notes = null): Reservation
    {
        $reservation = DB::transaction(function () use ($reservation, $itemsData, $notes) {
            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => ReservationStatus::Completed,
                'returned_at' => now(),
            ]);

            $reservation->load(['reservable', 'items.equipment']);

            // Devolve estoque e recalcula status com base em outras reservas ativas
            $this->incrementEquipmentQuantities($reservation);
            $this->restoreItemStatuses($reservation);

            $this->logActivity($reservation, 'reservation.checkin', "Devolução da reserva #{$reservation->id}", [
                'status' => $oldStatus,
            ], array_filter([
                'status' => 'completed',
                'reservation_id' => $reservation->id,
                'items_data' => $itemsData ?: null,
                'notes' => $notes,
            ]));

            return $reservation->fresh();
        });

        try {
            $this->notificationService->notifyReservationCheckin($reservation);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar notificação de devolução de equipamento.', [
                'reservation_id' => $reservation->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return $reservation;
    }

    // ── Gestão de estoque (quantity) ─────────────────────────────────────

    /**
     * Decrementa a quantidade disponível de cada equipamento ao criar uma reserva.
     * Aplica-se apenas a reservas de equipamentos (não kits).
     */
    protected function decrementEquipmentQuantities(Reservation $reservation): void
    {
        if (!$reservation->reservable instanceof Equipment) {
            return;
        }

        $reservation->loadMissing('items.equipment');

        foreach ($reservation->items as $item) {
            $equipment = $item->equipment;
            if (!$equipment || $equipment->status->isAdminLocked()) {
                continue;
            }

            $newQty = max(0, $equipment->quantity - $item->quantity);
            $equipment->update(['quantity' => $newQty]);
            // Recarrega para que applyItemStatuses veja o valor atualizado
            $item->setRelation('equipment', $equipment->fresh());
        }
    }

    /**
     * Incrementa a quantidade disponível de cada equipamento ao cancelar ou devolver uma reserva.
     * Aplica-se apenas a reservas de equipamentos (não kits).
     */
    protected function incrementEquipmentQuantities(Reservation $reservation): void
    {
        if (!$reservation->reservable instanceof Equipment) {
            return;
        }

        $reservation->loadMissing('items.equipment');

        foreach ($reservation->items as $item) {
            $equipment = $item->equipment;
            if (!$equipment || $equipment->status->isAdminLocked()) {
                continue;
            }

            $newQty = $equipment->quantity + $item->quantity;
            $equipment->update(['quantity' => $newQty]);
            $item->setRelation('equipment', $equipment->fresh());
        }
    }

    // ── Helpers de status ────────────────────────────────────────────────

    /**
     * Aplica o status alvo nos itens da reserva com base na quantidade disponível restante.
     *
     * Para equipamentos: altera o status somente se quantity <= 0 (estoque esgotado).
     * Para kits: sempre atualiza (kit é reservado como unidade única).
     */
    protected function applyItemStatuses(Reservation $reservation, EquipmentStatus $targetStatus): void
    {
        $reservable = $reservation->reservable;

        if ($reservable instanceof Kit) {
            if (!$reservable->status->isAdminLocked()) {
                $reservable->update(['status' => $targetStatus]);
            }
            return;
        }

        if ($reservable instanceof Equipment) {
            $reservation->loadMissing('items.equipment');

            foreach ($reservation->items as $item) {
                $equipment = $item->equipment;
                if (!$equipment || $equipment->status->isAdminLocked()) {
                    continue;
                }

                // Aplica o status alvo somente quando o estoque foi totalmente esgotado
                if ($equipment->quantity <= 0) {
                    $equipment->update(['status' => $targetStatus]);
                }
            }
        }
    }

    /**
     * Recalcula o status de todos os itens da reserva com base nas demais reservas ativas.
     * Chamado após cancelamento ou devolução.
     */
    protected function restoreItemStatuses(Reservation $reservation): void
    {
        $reservable = $reservation->reservable;

        if ($reservable instanceof Kit) {
            $this->syncReservableStatusFromActiveReservations($reservable);
            return;
        }

        if ($reservable instanceof Equipment) {
            $reservation->loadMissing('items.equipment');

            foreach ($reservation->items as $item) {
                if ($item->equipment) {
                    $this->syncEquipmentItemStatus($item->equipment);
                }
            }
        }
    }

    /**
     * Recalcula o status de um equipamento com base na quantidade disponível e nas reservas ativas.
     *
     * Regras:
     *  - quantity > 0 → disponível (ainda há estoque para novas reservas)
     *  - quantity == 0 + reserva in_use → em uso
     *  - quantity == 0 + reserva confirmed/pending → reservado
     *  - quantity == 0 + sem reservas ativas → disponível (safety net)
     */
    protected function syncEquipmentItemStatus(Equipment $equipment): void
    {
        $equipment->refresh();

        if ($equipment->status->isAdminLocked()) {
            return;
        }

        // Se ainda há estoque disponível, o equipamento está disponível para reservas
        if ($equipment->quantity > 0) {
            if ($equipment->status !== EquipmentStatus::Available) {
                $equipment->update(['status' => EquipmentStatus::Available]);
            }
            return;
        }

        // Estoque = 0: verifica reservas ativas para definir o status exato
        $hasInUse = ReservationItem::where('equipment_id', $equipment->id)
            ->whereHas('reservation', fn ($q) => $q->where('status', ReservationStatus::InUse))
            ->exists();

        if ($hasInUse) {
            if ($equipment->status !== EquipmentStatus::InUse) {
                $equipment->update(['status' => EquipmentStatus::InUse]);
            }
            return;
        }

        $hasActive = ReservationItem::where('equipment_id', $equipment->id)
            ->whereHas('reservation', fn ($q) => $q->whereIn('status', [
                ReservationStatus::Confirmed,
                ReservationStatus::Pending,
            ]))
            ->exists();

        if ($hasActive) {
            if ($equipment->status !== EquipmentStatus::Reserved) {
                $equipment->update(['status' => EquipmentStatus::Reserved]);
            }
            return;
        }

        // Sem reservas ativas e quantity == 0: safety net, restaura disponibilidade
        if ($equipment->status !== EquipmentStatus::Available) {
            $equipment->update(['status' => EquipmentStatus::Available]);
        }
    }

    protected function logActivity(
        Reservation $reservation,
        string $action,
        string $description,
        array $oldValues = [],
        array $newValues = []
    ): void {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => Reservation::class,
            'subject_id' => $reservation->id,
            'description' => $description,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Recalcula status do kit com base em reservas ativas.
     * Para Equipment, delega para syncEquipmentItemStatus.
     */
    public function syncReservableStatusFromActiveReservations(?Model $reservable): void
    {
        if ($reservable === null || ! ($reservable instanceof Equipment || $reservable instanceof Kit)) {
            return;
        }

        if ($reservable instanceof Equipment) {
            $this->syncEquipmentItemStatus($reservable);
            return;
        }

        // Kit
        $reservable->refresh();

        if ($reservable->status->isAdminLocked()) {
            return;
        }

        $hasInUse = $reservable->reservations()->where('status', ReservationStatus::InUse)->exists();
        if ($hasInUse) {
            if ($reservable->status !== EquipmentStatus::InUse) {
                $reservable->update(['status' => EquipmentStatus::InUse]);
            }
            return;
        }

        $hasConfirmed = $reservable->reservations()
            ->whereIn('status', [ReservationStatus::Confirmed, ReservationStatus::Pending])
            ->exists();
        if ($hasConfirmed) {
            if ($reservable->status !== EquipmentStatus::Reserved) {
                $reservable->update(['status' => EquipmentStatus::Reserved]);
            }
            return;
        }

        if ($reservable->status !== EquipmentStatus::Available) {
            $reservable->update(['status' => EquipmentStatus::Available]);
        }
    }

    public function checkAvailability(string $reservableType, int $reservableId, string $startDate, string $endDate, ?int $excludeReservationId = null): bool
    {
        $query = Reservation::where('reservable_type', $reservableType)
            ->where('reservable_id', $reservableId)
            ->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Confirmed, ReservationStatus::InUse])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            });

        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        return $query->doesntExist();
    }
}
