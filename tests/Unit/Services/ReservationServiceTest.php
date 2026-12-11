<?php

namespace Tests\Unit\Services;

use App\Enums\EquipmentStatus;
use App\Enums\ReservationStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Role;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ReservationService $reservationService;
    protected User $user;
    protected Equipment $equipment;
    protected Kit $kit;

    protected function setUp(): void
    {
        parent::setUp();

        $notificationService = $this->createMock(NotificationService::class);
        $this->reservationService = new ReservationService($notificationService);
        
        $role = Role::create([
            'name' => 'User',
            'slug' => 'user',
        ]);

        $this->user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($this->user);

        $category = Category::create([
            'name' => 'Câmeras',
            'slug' => 'cameras',
            'active' => true,
        ]);

        $this->equipment = Equipment::factory()->create([
            'category_id' => $category->id,
            'status' => 'available',
        ]);

        $this->kit = Kit::create([
            'name' => 'Kit Básico',
            'status' => 'available',
        ]);
    }

    public function test_can_create_reservation_for_equipment(): void
    {
        $data = [
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay()->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'purpose' => 'Gravação de vídeo',
        ];

        $reservation = $this->reservationService->create($data);

        $this->assertInstanceOf(Reservation::class, $reservation);
        $this->assertEquals($this->user->id, $reservation->user_id);
        // require_approval padrão false → reserva já confirmada (ReservationService::create)
        $this->assertEquals(ReservationStatus::Confirmed, $reservation->status);
        $this->assertNotNull($reservation->confirmed_at);
        $this->assertEquals($this->equipment->id, $reservation->reservable_id);
    }

    public function test_can_create_reservation_for_kit(): void
    {
        $data = [
            'reservable_type' => Reservation::RESERVABLE_KIT,
            'reservable_id' => $this->kit->id,
            'start_date' => now()->addDay()->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'purpose' => 'Evento externo',
        ];

        $reservation = $this->reservationService->create($data);

        $this->assertEquals(Reservation::RESERVABLE_KIT, $reservation->reservable_type);
        $this->assertEquals($this->kit->id, $reservation->reservable_id);
    }

    public function test_can_confirm_reservation(): void
    {
        // Simula o estado após create(): quantity decrementada de 1 para 0
        $this->equipment->update(['quantity' => 0]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $reservation->items()->create([
            'equipment_id' => $this->equipment->id,
            'quantity' => 1,
        ]);

        $confirmedReservation = $this->reservationService->confirm($reservation);

        $this->assertEquals(ReservationStatus::Confirmed, $confirmedReservation->status);
        $this->equipment->refresh();
        $this->assertEquals(EquipmentStatus::Reserved, $this->equipment->status);
    }

    public function test_can_cancel_reservation(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $cancelledReservation = $this->reservationService->cancel($reservation, 'Mudança de planos');

        $this->assertEquals(ReservationStatus::Cancelled, $cancelledReservation->status);
        $this->assertEquals('Mudança de planos', $cancelledReservation->cancellation_reason);
        $this->assertNotNull($cancelledReservation->cancelled_at);
        $this->assertEquals($this->user->id, $cancelledReservation->cancelled_by);
    }

    public function test_cancel_confirmed_reservation_restores_equipment_to_available(): void
    {
        // Simula o estado após create(): status reservado e quantity decrementada para 0
        $this->equipment->update(['status' => 'reserved', 'quantity' => 0]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'confirmed',
        ]);

        $reservation->items()->create([
            'equipment_id' => $this->equipment->id,
            'quantity' => 1,
        ]);

        $this->reservationService->cancel($reservation, 'Motivo');

        $this->equipment->refresh();
        $this->assertEquals(EquipmentStatus::Available, $this->equipment->status);
    }

    public function test_can_checkout_reservation(): void
    {
        // Simula o estado após create(): status reservado e quantity decrementada para 0
        $this->equipment->update(['status' => 'reserved', 'quantity' => 0]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now(),
            'end_date' => now()->addDay(),
            'purpose' => 'Test',
            'status' => 'confirmed',
        ]);

        $reservation->items()->create([
            'equipment_id' => $this->equipment->id,
            'quantity' => 1,
        ]);

        $checkoutReservation = $this->reservationService->checkout($reservation);

        $this->assertEquals(ReservationStatus::InUse, $checkoutReservation->status);
        $this->equipment->refresh();
        $this->assertEquals(EquipmentStatus::InUse, $this->equipment->status);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => Reservation::class,
            'subject_id' => $reservation->id,
            'action' => 'reservation.checkout',
        ]);
    }

    public function test_can_checkin_reservation(): void
    {
        // Simula o estado após checkout(): status em_uso e quantity = 0 (decrementada em create)
        $this->equipment->update(['status' => 'in_use', 'quantity' => 0]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->subDay(),
            'end_date' => now(),
            'purpose' => 'Test',
            'status' => 'in_use',
        ]);

        $reservation->items()->create([
            'equipment_id' => $this->equipment->id,
            'quantity' => 1,
        ]);

        $checkinReservation = $this->reservationService->checkin($reservation, [], 'Tudo OK');

        $this->assertEquals(ReservationStatus::Completed, $checkinReservation->status);
        $this->equipment->refresh();
        $this->assertEquals(EquipmentStatus::Available, $this->equipment->status);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => Reservation::class,
            'subject_id' => $reservation->id,
            'action' => 'reservation.checkin',
        ]);
    }

    public function test_check_availability_returns_true_when_available(): void
    {
        $isAvailable = $this->reservationService->checkAvailability(
            Reservation::RESERVABLE_EQUIPMENT,
            $this->equipment->id,
            now()->addDays(5)->format('Y-m-d H:i:s'),
            now()->addDays(7)->format('Y-m-d H:i:s')
        );

        $this->assertTrue($isAvailable);
    }

    public function test_check_availability_returns_false_when_conflict(): void
    {
        Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(7),
            'purpose' => 'Existing reservation',
            'status' => 'confirmed',
        ]);

        $isAvailable = $this->reservationService->checkAvailability(
            Reservation::RESERVABLE_EQUIPMENT,
            $this->equipment->id,
            now()->addDays(6)->format('Y-m-d H:i:s'),
            now()->addDays(8)->format('Y-m-d H:i:s')
        );

        $this->assertFalse($isAvailable);
    }

    public function test_check_availability_excludes_specified_reservation(): void
    {
        $existingReservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(7),
            'purpose' => 'Existing reservation',
            'status' => 'confirmed',
        ]);

        $isAvailable = $this->reservationService->checkAvailability(
            Reservation::RESERVABLE_EQUIPMENT,
            $this->equipment->id,
            now()->addDays(6)->format('Y-m-d H:i:s'),
            now()->addDays(8)->format('Y-m-d H:i:s'),
            $existingReservation->id
        );

        $this->assertTrue($isAvailable);
    }
}
