<?php

namespace Tests\Unit\Models;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    protected Role $rootRole;
    protected Role $adminRole;
    protected Role $userRole;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->rootRole = Role::create(['name' => 'Root', 'slug' => 'root']);
        $this->adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $this->userRole = Role::create(['name' => 'User', 'slug' => 'user']);
    }

    public function test_user_belongs_to_role(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $this->assertInstanceOf(Role::class, $user->role);
        $this->assertEquals('Admin', $user->role->name);
    }

    public function test_is_root_returns_true_for_root_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->rootRole->id]);

        $this->assertTrue($user->isRoot());
    }

    public function test_is_root_returns_false_for_non_root_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $this->assertFalse($user->isRoot());
    }

    public function test_is_admin_returns_true_for_admin_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $this->assertTrue($user->isAdmin());
    }

    public function test_is_admin_or_higher_returns_true_for_root_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->rootRole->id]);

        $this->assertTrue($user->isRoot() || $user->isAdmin());
    }

    public function test_scope_active_filters_active_users(): void
    {
        User::factory()->create(['role_id' => $this->userRole->id, 'active' => true]);
        User::factory()->create(['role_id' => $this->userRole->id, 'active' => true]);
        User::factory()->create(['role_id' => $this->userRole->id, 'active' => false]);

        $activeUsers = User::active()->count();

        $this->assertEquals(2, $activeUsers);
    }

    public function test_scope_by_role_filters_by_role_slug(): void
    {
        User::factory()->create(['role_id' => $this->adminRole->id]);
        User::factory()->create(['role_id' => $this->userRole->id]);
        User::factory()->create(['role_id' => $this->userRole->id]);

        $userCount = User::byRole('user')->count();

        $this->assertEquals(2, $userCount);
    }

    public function test_adminlte_profile_url_returns_correct_route(): void
    {
        $user = User::factory()->create(['role_id' => $this->userRole->id]);

        $this->assertEquals('profile.edit', $user->adminlte_profile_url());
    }

    public function test_adminlte_desc_returns_role_name(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $this->assertEquals('Admin', $user->adminlte_desc());
    }
}
