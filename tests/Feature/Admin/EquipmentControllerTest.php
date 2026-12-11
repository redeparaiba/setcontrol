<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $regularUser;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $rootRole = Role::create(['name' => 'Root', 'slug' => 'root']);
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $userRole = Role::create(['name' => 'User', 'slug' => 'user']);

        $this->adminUser = User::factory()->create(['role_id' => $adminRole->id]);
        $this->regularUser = User::factory()->create(['role_id' => $userRole->id]);

        $this->category = Category::create([
            'name' => 'Câmeras',
            'slug' => 'cameras',
            'active' => true,
        ]);
    }

    public function test_admin_can_view_equipment_list(): void
    {
        Equipment::factory()->count(3)->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.equipments.index'));

        $response->assertStatus(200);
        $response->assertViewHas('equipments');
    }

    public function test_admin_can_view_create_equipment_form(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.equipments.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.equipments.create');
    }

    public function test_admin_can_create_equipment(): void
    {
        $equipmentData = [
            'category_id' => $this->category->id,
            'name' => 'Canon EOS R5',
            'brand' => 'Canon',
            'model' => 'EOS R5',
            'status' => 'available',
            'quantity' => 1,
        ];

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.equipments.store'), $equipmentData);

        $response->assertRedirect();
        $this->assertDatabaseHas('equipments', ['name' => 'Canon EOS R5']);
    }

    public function test_admin_can_view_equipment_details(): void
    {
        $equipment = Equipment::factory()->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.equipments.show', $equipment));

        $response->assertStatus(200);
        $response->assertViewHas('equipment');
    }

    public function test_admin_can_update_equipment(): void
    {
        $equipment = Equipment::factory()->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->adminUser)
            ->put(route('admin.equipments.update', $equipment), [
                'category_id' => $this->category->id,
                'name' => 'Updated Equipment Name',
                'status' => 'available',
                'quantity' => 1,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('equipments', ['name' => 'Updated Equipment Name']);
    }

    public function test_admin_can_delete_equipment(): void
    {
        $equipment = Equipment::factory()->create(['category_id' => $this->category->id]);

        $response = $this->actingAs($this->adminUser)
            ->delete(route('admin.equipments.destroy', $equipment));

        $response->assertRedirect();
        $this->assertSoftDeleted('equipments', ['id' => $equipment->id]);
    }

    public function test_admin_can_update_equipment_status(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->patch(route('admin.equipments.update-status', $equipment), [
                'status' => 'maintenance',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'status' => 'maintenance',
        ]);
    }

    public function test_regular_user_cannot_access_admin_equipment_routes(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.equipments.index'));

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.equipments.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_create_equipment_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.equipments.store'), []);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_create_equipment_without_quantity_uses_default_value(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.equipments.store'), [
                'name' => 'Tripé Profissional',
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('equipments', [
            'name'     => 'Tripé Profissional',
            'quantity' => 1,
        ]);
    }

    public function test_create_equipment_with_empty_quantity_uses_default_value(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.equipments.store'), [
                'name'     => 'Microfone Condensador',
                'quantity' => '',
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('equipments', [
            'name'     => 'Microfone Condensador',
            'quantity' => 1,
        ]);
    }
}
