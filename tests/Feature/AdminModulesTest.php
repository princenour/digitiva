<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Models\{ActivityLog, Client, Document, Expense, Invoice, Payment, Post, QuoteRequest, Role, Setting, Task, User};
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Modules métier : clients, projets, tâches, documents, finance, rapports, recherche, profil, aperçus. */
class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.locale' => 'fr', 'app.supported_locales' => ['fr', 'en']]);
        $this->seed([RoleSeeder::class, DepartmentSeeder::class]);
    }

    private function user(RoleSlug $role): User
    {
        return User::factory()->create(['role_id' => Role::where('slug', $role->value)->value('id'), 'is_active' => true]);
    }

    private function client(): Client
    {
        return Client::create(['name' => 'Awa Koffi', 'email' => 'awa@example.test', 'type' => 'individual', 'status' => 'active']);
    }

    private function invoice(string $status = 'sent', string $due = '+30 days', int $amount = 100000): Invoice
    {
        return Invoice::create(['number' => 'FAC-T-'.Invoice::count(), 'client_id' => $this->client()->id, 'status' => $status,
            'issued_on' => now()->subDays(5)->toDateString(), 'due_on' => now()->modify($due)->toDateString(), 'amount' => $amount]);
    }

    public function test_every_new_admin_page_renders_for_the_admin(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        foreach (['/admin', '/admin/clients', '/admin/projets', '/admin/taches', '/admin/taches/tableau', '/admin/documents', '/admin/factures', '/admin/paiements',
                  '/admin/depenses', '/admin/journal', '/admin/calendrier', '/admin/finance', '/admin/statistiques', '/admin/rapports', '/admin/notifications',
                  '/admin/recherche?q=awa', '/admin/profil', '/admin/site', '/admin/site/contenu', '/admin/parametres', '/admin/devis'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_new_modules_are_forbidden_without_permission(): void
    {
        $editor = $this->user(RoleSlug::ContentEditor);
        foreach (['/admin/clients', '/admin/factures', '/admin/finance', '/admin/rapports', '/admin/statistiques', '/admin/journal', '/admin/taches/tableau', '/admin/site', '/admin/site/contenu'] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_payment_status_refresh_and_overpayment_rule(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $inv = $this->invoice('sent', '+30 days', 100000);

        $this->actingAs($admin)->post('/admin/paiements', ['invoice_id' => $inv->id, 'amount' => 60000, 'paid_on' => now()->toDateString(), 'method' => 'cash'])->assertSessionHasNoErrors();
        $this->assertSame('sent', $inv->fresh()->status->value);

        $this->actingAs($admin)->post('/admin/paiements', ['invoice_id' => $inv->id, 'amount' => 50000, 'paid_on' => now()->toDateString(), 'method' => 'cash'])->assertSessionHasErrors('amount');

        $this->actingAs($admin)->post('/admin/paiements', ['invoice_id' => $inv->id, 'amount' => 40000, 'paid_on' => now()->toDateString(), 'method' => 'cash']);
        $this->assertSame('paid', $inv->fresh()->status->value);

        Payment::first()->delete();
        $this->assertSame('sent', $inv->fresh()->status->value);
    }

    public function test_overdue_is_derived_and_listed_in_notifications(): void
    {
        $inv = $this->invoice('sent', '-3 days');
        $this->assertTrue($inv->isOverdue());

        $this->actingAs($this->user(RoleSlug::Admin))->get('/admin/notifications')->assertOk()->assertSee('en retard de paiement');
    }

    public function test_documents_are_private_and_download_is_authorized(): void
    {
        Storage::fake('local');
        $admin = $this->user(RoleSlug::Admin);

        $this->actingAs($admin)->post('/admin/documents', ['title' => 'Contrat', 'category' => 'contract',
            'file' => UploadedFile::fake()->create('contrat.pdf', 100, 'application/pdf')])->assertSessionHasNoErrors();
        $doc = Document::firstOrFail();
        Storage::disk('local')->assertExists($doc->path);

        $this->actingAs($admin)->get("/admin/documents/{$doc->id}/telecharger")->assertOk()->assertDownload('contrat.pdf');
        $this->actingAs($this->user(RoleSlug::ContentEditor))->get("/admin/documents/{$doc->id}/telecharger")->assertForbidden();
        auth()->logout();
        $this->get("/admin/documents/{$doc->id}/telecharger")->assertRedirect();

        $this->actingAs($admin)->post('/admin/documents', ['title' => 'Script', 'category' => 'other',
            'file' => UploadedFile::fake()->create('virus.php', 5, 'text/x-php')])->assertSessionHasErrors('file');

        $path = $doc->path;
        $doc->delete();
        Storage::disk('local')->assertMissing($path);
    }

    public function test_kanban_moves_a_task_and_logs_it(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $task = Task::create(['title' => 'Maquette', 'status' => 'todo', 'priority' => 'medium', 'created_by' => $admin->id]);

        $this->actingAs($admin)->get('/admin/taches/tableau')->assertOk()->assertSee('Maquette');
        $this->actingAs($admin)->patch("/admin/taches/{$task->id}/statut", ['status' => 'done'])->assertRedirect();
        $this->assertSame('done', $task->fresh()->status->value);
        $this->assertNotNull($task->fresh()->completed_at);
        $this->assertTrue(ActivityLog::where('action', 'moved')->exists());

        $this->actingAs($admin)->patch("/admin/taches/{$task->id}/statut", ['status' => 'nope'])->assertSessionHasErrors('status');
    }

    public function test_opening_a_quote_marks_it_read_and_it_converts_to_a_client_once(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $q = QuoteRequest::forceCreate(['name' => 'Kofi', 'email' => 'kofi@example.test', 'message' => 'Besoin d\'un site', 'status' => 'new']);
        $this->assertNull($q->read_at);

        $this->actingAs($admin)->get("/admin/devis/{$q->id}")->assertOk()->assertSee('Convertir en client');
        $this->assertNotNull($q->fresh()->read_at);

        $this->actingAs($admin)->post("/admin/devis/{$q->id}/convertir")->assertRedirect();
        $this->assertSame(1, Client::where('email', 'kofi@example.test')->count());
        $this->assertNotNull($q->fresh()->client_id);
        $this->actingAs($admin)->post("/admin/devis/{$q->id}/convertir")->assertSessionHas('error');
        $this->assertSame(1, Client::where('email', 'kofi@example.test')->count());
    }

    public function test_reports_are_csv_authorized_logged_and_formula_safe(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        Expense::create(['label' => '=HYPERLINK("x")', 'category' => 'other', 'amount' => 5000, 'spent_on' => now()->toDateString()]);

        $res = $this->actingAs($admin)->get('/admin/rapports/depenses/export');
        $res->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = $res->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertTrue(ActivityLog::where('action', 'exported')->exists());

        $this->actingAs($this->user(RoleSlug::ContentEditor))->get('/admin/rapports/depenses/export')->assertForbidden();
        $this->actingAs($admin)->get('/admin/rapports/inconnu/export')->assertNotFound();
    }

    public function test_finance_totals_come_from_the_database(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $inv = $this->invoice('sent', '+10 days', 100000);
        Payment::create(['invoice_id' => $inv->id, 'amount' => 30000, 'paid_on' => now()->toDateString(), 'method' => 'cash']);
        Expense::create(['label' => 'Hébergement', 'category' => 'other', 'amount' => 10000, 'spent_on' => now()->toDateString()]);

        $html = $this->actingAs($admin)->get('/admin/finance')->assertOk()->getContent();
        foreach ([30000, 70000, 20000] as $amount) {
            $this->assertStringContainsString(\App\Support\Money::format($amount), $html);
        }
    }

    public function test_global_search_respects_permissions(): void
    {
        $this->client();
        $this->actingAs($this->user(RoleSlug::Admin))->get('/admin/recherche?q=awa')->assertOk()->assertSee('Awa Koffi');
        $this->actingAs($this->user(RoleSlug::ContentEditor))->get('/admin/recherche?q=awa')->assertOk()->assertDontSee('Awa Koffi');
    }

    public function test_profile_updates_name_and_requires_current_password(): void
    {
        $u = $this->user(RoleSlug::Admin);
        $this->actingAs($u)->put('/admin/profil', ['name' => 'Nouveau Nom', 'email' => $u->email])->assertSessionHasNoErrors();
        $this->assertSame('Nouveau Nom', $u->fresh()->name);

        $this->actingAs($u)->put('/admin/profil/mot-de-passe', ['current_password' => 'mauvais', 'password' => 'Nouveau!Passe2026', 'password_confirmation' => 'Nouveau!Passe2026'])
            ->assertSessionHasErrors('current_password', null, 'password');

        $this->actingAs($u)->put('/admin/profil/mot-de-passe', ['current_password' => 'password', 'password' => 'Nouveau!Passe2026', 'password_confirmation' => 'Nouveau!Passe2026'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('Nouveau!Passe2026', $u->fresh()->password));
    }

    public function test_only_publishers_can_publish_and_drafts_have_a_preview(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $editor = $this->user(RoleSlug::ContentEditor);
        $this->assertFalse($editor->hasPermission('posts.publish'));
        $this->assertTrue($editor->hasPermission('posts.manage'));

        $data = ['title' => 'Brouillon secret', 'body' => 'Contenu', 'status' => 'published'];
        $this->actingAs($editor)->post('/admin/articles', $data)->assertSessionHasErrors('status');
        $this->actingAs($admin)->post('/admin/articles', ['status' => 'draft'] + $data)->assertSessionHasNoErrors();

        $post = Post::firstOrFail();
        $this->get("/blog/{$post->slug}")->assertNotFound();
        $this->actingAs($admin)->get("/admin/apercu/articles/{$post->id}")->assertOk()->assertSee('Brouillon secret')->assertSee('noindex', false);
        auth()->logout();
        $this->get("/admin/apercu/articles/{$post->id}")->assertRedirect();
    }

    public function test_site_content_overrides_home_texts_with_defaults(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $this->get('/')->assertSee('Un projet en tête ?');
        $this->actingAs($admin)->put('/admin/site/contenu', ['home_cta_title' => 'Lançons votre projet'])->assertSessionHasNoErrors();
        $this->assertSame('Lançons votre projet', Setting::get('home_cta_title'));
        $this->get('/')->assertSee('Lançons votre projet')->assertDontSee('Un projet en tête ?');
    }

    public function test_login_and_logout_are_logged(): void
    {
        $u = $this->user(RoleSlug::Admin);
        $this->post('/connexion', ['email' => $u->email, 'password' => 'password']);
        $this->assertTrue(ActivityLog::where('action', 'login')->exists());
        $this->post('/deconnexion');
        $this->assertTrue(ActivityLog::where('action', 'logout')->exists());
    }

    public function test_new_screens_have_no_untranslated_keys_in_english(): void
    {
        config(['app.supported_locales' => ['fr', 'en']]);
        $admin = $this->user(RoleSlug::Admin);
        $inv = $this->invoice('sent', '-3 days');
        Task::create(['title' => 'T', 'status' => 'todo', 'priority' => 'urgent', 'created_by' => $admin->id]);

        foreach (['/admin', '/admin/taches/tableau', '/admin/calendrier', '/admin/finance', '/admin/statistiques', '/admin/rapports', '/admin/notifications',
                  '/admin/factures', '/admin/factures/'.$inv->id, '/admin/clients', '/admin/journal', '/admin/profil', '/admin/site'] as $url) {
            $html = $this->withSession(['admin_locale' => 'en'])->actingAs($admin)->get($url)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/\b(enums|permissions|activity)\.[a-z_]+(\.[a-z_]+)?\b/', strip_tags($html), $url);
        }
        $this->withSession(['admin_locale' => 'en'])->actingAs($admin)->get('/admin/finance')->assertSee('Overdue invoices')->assertDontSee('Factures en retard');
    }

    public function test_public_and_admin_languages_are_independent(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        $this->actingAs($admin);

        // Public en anglais : l'administration reste en français.
        $this->withSession(['locale' => 'fr', 'admin_locale' => 'fr'])->post('/langue/en')->assertRedirect();
        $this->assertSame('en', session('locale'));
        $this->assertSame('fr', session('admin_locale'));
        $this->get('/contact')->assertSee('Request a quote');
        config(['app.locale' => 'fr']);
        $this->get('/admin/finance')->assertOk()->assertSee('Aucune donnée financière')->assertDontSee('No financial data');

        // Administration en anglais : le public garde sa propre langue.
        config(['app.locale' => 'fr']);
        $this->post('/admin/langue/en')->assertRedirect();
        $this->assertSame('en', session('admin_locale'));
        $this->post('/langue/fr');
        $this->assertSame('fr', session('locale'));
        $this->assertSame('en', session('admin_locale'));
        $this->get('/admin/finance')->assertSee('No financial data');

        $this->post('/admin/langue/xx')->assertNotFound();
    }
}
