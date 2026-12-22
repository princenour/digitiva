<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Models\AgencyProject;
use App\Models\Client;
use App\Models\Post;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Rôles et permissions : consulter / gérer / supprimer / « ses éléments », et cohérence de config/permissions.php.
 */
class RolesPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([RoleSeeder::class, DepartmentSeeder::class]);
    }

    private function user(RoleSlug $role): User
    {
        return User::factory()->create(['role_id' => Role::where('slug', $role->value)->value('id'), 'is_active' => true]);
    }

    private function project(string $title, User $manager): AgencyProject
    {
        $client = Client::firstOrCreate(['email' => 'awa@example.test'], ['name' => 'Awa', 'type' => 'individual', 'status' => 'active']);

        return AgencyProject::create(['title' => $title, 'client_id' => $client->id, 'manager_id' => $manager->id, 'status' => 'planned', 'priority' => 'medium']);
    }

    private function task(string $title, ?User $assignee, ?AgencyProject $project, User $creator): Task
    {
        return Task::create(['title' => $title, 'status' => 'todo', 'priority' => 'medium', 'created_by' => $creator->id,
            'assignee_id' => $assignee?->id, 'agency_project_id' => $project?->id]);
    }

    // ---------------------------------------------------------------- cohérence de la configuration

    public function test_every_role_permission_is_declared_in_all(): void
    {
        $all = config('permissions.all');
        foreach (config('permissions.roles') as $slug => $permissions) {
            foreach ($permissions as $permission) {
                if ($permission !== '*') {
                    $this->assertContains($permission, $all, "« $permission » (rôle $slug) doit figurer dans permissions.all");
                }
            }
        }
    }

    public function test_every_permission_has_french_and_english_labels(): void
    {
        foreach (config('permissions.all') as $permission) {
            foreach (['fr', 'en'] as $locale) {
                $this->assertNotSame("permissions.$permission", trans("permissions.$permission", [], $locale), "Libellé $locale manquant : $permission");
            }
        }
    }

    public function test_every_role_slug_is_seeded_and_configured(): void
    {
        foreach (RoleSlug::cases() as $slug) {
            $this->assertTrue(Role::where('slug', $slug->value)->exists(), "Rôle non créé par RoleSeeder : {$slug->value}");
            $this->assertArrayHasKey($slug->value, config('permissions.roles'), "Rôle absent de permissions.roles : {$slug->value}");
        }
    }

    public function test_manage_implies_view_but_not_the_reverse(): void
    {
        $this->assertTrue($this->user(RoleSlug::Admin)->hasPermission('tasks.view'));
        $this->assertFalse($this->user(RoleSlug::Observer)->hasPermission('tasks.manage'));
        $this->assertTrue($this->user(RoleSlug::Observer)->hasPermission('tasks.view'));
    }

    // ---------------------------------------------------------------- observateur : lecture seule

    public function test_observer_is_read_only(): void
    {
        $obs = $this->user(RoleSlug::Observer);
        $admin = $this->user(RoleSlug::Admin);
        $task = $this->task('T', $admin, null, $admin);

        $this->actingAs($obs)->get('/admin/taches')->assertOk();
        $this->actingAs($obs)->get("/admin/taches/{$task->id}")->assertOk();
        $this->actingAs($obs)->get('/admin/taches/tableau')->assertOk();
        $this->actingAs($obs)->get('/admin/finance')->assertOk();
        $this->actingAs($obs)->post('/admin/taches', ['title' => 'X', 'status' => 'todo', 'priority' => 'medium'])->assertForbidden();
        $this->actingAs($obs)->put("/admin/taches/{$task->id}", ['title' => 'Y'])->assertForbidden();
        $this->actingAs($obs)->delete("/admin/taches/{$task->id}")->assertForbidden();
        $this->actingAs($obs)->patch("/admin/taches/{$task->id}/statut", ['status' => 'done'])->assertForbidden();
        $this->actingAs($obs)->get('/admin/utilisateurs')->assertForbidden();
        $this->actingAs($obs)->get('/admin/parametres')->assertForbidden();
        $this->assertModelExists($task);
    }

    public function test_read_only_screens_hide_the_add_button(): void
    {
        $obs = $this->user(RoleSlug::Observer);
        $admin = $this->user(RoleSlug::Admin);

        $this->actingAs($obs)->get('/admin/taches')->assertDontSee('/admin/taches/creer');
        $this->actingAs($admin)->get('/admin/taches')->assertSee('/admin/taches/creer');
    }

    // ---------------------------------------------------------------- membre actif : ses éléments

    public function test_member_only_sees_own_projects_and_tasks(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $member = $this->user(RoleSlug::Member);
        $a = $this->project('Projet A', $admin);
        $b = $this->project('Projet B', $admin);
        $a->members()->attach($member->id);
        $this->task('Tache-Mienne', $member, $b, $admin);
        $this->task('Tache-Equipe', $admin, $a, $admin);
        $other = $this->task('Tache-Autre-Projet', $admin, $b, $admin);

        $this->actingAs($member)->get('/admin/taches')
            ->assertOk()->assertSee('Tache-Mienne')->assertSee('Tache-Equipe')->assertDontSee('Tache-Autre-Projet');
        $this->actingAs($member)->get('/admin/projets')->assertOk()->assertSee('Projet A')->assertDontSee('Projet B');
        $this->actingAs($member)->get("/admin/taches/{$other->id}")->assertNotFound();
    }

    public function test_member_can_only_update_own_tasks_and_never_delete(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $member = $this->user(RoleSlug::Member);
        $a = $this->project('Projet A', $admin);
        $a->members()->attach($member->id);
        $mine = $this->task('Mienne', $member, $a, $admin);
        $team = $this->task('Coequipier', $admin, $a, $admin);

        $this->actingAs($member)->patch("/admin/taches/{$mine->id}/statut", ['status' => 'in_progress'])->assertRedirect();
        $this->assertSame('in_progress', $mine->fresh()->status->value);
        $this->actingAs($member)->patch("/admin/taches/{$team->id}/statut", ['status' => 'done'])->assertForbidden();
        $this->assertSame('todo', $team->fresh()->status->value);
        $this->actingAs($member)->delete("/admin/taches/{$mine->id}")->assertForbidden();
        $this->actingAs($member)->post('/admin/taches', ['title' => 'X', 'status' => 'todo', 'priority' => 'medium'])->assertForbidden();
        $this->assertModelExists($mine);
    }

    public function test_member_has_no_access_to_sensitive_modules(): void
    {
        $member = $this->user(RoleSlug::Member);

        foreach (['/admin/factures', '/admin/utilisateurs', '/admin/clients', '/admin/inscriptions', '/admin/finance', '/admin/parametres'] as $url) {
            $this->actingAs($member)->get($url)->assertForbidden();
        }
        foreach (['/admin/membres', '/admin/formations', '/admin/documents'] as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
    }

    public function test_member_can_only_draft_and_only_sees_own_posts(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $member = $this->user(RoleSlug::Member);
        $other = $this->user(RoleSlug::Member);
        Post::create(['title' => 'Article de admin', 'body' => 'x', 'status' => 'draft', 'author_id' => $admin->id]);

        $this->actingAs($member)->post('/admin/articles', ['title' => 'Mon brouillon', 'body' => 'Contenu', 'status' => 'draft'])->assertRedirect();
        $this->actingAs($member)->post('/admin/articles', ['title' => 'Publié direct', 'body' => 'Contenu', 'status' => 'published']);
        $mine = Post::where('title', 'Mon brouillon')->firstOrFail();
        $this->assertDatabaseMissing('posts', ['title' => 'Publié direct']);

        $this->actingAs($member)->get('/admin/articles')->assertSee('Mon brouillon')->assertDontSee('Article de admin');
        $this->actingAs($other)->get("/admin/articles/{$mine->id}")->assertNotFound();
        $this->actingAs($member)->delete("/admin/articles/{$mine->id}")->assertForbidden();
    }

    // ---------------------------------------------------------------- autres rôles

    public function test_treasurer_trainer_and_communication_scopes(): void
    {
        $this->actingAs($t = $this->user(RoleSlug::Treasurer))->get('/admin/factures')->assertOk();
        $this->actingAs($t)->get('/admin/finance')->assertOk();
        $this->actingAs($t)->get('/admin/articles')->assertForbidden();
        $this->actingAs($t)->get('/admin/taches')->assertForbidden();

        $f = $this->user(RoleSlug::Trainer);
        $this->actingAs($f)->get('/admin/formations')->assertOk();
        $this->actingAs($f)->get('/admin/inscriptions')->assertOk();
        $this->actingAs($f)->get('/admin/devis')->assertForbidden();
        $this->actingAs($f)->get('/admin/factures')->assertForbidden();

        $c = $this->user(RoleSlug::CommunicationManager);
        $this->actingAs($c)->get('/admin/site')->assertOk();
        $this->actingAs($c)->get('/admin/finance')->assertForbidden();
        $this->actingAs($c)->post('/admin/articles', ['title' => 'Annonce', 'body' => 'Contenu', 'status' => 'published', 'published_at' => now()->subMinute()->format('Y-m-d H:i:s')]);
        $this->assertDatabaseHas('posts', ['title' => 'Annonce', 'status' => 'published']);
    }

    public function test_every_role_can_open_dashboard_calendar_and_notifications(): void
    {
        foreach (RoleSlug::cases() as $slug) {
            $user = $this->user($slug);
            foreach (['/admin', '/admin/calendrier', '/admin/notifications', '/admin/recherche?q=a'] as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
    }

    public function test_historic_rights_are_preserved_for_admin(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $task = $this->task('A supprimer', $admin, null, $admin);

        $this->actingAs($admin)->get('/admin/utilisateurs')->assertOk();
        $this->actingAs($admin)->delete("/admin/taches/{$task->id}")->assertRedirect();
        $this->assertModelMissing($task);
        $this->actingAs($this->user(RoleSlug::ContentEditor))->get('/admin/utilisateurs')->assertForbidden();
    }
}
