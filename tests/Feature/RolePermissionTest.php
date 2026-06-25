<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    private function superAdmin(): User
    {
        return User::where('email', 'superadmin@example.com')->firstOrFail();
    }

    public function test_super_admin_bypasses_all_permission_checks(): void
    {
        $superAdmin = $this->superAdmin();

        $this->assertTrue($superAdmin->can('delete roles'));
        $this->assertTrue($superAdmin->can('a permission that does not exist'));
    }

    public function test_admin_has_limited_permissions(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertTrue($admin->can('create roles'));
        $this->assertFalse($admin->can('delete roles'));
    }

    public function test_super_admin_can_create_a_role_with_permissions(): void
    {
        $response = $this->actingAs($this->superAdmin())->post(route('roles.store'), [
            'name' => 'Editor',
            'permissions' => ['view roles', 'edit roles'],
        ]);

        $response->assertRedirect(route('roles.index'));
        $role = Role::where('name', 'Editor')->first();
        $this->assertNotNull($role);
        $this->assertEqualsCanonicalizing(['view roles', 'edit roles'], $role->permissions->pluck('name')->toArray());
    }

    public function test_super_admin_can_create_a_permission(): void
    {
        $response = $this->actingAs($this->superAdmin())->post(route('permissions.store'), [
            'name' => 'publish posts',
        ]);

        $response->assertRedirect(route('permissions.index'));
        $this->assertDatabaseHas('permissions', ['name' => 'publish posts']);
    }

    public function test_super_admin_role_cannot_be_deleted(): void
    {
        $role = Role::where('name', 'Super Admin')->firstOrFail();

        $response = $this->actingAs($this->superAdmin())->delete(route('roles.destroy', $role));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['name' => 'Super Admin']);
    }

    public function test_roles_can_be_assigned_to_a_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->superAdmin())->put(route('users.update', $user), [
            'roles' => ['Admin'],
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertTrue($user->fresh()->hasRole('Admin'));
    }

    public function test_user_without_permission_cannot_access_roles(): void
    {
        $user = User::factory()->create();
        $user->assignRole('User');

        $response = $this->actingAs($user)->get(route('roles.index'));

        $response->assertForbidden();
    }
}
