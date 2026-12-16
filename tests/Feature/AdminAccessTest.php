<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([RoleSeeder::class, DepartmentSeeder::class]);

    }

    private function user(RoleSlug $role, array $attrs = []): User
    {
                return User::factory()->create($attrs + ['role_id' => Role::where('slug', $role->value)->value('id'), 'is_active' => true]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/connexion');
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        $user = $this->user(RoleSlug::Admin);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/connexion', ['email' => $user->email, 'password' => 'mauvais']);
        }
        $this->post('/connexion', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->user(RoleSlug::Admin, ['is_active' => false]);
        $this->post('/connexion', ['email' => $user->email, 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_content_editor_cannot_manage_users(): void
    {
        $editor = $this->user(RoleSlug::ContentEditor);
        $this->actingAs($editor)->get('/admin/utilisateurs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/articles')->assertOk();
    }

    public function test_admin_cannot_see_super_admins(): void
    {
        $super = $this->user(RoleSlug::SuperAdmin, ['name' => 'Chef Supreme']);
        $admin = $this->user(RoleSlug::Admin);
        $this->actingAs($admin)->get('/admin/utilisateurs')->assertOk()->assertDontSee('Chef Supreme');
        $this->actingAs($admin)->get("/admin/utilisateurs/{$super->id}/modifier")->assertNotFound();
    }

    public function test_department_manager_only_sees_own_department_members(): void
    {
        [$a, $b] = [Department::first(), Department::skip(1)->first()];
        $manager = $this->user(RoleSlug::DepartmentManager, ['department_id' => $a->id]);
        $a->members()->create(['full_name' => 'Membre Alpha']);
        $b->members()->create(['full_name' => 'Membre Beta']);

        $this->actingAs($manager)->get('/admin/membres')->assertSee('Membre Alpha')->assertDontSee('Membre Beta');
    }

    public function test_user_cannot_delete_self(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $this->actingAs($admin)->delete("/admin/utilisateurs/{$admin->id}")->assertSessionHas('error');
        $this->assertModelExists($admin);
    }
}
