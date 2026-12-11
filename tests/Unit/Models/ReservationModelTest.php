<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationModelTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();
        
        $role = Role::create(['name' => 'User', 'slug' => 'user']);
        $this->user = User::factory()->create(['role_id' => $role->id]);
        
        $category = Category::create(['name' => 'Câmeras', 'slug' => 'cameras', 'active' => true]);
        $this->equipment = Equipment::factory()->create(['category_id' => $category->id]);
    }

    public function test_reservation_belongs_to_user(): void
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

        $this->assertInstanceOf(User::class, $reservation->user);
    }

    public function test_reservation_morphs_to_reservable(): void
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

        $this->assertInstanceOf(Equipment::class, $reservation->reservable);
    }

    public function test_scope_active_filters_active_reservations(): void
    {
        Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(6),
            'purpose' => 'Test',
            'status' => 'cancelled',
        ]);

        $activeCount = Reservation::active()->count();

        $this->assertEquals(1, $activeCount);
    }

    public function test_is_pending_returns_true_for_pending_status(): void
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

        $this->assertTrue($reservation->isPending());
    }

    public function test_can_be_cancelled_returns_true_for_pending(): void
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

        $this->assertTrue($reservation->canBeCancelled());
    }

    public function test_can_be_cancelled_returns_false_for_completed(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->subDays(2),
            'end_date' => now()->subDay(),
            'purpose' => 'Test',
            'status' => 'completed',
        ]);

        $this->assertFalse($reservation->canBeCancelled());
    }

    public function test_get_status_label_returns_correct_translation(): void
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

        $this->assertEquals('Pendente', $reservation->status_label);
    }

    public function test_get_status_color_returns_correct_color(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'confirmed',
        ]);

        $this->assertEquals('info', $reservation->status_color);
    }
}
