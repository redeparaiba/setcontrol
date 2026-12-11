<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $rootUser;
    protected User $adminUser;
    protected User $regularUser;
    protected Role $adminRole;
    protected Role $userRole;

    protected function setUp(): void
    {
        parent::setUp();
        
        $rootRole = Role::create(['name' => 'Root', 'slug' => 'root']);
        $this->adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $this->userRole = Role::create(['name' => 'User', 'slug' => 'user']);

        $this->rootUser = User::factory()->create(['role_id' => $rootRole->id]);
        $this->adminUser = User::factory()->create(['role_id' => $this->adminRole->id]);
        $this->regularUser = User::factory()->create(['role_id' => $this->userRole->id]);
    }

    public function test_admin_cannot_view_user_list(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    public function test_admin_cannot_create_user(): void
    {
        $userData = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $this->userRole->id,
        ];

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.users.store'), $userData);

        $response->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'newuser@example.com']);
    }

    public function test_admin_cannot_view_user_details(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.users.show', $this->regularUser));

        $response->assertForbidden();
    }

    public function test_admin_cannot_activate_user(): void
    {
        $inactiveUser = User::factory()->create([
            'role_id' => $this->userRole->id,
            'active' => false,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.users.activate', $inactiveUser));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $inactiveUser->id,
            'active' => false,
        ]);
    }

    public function test_admin_cannot_deactivate_user(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.users.deactivate', $this->regularUser));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $this->regularUser->id,
            'active' => true,
        ]);
    }

    public function test_root_can_deactivate_another_root_user(): void
    {
        $rootRole = Role::where('slug', 'root')->firstOrFail();
        $secondRoot = User::factory()->create([
            'role_id' => $rootRole->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->rootUser)
            ->put(route('admin.users.update', $secondRoot), [
                'name' => $secondRoot->name,
                'email' => $secondRoot->email,
                'active' => 0,
            ]);

        $response->assertRedirect(route('admin.users.show', $secondRoot));
        $this->assertFalse($secondRoot->fresh()->active);
    }

    public function test_root_cannot_deactivate_self_via_update(): void
    {
        $response = $this->actingAs($this->rootUser)
            ->put(route('admin.users.update', $this->rootUser), [
                'name' => $this->rootUser->name,
                'email' => $this->rootUser->email,
                'active' => 0,
            ]);

        $response->assertSessionHasErrors('active');
        $this->assertTrue($this->rootUser->fresh()->active);
    }

    public function test_root_can_change_user_role(): void
    {
        $response = $this->actingAs($this->rootUser)
            ->post(route('admin.users.change-role', $this->regularUser), [
                'role_id' => $this->adminRole->id,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $this->regularUser->id,
            'role_id' => $this->adminRole->id,
        ]);
    }

    public function test_root_can_change_another_root_users_role(): void
    {
        $rootRole = Role::where('slug', 'root')->firstOrFail();
        $secondRoot = User::factory()->create(['role_id' => $rootRole->id]);

        $response = $this->actingAs($this->rootUser)
            ->put(route('admin.users.update', $secondRoot), [
                'name' => $secondRoot->name,
                'email' => $secondRoot->email,
                'role_id' => $this->adminRole->id,
            ]);

        $response->assertRedirect(route('admin.users.show', $secondRoot));
        $this->assertSame($this->adminRole->id, $secondRoot->fresh()->role_id);
    }

    public function test_root_cannot_change_own_role_via_update(): void
    {
        $originalRoleId = $this->rootUser->role_id;

        $response = $this->actingAs($this->rootUser)
            ->put(route('admin.users.update', $this->rootUser), [
                'name' => $this->rootUser->name,
                'email' => $this->rootUser->email,
                'role_id' => $this->adminRole->id,
            ]);

        $response->assertRedirect(route('admin.users.show', $this->rootUser));
        $this->assertSame($originalRoleId, $this->rootUser->fresh()->role_id);
    }

    public function test_root_cannot_change_own_role_via_change_role_route(): void
    {
        $response = $this->actingAs($this->rootUser)
            ->post(route('admin.users.change-role', $this->rootUser), [
                'role_id' => $this->adminRole->id,
            ]);

        $response->assertForbidden();
    }

    public function test_admin_cannot_unlock_locked_user(): void
    {
        $lockedUser = User::factory()->create([
            'role_id' => $this->userRole->id,
            'login_attempts' => 5,
            'locked_until' => now()->addMinutes(30),
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.users.unlock', $lockedUser));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $lockedUser->id,
            'login_attempts' => 5,
        ]);
    }

    public function test_regular_user_cannot_access_admin_user_routes(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    public function test_admin_cannot_access_settings(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.settings.index'));

        $response->assertForbidden();
    }

    public function test_admin_cannot_access_activity_logs(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.activity-logs.index'));

        $response->assertForbidden();
    }

    public function test_email_must_be_unique_when_creating_user(): void
    {
        $userData = [
            'name' => 'New User',
            'email' => $this->regularUser->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $this->userRole->id,
        ];

        $response = $this->actingAs($this->rootUser)
            ->post(route('admin.users.store'), $userData);

        $response->assertSessionHasErrors(['email']);
    }
}
