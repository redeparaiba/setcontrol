<?php

namespace Tests\Feature\User;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserReservationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $otherUser;
    protected Equipment $equipment;
    protected Kit $kit;

    protected function setUp(): void
    {
        parent::setUp();
        
        $userRole = Role::create(['name' => 'User', 'slug' => 'user']);

        $this->user = User::factory()->create(['role_id' => $userRole->id]);
        $this->otherUser = User::factory()->create(['role_id' => $userRole->id]);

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

    public function test_user_can_view_own_reservations(): void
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

        $response = $this->actingAs($this->user)
            ->get(route('user.reservations.index'));

        $response->assertStatus(200);
        $response->assertViewHas('reservations');
    }

    public function test_user_can_create_reservation(): void
    {
        // O formulário envia os equipamentos como um array dinâmico de items
        $reservationData = [
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'items' => [
                ['equipment_id' => $this->equipment->id, 'quantity' => 1],
            ],
            'department' => 'Tecnologia',
            'start_date' => now()->addDay()->format('Y-m-d\TH:i'),
            'end_date' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'purpose' => 'Video recording',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('user.reservations.store'), $reservationData);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'user_id' => $this->user->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'purpose' => 'Video recording',
        ]);
    }

    public function test_user_can_view_own_reservation_details(): void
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

        $response = $this->actingAs($this->user)
            ->get(route('user.reservations.show', $reservation));

        $response->assertStatus(200);
        $response->assertViewHas('reservation');
    }

    public function test_user_cannot_view_other_user_reservation(): void
    {
        $otherReservation = Reservation::create([
            'user_id' => $this->otherUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('user.reservations.show', $otherReservation));

        $response->assertStatus(403);
    }

    public function test_user_can_cancel_own_pending_reservation(): void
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

        $response = $this->actingAs($this->user)
            ->post(route('user.reservations.cancel', $reservation));

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_user_cannot_cancel_other_user_reservation(): void
    {
        $otherReservation = Reservation::create([
            'user_id' => $this->otherUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('user.reservations.cancel', $otherReservation));

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_reservations(): void
    {
        $response = $this->get(route('user.reservations.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_gestor_can_view_all_reservations_and_open_another_users_reservation(): void
    {
        $gestor = User::factory()->create([
            'role_id' => Role::where('slug', 'gestor')->value('id'),
        ]);

        $own = Reservation::create([
            'user_id' => $gestor->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Gestor',
            'status' => 'pending',
        ]);

        $other = Reservation::create([
            'user_id' => $this->otherUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(4),
            'purpose' => 'Outro',
            'status' => 'pending',
        ]);

        $index = $this->actingAs($gestor)->get(route('user.reservations.index'));
        $index->assertStatus(200);
        $index->assertSee((string) $own->id);
        $index->assertSee((string) $other->id);
        $index->assertSee($this->otherUser->name);

        $show = $this->actingAs($gestor)->get(route('user.reservations.show', $other));
        $show->assertStatus(200);
        $show->assertSee($this->otherUser->name);
        $show->assertDontSee('Cancelar Reserva');
    }

    public function test_gestor_cannot_cancel_another_users_reservation(): void
    {
        $gestor = User::factory()->create([
            'role_id' => Role::where('slug', 'gestor')->value('id'),
        ]);

        $otherReservation = Reservation::create([
            'user_id' => $this->otherUser->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $this->equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Test',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($gestor)
            ->post(route('user.reservations.cancel', $otherReservation));

        $response->assertStatus(403);
    }
}
