<?php

namespace Tests\Unit\Services;

use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    protected UserService $userService;
    protected Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->userService = new UserService();
        
        $this->adminRole = Role::create([
            'name' => 'Administrador',
            'slug' => 'admin',
            'description' => 'Administrador do sistema',
        ]);
    }

    public function test_can_create_user(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role_id' => $this->adminRole->id,
        ];

        $user = $this->userService->create($userData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_can_update_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $updatedUser = $this->userService->update($user, [
            'name' => 'Updated Name',
        ]);

        $this->assertEquals('Updated Name', $updatedUser->name);
    }

    public function test_update_user_with_password(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);
        $oldPassword = $user->password;

        $updatedUser = $this->userService->update($user, [
            'password' => 'newpassword123',
        ]);

        $this->assertNotEquals($oldPassword, $updatedUser->password);
        $this->assertTrue(Hash::check('newpassword123', $updatedUser->password));
    }

    public function test_update_user_without_password_keeps_old_password(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);
        $oldPassword = $user->password;

        $updatedUser = $this->userService->update($user, [
            'name' => 'New Name',
            'password' => '',
        ]);

        $this->assertEquals($oldPassword, $updatedUser->password);
    }

    public function test_can_delete_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $result = $this->userService->delete($user);

        $this->assertTrue($result);
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_can_activate_user(): void
    {
        $user = User::factory()->create([
            'role_id' => $this->adminRole->id,
            'active' => false,
        ]);

        $activatedUser = $this->userService->activate($user);

        $this->assertTrue($activatedUser->active);
    }

    public function test_can_deactivate_user(): void
    {
        $user = User::factory()->create([
            'role_id' => $this->adminRole->id,
            'active' => true,
        ]);

        $deactivatedUser = $this->userService->deactivate($user);

        $this->assertFalse($deactivatedUser->active);
    }

    public function test_can_change_user_role(): void
    {
        $newRole = Role::create([
            'name' => 'User',
            'slug' => 'user',
            'description' => 'Usuário comum',
        ]);

        $user = User::factory()->create(['role_id' => $this->adminRole->id]);

        $updatedUser = $this->userService->changeRole($user, $newRole->id);

        $this->assertEquals($newRole->id, $updatedUser->role_id);
        $this->assertEquals('User', $updatedUser->role->name);
    }

    public function test_can_reset_password(): void
    {
        $user = User::factory()->create([
            'role_id' => $this->adminRole->id,
            'login_attempts' => 5,
            'locked_until' => now()->addMinutes(30),
        ]);

        $updatedUser = $this->userService->resetPassword($user, 'newpassword');

        $this->assertTrue(Hash::check('newpassword', $updatedUser->password));
        $this->assertEquals(0, $updatedUser->login_attempts);
        $this->assertNull($updatedUser->locked_until);
    }

    public function test_can_unlock_user(): void
    {
        $user = User::factory()->create([
            'role_id' => $this->adminRole->id,
            'login_attempts' => 5,
            'locked_until' => now()->addMinutes(30),
        ]);

        $unlockedUser = $this->userService->unlock($user);

        $this->assertEquals(0, $unlockedUser->login_attempts);
        $this->assertNull($unlockedUser->locked_until);
    }
}
