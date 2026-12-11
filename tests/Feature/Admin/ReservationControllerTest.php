<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $regularUser;
    protected Equipment $equipment;
    protected Kit $kit;

    protected function setUp(): void
    {
        parent::setUp();
        
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $userRole = Role::create(['name' => 'User', 'slug' => 'user']);

        $this->adminUser = User::factory()->create(['role_id' => $adminRole->id]);
        $this->regularUser = User::factory()->create(['role_id' => $userRole->id]);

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

    public function test_admin_can_view_reservation_list(): void
    {
        Reservation::create([
            'user_id' => $this->regularUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.reservations.index'));

        $response->assertStatus(200);
        $response->assertViewHas('reservations');
    }

    public function test_admin_can_view_create_reservation_form(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.reservations.create'));

        $response->assertStatus(200);
        $response->assertViewHas(['users', 'kits', 'equipments', 'sectors']);
    }

    public function test_admin_can_confirm_reservation(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->regularUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.reservations.confirm', $reservation));

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_cancel_reservation(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->regularUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.reservations.cancel', $reservation), [
                'cancellation_reason' => 'Cancelled by admin',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_admin_can_checkout_reservation(): void
    {
        $reservation = Reservation::create([
            'user_id' => $this->regularUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now(),
            'end_date' => now()->addDay(),
            'purpose' => 'Test',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.reservations.checkout', $reservation));

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'in_use',
        ]);
    }

    public function test_admin_can_checkin_reservation(): void
    {
        $this->equipment->update(['status' => 'in_use']);
        
        $reservation = Reservation::create([
            'user_id' => $this->regularUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->subDay(),
            'end_date' => now(),
            'purpose' => 'Test',
            'status' => 'in_use',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.reservations.checkin', $reservation));

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'completed',
        ]);
    }

    public function test_regular_user_cannot_access_admin_reservation_routes(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.reservations.index'));

        $response->assertStatus(403);
    }
}
